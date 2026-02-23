<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DukqaFitLastMileService
{
    protected $baseUrl;
    protected $tokenUrl;
    protected $eventsUrl;
    protected $clientId;
    protected $clientSecret;
    protected $accessToken = null;

    public function __construct()
    {
        $this->baseUrl      = config('services.dukqa.last_mile.base_url');
        $this->tokenUrl     = config('services.dukqa.last_mile.token_url');
        $this->eventsUrl    = config('services.dukqa.last_mile.events_url');
        $this->clientId     = config('services.dukqa.last_mile.client_id');
        $this->clientSecret = config('services.dukqa.last_mile.client_secret');
    }

    /**
     * Get or refresh the access token
     */
    protected function getAccessToken()
    {
        if ($this->accessToken) {
            return $this->accessToken;
        }

        $response = Http::asForm()->post($this->baseUrl . $this->tokenUrl, [
            'grant_type'    => 'client_credentials',
            'client_id'     => $this->clientId,
            'client_secret' => $this->clientSecret,
        ]);

        if ($response->failed()) {
            Log::error("Dukqa FIT Last Mile token request failed", [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);
            throw new \Exception("Failed to get Dukqa FIT Last Mile token: " . $response->body());
        }

        $data = $response->json();

        $this->accessToken = $data['access_token'] ?? null;

        if (!$this->accessToken) {
            throw new \Exception("No access token returned from Dukqa FIT Last Mile");
        }

        return $this->accessToken;
    }

    /**
     * Send a shipment status update (milestone)
     */
    public function sendShipmentEvent(array $payload)
    {
        $token = $this->getAccessToken();

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Content-Type'  => 'application/json',
        ])->post($this->baseUrl . $this->eventsUrl, $payload);

        if ($response->failed()) {
            Log::error("Dukqa FIT Last Mile event send failed", [
                'status'  => $response->status(),
                'body'    => $response->body(),
                'payload' => $payload,
            ]);

            throw new \Exception("Failed to send shipment event to Dukqa: " . $response->body());
        }

        return $response->json();
    }
}
