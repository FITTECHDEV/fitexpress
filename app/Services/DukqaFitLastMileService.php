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
                'body'   => $response->body()
            ]);
            throw new \Exception("Failed to get Dukqa token");
        }

        $this->accessToken = $response->json('access_token');
        return $this->accessToken;
    }

    /**
     * Send all pending milestones from API_Integration_Stagging
     */
    // public function sendPendingMilestones()
    // {
    //     $pending = DB::table('API_Integration_Stagging')
    //         ->where('Module', 'milestone')
    //         ->where('Status', 'Pending')
    //         ->whereNotNull('CorespondenceJson')
    //         ->orderBy('ReceivedOn', 'asc')
    //         ->get();

    //     if ($pending->isEmpty()) {
    //         Log::info("No pending milestones found in API_Integration_Stagging");
    //         return 0;
    //     }

    //     Log::info("Found pending milestones to send", ['count' => $pending->count()]);

    //     $token = $this->getAccessToken();
    //     $successCount = 0;

    //     foreach ($pending as $record) {
    //         try {
    //             $payload = json_decode($record->CorespondenceJson, true);

    //             if (empty($payload) || !isset($payload['shipmentId'])) {
    //                 Log::warning("Invalid milestone payload", [
    //                     'record_id' => $record->Id,
    //                     'reference_id' => $record->ReferenceID ?? null
    //                 ]);
    //                 continue;
    //             }

    //             $response = Http::withHeaders([
    //                 'Authorization' => 'Bearer ' . $token,
    //                 'Content-Type'  => 'application/json',
    //             ])->post($this->baseUrl . $this->eventsUrl, $payload);

    //             if ($response->successful()) {
    //                 DB::table('API_Integration_Stagging')
    //                     ->where('Id', $record->Id)
    //                     ->update([
    //                         'Status'       => 'Sent',
    //                         'ProcessedOn'  => now(),
    //                         'Description'  => 'Milestone sent to Dukqa successfully',
    //                     ]);

    //                 Log::info("Milestone sent successfully to Dukqa", [
    //                     'record_id'    => $record->Id,
    //                     'reference_id' => $record->ReferenceID,
    //                     'milestone_name' => $record->Filename ?? 'N/A',
    //                 ]);

    //                 $successCount++;
    //             } else {
    //                 Log::warning("Failed to send milestone to Dukqa", [
    //                     'record_id' => $record->Id,
    //                     'status'    => $response->status(),
    //                     'body'      => substr($response->body(), 0, 300),
    //                 ]);
    //             }
    //         } catch (\Exception $e) {
    //             Log::error("Exception sending milestone", [
    //                 'record_id' => $record->Id,
    //                 'error'     => $e->getMessage(),
    //             ]);
    //         }
    //     }

    //     Log::info("Dukqa milestone sending completed", [
    //         'sent_count' => $successCount,
    //         'total_found' => $pending->count()
    //     ]);

    //     return $successCount;
    // }
    public function sendPendingMilestones()
    {
        $pending = DB::table('API_Integration_Stagging')
            ->where('Module', 'milestone')
            ->where('Status', 'Pending')
            ->whereNotNull('CorespondenceJson')
            ->orderBy('ReceivedOn', 'asc')
            ->get();

        if ($pending->isEmpty()) {
            Log::info("No pending milestones found in API_Integration_Stagging");
            return 0;
        }

        Log::info("Found pending milestones to send", ['count' => $pending->count()]);

        $token = $this->getAccessToken();
        $successCount = 0;

        foreach ($pending as $record) {
            try {
                $payload = json_decode($record->CorespondenceJson, true);

                if (empty($payload) || !isset($payload['shipmentId'])) {
                    Log::warning("Invalid milestone payload", [
                        'record_id'    => $record->Id,
                        'reference_id' => $record->ReferenceID ?? null,
                    ]);
                    continue;
                }

                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type'  => 'application/json',
                ])->post($this->baseUrl . $this->eventsUrl, $payload);

                if ($response->successful()) {
                    try {
                        DB::statement("EXEC [dbo].[sp_API_ModuleStatusUpdate] @ModuleType = 'milestone', @ReferenceID = ?", [
                            $record->Id
                        ]);

                        $updated = DB::table('API_Integration_Stagging')
                            ->where('Id', $record->Id)
                            ->where('Status', 'Completed')
                            ->exists();

                        if (!$updated) {
                            Log::warning("SP executed but record not updated", [
                                'record_id'    => $record->Id,
                                'reference_id' => $record->ReferenceID,
                            ]);
                        } else {
                            Log::info("Milestone sent successfully to Dukqa", [
                                'record_id'      => $record->Id,
                                'reference_id'   => $record->ReferenceID,
                                'milestone_name' => $record->Filename ?? 'N/A',
                            ]);

                            $successCount++;
                        }
                    } catch (\Exception $e) {
                        Log::error("Failed to update milestone status via SP", [
                            'record_id'    => $record->Id,
                            'reference_id' => $record->ReferenceID,
                            'error'        => $e->getMessage(),
                        ]);
                    }
                } else {
                    Log::warning("Failed to send milestone to Dukqa", [
                        'record_id' => $record->Id,
                        'status'    => $response->status(),
                        'body'      => substr($response->body(), 0, 300),
                    ]);
                }
            } catch (\Exception $e) {
                Log::error("Exception sending milestone", [
                    'record_id' => $record->Id,
                    'error'     => $e->getMessage(),
                ]);
            }
        }

        Log::info("Dukqa milestone sending completed", [
            'sent_count'  => $successCount,
            'total_found' => $pending->count(),
        ]);

        return $successCount;
    }
}
