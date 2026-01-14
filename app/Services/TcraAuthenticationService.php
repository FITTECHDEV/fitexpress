<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TcraAuthenticationService
{
    private string $pfxPath;
    private string $pfxPassword;
    private string $pfxAlias;
    private string $integrationId;
    private string $tokenId;

    public function __construct()
    {
        // Use environment variables for production flexibility
        $this->pfxPath     = storage_path(env('TCRA_PFX_PATH', 'tcra/keys/TCRAPOSTSprivate.pfx'));
        $this->pfxPassword = env('TCRA_PFX_PASSWORD', 'POSTT06159CRAUUZW');
        $this->pfxAlias    = env('TCRA_PFX_ALIAS', 'TCRAPOSTS');

        $this->integrationId = env('TCRA_INTEGRATION_ID', '1007');
        $this->tokenId       = env('TCRA_TOKEN_ID', 'e3faf60e-f280-473a-afc3-d2afe7e2fc4d');

        $this->validateKeyFiles();
    }

    public function signRequest(string $jsonPayload): string
    {
        if ($jsonPayload === '') {
            throw new Exception('Cannot sign an empty payload.');
        }

        $ds = new \App\Services\DigitalSignature();

        try {
            $signature = $ds->CreateSignature(
                $jsonPayload,
                $this->pfxPath,
                $this->pfxPassword,
                $this->pfxAlias
            );

            return $signature;
        } catch (Exception $e) {
            Log::error('TCRA Signature Generation Failed', [
                'error' => $e->getMessage(),
                'payload_length' => strlen($jsonPayload),
            ]);
            throw $e;
        }
    }

    public function canonicalJson(array $payload): string
    {
        $json = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($json === false) {
            throw new Exception('JSON encoding failed: ' . json_last_error_msg());
        }
        return $json;
    }

    public function signAndSendEvents(string $url, array $payload): array
    {
        $jsonToSendAndSign = $this->canonicalJson($payload);

        $signature = $this->signRequest($jsonToSendAndSign);

        Log::info('TCRA SIGN DEBUG', [
            'json_used_for_signing' => $jsonToSendAndSign,
            'signature'             => $signature,
        ]);

        $response = Http::withBody($jsonToSendAndSign, 'application/json')
            ->withHeaders([
                'integration-id' => $this->integrationId,
                'token-id'       => $this->tokenId,
                'signature'      => $signature,
            ])
            ->withOptions(['verify' => false])
            ->post($url);

        return [
            'json'       => $jsonToSendAndSign,
            'signature'  => $signature,
            'http_code'  => $response->status(),
            'response'   => $response->body(),
        ];
    }

    private function validateKeyFiles(): void
    {
        if (!file_exists($this->pfxPath)) {
            throw new Exception("Missing PFX file: {$this->pfxPath}");
        }
        if (!is_readable($this->pfxPath)) {
            throw new Exception("PFX file not readable: {$this->pfxPath}");
        }
    }
}
