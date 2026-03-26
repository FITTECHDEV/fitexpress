<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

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

    protected function getAccessToken()
    {
        if ($this->accessToken) return $this->accessToken;

        $response = Http::asForm()->post($this->baseUrl . $this->tokenUrl, [
            'grant_type'    => 'client_credentials',
            'client_id'     => $this->clientId,
            'client_secret' => $this->clientSecret,
        ]);

        if ($response->failed()) {
            Log::error("Dukqa token request failed", ['body' => $response->body()]);
            throw new \Exception("Failed to get Dukqa token");
        }

        $this->accessToken = $response->json('access_token');
        return $this->accessToken;
    }

    /**
     * Send all pending milestones to Dukqa
     */
    public function sendPendingMilestones()
    {
        $pending = DB::table('API_MilestoneDetails')
            ->where('IsActive', 1)
            ->where('IsDeleted', 0)
            ->where('Status', 'Pending')
            ->get();

        if ($pending->isEmpty()) {
            Log::info("No pending milestones to send to Dukqa");
            return 0;
        }

        $token = $this->getAccessToken();
        $successCount = 0;

        foreach ($pending as $record) {
            try {
                $payload = json_decode($record->DetailsinJson, true);

                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type'  => 'application/json',
                ])->post($this->baseUrl . $this->eventsUrl, $payload);

                if ($response->successful()) {
                    DB::table('API_MilestoneDetails')
                        ->where('Id', $record->Id)
                        ->update([
                            'Status' => 'Sent',
                        ]);

                    Log::info("Milestone sent successfully", [
                        'reference_no' => $record->ReferenceNo,
                        'milestone'    => $record->MilestoneName,
                    ]);

                    $successCount++;
                } else {
                    Log::warning("Failed to send milestone", [
                        'reference_no' => $record->ReferenceNo,
                        'status'       => $response->status(),
                        'body'         => $response->body(),
                    ]);
                }
            } catch (\Exception $e) {
                Log::error("Exception sending milestone", [
                    'reference_no' => $record->ReferenceNo,
                    'error'        => $e->getMessage(),
                ]);
            }
        }

        return $successCount;
    }
}
