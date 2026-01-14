<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Services\TcraAuthenticationService;
use Exception;

class TcraIntegrationService
{
    private $baseUrl;
    private $authService;
    private $operatorCode;
    private $timeout;
    private $verifySsl;
    private $retries;
    private $retryDelay;

    public function __construct(TcraAuthenticationService $authService)
    {
        $this->authService = $authService;
        $this->baseUrl = config('services.tcra.base_url');
        $this->operatorCode = config('services.tcra.operator_code');
        $this->timeout = config('services.tcra.timeout', 60);
        $this->verifySsl = config('services.tcra.verify_ssl', false);
        $this->retries = config('services.tcra.retries', 3);
        $this->retryDelay = config('services.tcra.retry_delay', 500);
    }

    public function sendShipmentEvent(string $shipmentId, string $operationType): array
    {
        try {
            Log::info('TCRA: Starting event submission', [
                'shipment_id' => $shipmentId,
                'operation_type' => $operationType
            ]);

            $spResult = $this->callStoredProcedure($shipmentId, $operationType);

            if ($spResult['status'] !== 'Success') {
                throw new Exception("SP Failed: {$spResult['remark']}");
            }

            $payload = json_decode($spResult['json'], true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('Invalid JSON from SP: ' . json_last_error_msg());
            }

            $messageId = $payload['eventsList'][0]['msgInfo']['msgId'] ?? 'unknown';

            Log::info('TCRA: JSON generated', ['message_id' => $messageId]);

            $tcraResponse = $this->sendToTcraApiWithRetry($payload, $messageId);

            // === SAVE SUCCESS RESPONSE TO SHIPMENT TABLE ===
            $this->saveTcraResponseToShipment($shipmentId, $messageId, $tcraResponse);

            Log::info('TCRA: Event submitted successfully', [
                'shipment_id' => $shipmentId,
                'message_id' => $messageId,
                'tcra_txn_id' => $tcraResponse['msgResponse']['txnId'] ?? null,
                'response_code' => $tcraResponse['msgResponse']['code'] ?? null,
            ]);

            return [
                'success' => true,
                'message_id' => $messageId,
                'tcra_response' => $tcraResponse
            ];

        } catch (Exception $e) {
            // === SAVE FAILURE TO SHIPMENT TABLE (optional but useful) ===
            $this->saveTcraFailureToShipment($shipmentId, $e->getMessage());

            Log::error('TCRA: Event submission failed', [
                'shipment_id' => $shipmentId,
                'operation_type' => $operationType,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw $e;
        }
    }

    private function callStoredProcedure(string $shipmentId, string $operationType): array
    {
        $result = DB::connection('sqlsrv')->select('
            SET NOCOUNT ON;

            DECLARE @Status VARCHAR(20);
            DECLARE @Remark VARCHAR(200);
            DECLARE @TCRAJson VARCHAR(MAX);

            EXEC sp_TCRAJson
                @ShipmentID = ?,
                @Status = @Status OUTPUT,
                @Remark = @Remark OUTPUT,
                @TCRAJson = @TCRAJson OUTPUT;

            SELECT @Status AS Status, @Remark AS Remark, @TCRAJson AS TCRAJson;
        ', [$shipmentId]);

        if (empty($result)) {
            throw new Exception('Stored procedure returned no results');
        }

        return [
            'status' => $result[0]->Status,
            'remark' => $result[0]->Remark,
            'json'   => $result[0]->TCRAJson
        ];
    }

    private function sendToTcraApiWithRetry(array $payload, string $messageId): array
    {
        $attempt = 0;
        $lastException = null;

        while ($attempt < $this->retries) {
            try {
                $attempt++;

                if ($attempt > 1) {
                    Log::info("TCRA: Retry attempt {$attempt}/{$this->retries}", ['message_id' => $messageId]);
                    usleep($this->retryDelay * 1000);
                }

                return $this->sendToTcraApi($payload, $messageId);

            } catch (Exception $e) {
                $lastException = $e;
                Log::warning("TCRA: Attempt {$attempt} failed", [
                    'message_id' => $messageId,
                    'error' => $e->getMessage()
                ]);

                if ($this->shouldNotRetry($e)) {
                    throw $e;
                }
            }
        }

        throw new Exception("TCRA API failed after {$this->retries} attempts: " . ($lastException?->getMessage() ?? 'Unknown error'));
    }

    private function shouldNotRetry(Exception $e): bool
    {
        $message = $e->getMessage();
        $nonRetryCodes = ['401', 'unauthorized', '400', 'bad request', 'RC02', 'invalid format', 'NOT VERIFIED'];
        foreach ($nonRetryCodes as $code) {
            if (stripos($message, $code) !== false) {
                return true;
            }
        }
        return false;
    }

    private function sendToTcraApi(array $payload, string $messageId): array
    {
        $fullUrl = $this->baseUrl . '/v1/api/events';

        $result = $this->authService->signAndSendEvents($fullUrl, $payload);

        Log::info('TCRA: Raw API Response', [
            'message_id' => $messageId,
            'http_code' => $result['http_code'],
            'response_body' => $result['response']
        ]);

        if ($result['http_code'] !== 200) {
            throw new Exception("TCRA API HTTP Error [{$result['http_code']}]: " . $result['response']);
        }

        $responseData = json_decode($result['response'], true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('Invalid JSON response from TCRA: ' . json_last_error_msg());
        }

        if (is_array($responseData) && !empty($responseData)) {
            $responseItem = $responseData[0];

            $responseCode = $responseItem['msgResponse']['code'] ?? null;
            if ($responseCode !== 'RC00') {
                throw new Exception("TCRA API Error [{$responseCode}]: " . ($responseItem['msgResponse']['message'] ?? 'Unknown error'));
            }

            return $responseItem;
        }

        throw new Exception('Invalid response format from TCRA API');
    }

    // === NEW: Save success response to TCRA_FITExpressShipmentInfo ===
    private function saveTcraResponseToShipment(string $shipmentId, string $messageId, array $tcraResponse): void
    {
        DB::connection('sqlsrv')->table('TCRA_FITExpressShipmentInfo')
            ->where('Id', $shipmentId)
            ->update([
                'SendOn'             => now(),
                'SentMessageID'      => $messageId,
                'FileResponseJson'   => json_encode($tcraResponse),
                'ResponseCode'       => $tcraResponse['msgResponse']['code'] ?? null,
                'ResponseTrxID'      => $tcraResponse['msgResponse']['txnId'] ?? null,
                'Status'             => 'Success',
                'ResponseStatus'     => $tcraResponse['msgResponse']['message'] ?? 'Success',
                'LastModifiedOn'     => now(),
            ]);
    }

    // === NEW: Save failure (optional but helpful) ===
    private function saveTcraFailureToShipment(string $shipmentId, string $errorMessage): void
    {
        DB::connection('sqlsrv')->table('TCRA_FITExpressShipmentInfo')
            ->where('Id', $shipmentId)
            ->update([
                'Status'         => 'Failed',
                'ResponseStatus' => substr($errorMessage, 0, 300), // fits varchar(300)
                'LastModifiedOn' => now(),
            ]);
    }
}
///oroginal
