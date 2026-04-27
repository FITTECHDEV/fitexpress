<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProcessBookingToSCM extends Command
{
    protected $signature = 'scm:process-bookings';
    protected $description = 'Send pending bookings from API_Integration_Stagging to SCM and update via sp_API_BookingCreateInfoUpdate';

    public function handle()
    {
        $startTime = now();

        // Always log that the scheduler ran
        Log::info('SCM Booking Processor started by scheduler', [




            'time' => $startTime->toDateTimeString()
        ]);

        $this->info("🚀 SCM Booking Processor started at " . $startTime->toDateTimeString());

        $bookings = DB::table('API_Integration_Stagging')
            ->where('Module', 'BOOKING')
            ->where('Status', 'Pending SCM Int.')
            ->whereNotNull('IntegrationFormat')
            ->orderBy('ReceivedOn', 'asc')
            ->limit(15)
            ->get();

        $count = $bookings->count();

        Log::info('SCM Booking Processor run completed', [
            'found_records'     => $count,
            'duration_seconds'  => $startTime->diffInSeconds(now())
        ]);

        if ($count === 0) {
            $this->info("✅ No pending bookings found.");
            Log::info("SCM Booking Processor: No pending bookings found this run.");
            return;
        }

        $this->info("Found {$count} bookings to send to SCM.");

        $success = 0;
        $failed  = 0;

        foreach ($bookings as $booking) {
            $this->processSingleBooking($booking);

            $updated = DB::table('API_Integration_Stagging')
                ->where('Id', $booking->Id)
                ->first();

            if (($updated->Status ?? '') === 'Success') {
                $success++;
            } else {
                $failed++;
            }
        }

        $this->info("Processing finished. Success: {$success} | Failed: {$failed}");
    }

    private function processSingleBooking($booking)
    {
        $recordId   = $booking->Id;
        $bookingNo  = $booking->ReferenceID ?? 'Unknown';

        Log::info("Sending booking to SCM", [
            'record_id'  => $recordId,
            'booking_no' => $bookingNo,
        ]);

        try {
            $xml = $booking->IntegrationFormat;

            if (empty(trim($xml))) {
                Log::warning("Empty IntegrationFormat", ['record_id' => $recordId]);
                $this->markAsFailed($recordId, "Empty XML");
                return;
            }

            // Get SCM Token
            parse_str(env('SCM_AUTH_STRING'), $authParams);
            $tokenResponse = Http::asForm()->post(env('SCM_TOKEN_URL'), $authParams);

            if ($tokenResponse->failed()) {
                $this->markAsFailed($recordId, "Token request failed");
                return;
            }

            $token = $tokenResponse->json('access_token');
            if (!$token) {
                $this->markAsFailed($recordId, "No access token received");
                return;
            }

            // Send XML to SCM

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Accept'        => 'application/xml',
            ])->withBody($xml, 'application/xml')
                ->post(env('SCM_BOOKING_URL'));

            $responseBody = $response->body();   // This is the XML response

            Log::info("SCM Response received", [
                'record_id' => $recordId,
                'booking_no' => $bookingNo,
                'http_status' => $response->status(),
            ]);

            // === Parse XML to check real Status (Success / Fail) ===
            $scmStatus = 'Unknown';
            $scmError  = '';

            try {
                $xmlObj = simplexml_load_string($responseBody);
                if ($xmlObj) {
                    $scmStatus = (string) $xmlObj->Transaction->Status ?? 'Unknown';
                    $scmError  = (string) ($xmlObj->Transaction->Errors->Error->Description ?? '');
                }
            } catch (\Exception $e) {
                Log::warning("Failed to parse SCM XML response", ['record_id' => $recordId]);
            }

            Log::info("SCM Transaction Status", [
                'record_id'  => $recordId,
                'scm_status' => $scmStatus,
                'error'      => $scmError,
            ]);

            // ==================== DECISION BASED ON SCM STATUS ====================
            if (strtolower($scmStatus) === 'success') {

                // Call the Update SP only on real success
                $this->callBookingCreateInfoUpdate($responseBody, $bookingNo, $recordId);

                DB::table('API_Integration_Stagging')
                    ->where('Id', $recordId)
                    ->update([
                        'Status'        => 'Completed',
                        'ResponseJson'  => $responseBody,
                        'ProcessedOn'   => now(),
                        'CompletedOn'   => now(),
                        'Description'   => 'Successfully sent to SCM',
                    ]);

                $this->info("✅ Sent successfully: {$bookingNo}");
            } else {
                // Treat as failure (including "Fail" status or any error)
                $errorMsg = !empty($scmError) ? $scmError : "SCM returned status: " . $scmStatus;

                $this->markAsFailed($recordId, $errorMsg);
                $this->error("❌ SCM rejected: {$bookingNo} - {$errorMsg}");
            }
        } catch (\Exception $e) {
            Log::error("Exception processing booking", [
                'record_id' => $recordId,
                'booking_no' => $bookingNo,
                'error'     => $e->getMessage(),
            ]);

            $this->markAsFailed($recordId, $e->getMessage());
        }
    }

    /**
     * NEW: Call sp_API_BookingCreateInfoUpdate with the XML response from SCM
     */
    private function callBookingCreateInfoUpdate($xmlResponse, $bookingNo, $recordId)
    {
        try {
            DB::statement("
                EXEC [dbo].[sp_API_BookingCreateInfoUpdate]
                    @InputXML = ?
            ", [$xmlResponse]);

            Log::info("sp_API_BookingCreateInfoUpdate executed successfully", [
                'record_id'  => $recordId,
                'booking_no' => $bookingNo,
            ]);
        } catch (\Exception $e) {
            Log::error("Failed to execute sp_API_BookingCreateInfoUpdate", [
                'record_id' => $recordId,
                'booking_no' => $bookingNo,
                'error'     => $e->getMessage(),
            ]);
            // Do not fail the whole process — this is secondary
        }
    }

    private function markAsFailed($recordId, $errorMsg)
    {
        DB::table('API_Integration_Stagging')
            ->where('Id', $recordId)
            ->update([
                'Status'        => 'Failed',
                'ErrorMessage'  => substr($errorMsg, 0, 1000),
                'ResponseJson'  => $errorMsg,
                'ProcessedOn'   => now(),
            ]);
    }
}
