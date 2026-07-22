<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\FIT_ExpressSubmissionDetail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SCMIntegration extends Command
{
    protected $signature = 'SCM:Integration {shipment_id?}';
    protected $description = 'Push XML Requests To SCM (Create Booking), Push Charges, and Documents';

    public function __construct()
    {
        parent::__construct();
    }

    // public function handle()
    // {
    //     $this->info('⚡ Command started');
    //     Log::info('⚡ Command started');

    //     $startTime = microtime(true);

    //     try {
    //         // Validate .env configuration
    //         $requiredEnv = ['SCM_TOKEN_URL', 'SCM_BOOKING_URL', 'SCM_USERNAME', 'SCM_PASSWORD'];
    //         foreach ($requiredEnv as $key) {
    //             if (empty(env($key))) {
    //                 Log::error("Missing $key in .env");
    //                 $this->error("Missing $key in .env");
    //                 return 1;
    //             }
    //         }

    //         DB::enableQueryLog();

    //         $shipmentId = $this->argument('shipment_id');
    //         if ($shipmentId) {
    //             $pending_booking_shipments = DB::select("
    //                 SELECT FI.Id, FI.UPSShipmentNo, SD.FileRespondSend, SD.SubmissionStatus,
    //                        FI.IsActive, FI.IsDeleted, FI.ShipmentStatus, FI.ProcessingStatus,
    //                        FI.SCMBookingID, SD.FileRespondReceived
    //                 FROM FIT_ExpressShipmentInfo FI WITH (NOLOCK)
    //                 INNER JOIN FIT_ExpressSubmissionDetails SD WITH (NOLOCK)
    //                     ON SD.ExpressShipmentInfoID = FI.Id
    //                 WHERE FI.IsActive = 1
    //                   AND FI.IsDeleted = 0
    //                   AND FI.ShipmentStatus IN ('Delivered', 'Submitted')
    //                   AND FI.ProcessingStatus = 'Processed'
    //                    AND FI.SCMBookingID IS NULL
    //                   AND (SD.FileRespondReceived IS NULL
    //                        OR SD.FileRespondReceived NOT LIKE '%Success%')
    //                   AND FI.Id = ?
    //             ", [$shipmentId]);

    //             //TO FIX PROCESSED STATUS REPLACE AND FI.ProcessingStatus = 'Processed' IN QUERRY ABOVE
    //             // AND (
    //             //     FI.ProcessingStatus = 'Processed'
    //             //     OR (
    //             //         FI.ProcessingStatus IN ('PendingSubmission', 'Processing')
    //             //         AND SD.FileRespondSend IS NULL
    //             //     )
    //             // )


    //             // Debug if no rows were returned
    //             if (count($pending_booking_shipments) === 0) {
    //                 $debugRow = DB::select("
    //                     SELECT FI.Id, FI.UPSShipmentNo, FI.IsActive, FI.IsDeleted,
    //                            FI.ShipmentStatus, FI.ProcessingStatus, FI.SCMBookingID,
    //                            SD.FileRespondSend, SD.FileRespondReceived
    //                     FROM FIT_ExpressShipmentInfo FI WITH (NOLOCK)
    //                     LEFT JOIN FIT_ExpressSubmissionDetails SD WITH (NOLOCK)
    //                         ON SD.ExpressShipmentInfoID = FI.Id
    //                     WHERE FI.Id = ?
    //                 ", [$shipmentId]);

    //                 if ($debugRow) {
    //                     $row = (array) $debugRow[0];

    //                     $failedConditions = [];
    //                     if ($row['IsActive'] != 1) $failedConditions[] = "IsActive != 1";
    //                     if ($row['IsDeleted'] != 0) $failedConditions[] = "IsDeleted != 0";
    //                     if (!in_array($row['ShipmentStatus'], ['Delivered', 'Submitted'])) $failedConditions[] = "ShipmentStatus not in (Delivered, Submitted)";
    //                     if ($row['ProcessingStatus'] != 'Processed') $failedConditions[] = "ProcessingStatus != 'Processed'";
    //                     if (!empty($row['SCMBookingID'])) $failedConditions[] = "SCMBookingID not null";
    //                     if (!empty($row['FileRespondReceived']) && str_contains($row['FileRespondReceived'], 'Success')) {
    //                         $failedConditions[] = "FileRespondReceived contains 'Success'";
    //                     }

    //                     Log::warning("Shipment {$shipmentId} did not meet pending conditions", [
    //                         'row' => $row,
    //                         'failed_conditions' => $failedConditions
    //                     ]);

    //                     $this->warn("Shipment {$shipmentId} found but excluded due to: " . implode(', ', $failedConditions));
    //                 } else {
    //                     $this->error("Shipment {$shipmentId} not found in FIT_ExpressShipmentInfo.");
    //                 }
    //             }
    //         } else {
    //             // Default: get TOP 10
    //             $pending_booking_shipments = DB::select("
    //                 SELECT TOP 10 FI.Id, FI.UPSShipmentNo, SD.FileRespondSend, SD.SubmissionStatus
    //                 FROM FIT_ExpressShipmentInfo FI WITH (NOLOCK)
    //                 INNER JOIN FIT_ExpressSubmissionDetails SD WITH (NOLOCK)
    //                     ON SD.ExpressShipmentInfoID = FI.Id
    //                 WHERE FI.IsActive = 1
    //                   AND FI.IsDeleted = 0
    //                   AND FI.ShipmentStatus IN ('Delivered', 'Submitted')
    //                   AND FI.ProcessingStatus = 'Processed'
    //                   AND FI.SCMBookingID IS NULL
    //                   AND (SD.FileRespondReceived IS NULL
    //                        OR SD.FileRespondReceived NOT LIKE '%Success%')
    //             ");
    //         }

    //         $this->info('Processing ' . count($pending_booking_shipments) . ' shipment(s)...');
    //         Log::info('Fetched pending shipments', [
    //             'count' => count($pending_booking_shipments),
    //             'shipment_ids' => array_column($pending_booking_shipments, 'Id'),
    //             'queries' => DB::getQueryLog(),
    //         ]);

    //         foreach ($pending_booking_shipments as $booking_shipment) {
    //             $this->info('Processing shipment ID: ' . $booking_shipment->Id);

    //             // Regenerate XML if FileRespondSend is null or if FileRespondReceived does not indicate success
    //             if (
    //                 is_null($booking_shipment->FileRespondSend) ||
    //                 !str_contains($booking_shipment->FileRespondReceived, 'Success')
    //             ) {
    //                 $this->info("Regenerating XML for shipment ID: {$booking_shipment->Id} (FileRespondSend: " . (is_null($booking_shipment->FileRespondSend) ? 'NULL' : 'exists') . ", FileRespondReceived: " . ($booking_shipment->FileRespondReceived ?? 'NULL') . ")");

    //                 // Reset FileRespondReceived to allow fresh processing
    //                 FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)
    //                     ->update([
    //                         'FileRespondReceived' => null,
    //                         'LastModifiedBy' => 'System',
    //                         'LastModifiedOn' => Carbon::now(),
    //                     ]);

    //                 // Execute the stored procedure to generate XML
    //                 $sp_results = DB::select(
    //                     "SET NOCOUNT ON;
    //                     DECLARE @Status AS VARCHAR(15),
    //                             @Remark AS VARCHAR(100),
    //                             @XMLstring AS NVARCHAR(MAX);
    //                     EXEC [dbo].[sp_SCMBookingIntegrationFORFitEx]
    //                         @ShipmentID = ?,
    //                         @Status = @Status OUTPUT,
    //                         @Remark = @Remark OUTPUT,
    //                         @XMLstring = @XMLstring OUTPUT;
    //                     SELECT @Status AS Status, @Remark AS Remark, @XMLstring AS XMLstring;",
    //                     [$booking_shipment->Id]
    //                 );

    //                 $sp_result = $sp_results[0];

    //                 if ($sp_result->Status === 'Failed') {
    //                     Log::error("Stored procedure failed for shipment ID: {$booking_shipment->Id}", [
    //                         'remark' => $sp_result->Remark
    //                     ]);
    //                     $this->error("Failed to generate XML for shipment ID: {$booking_shipment->Id}. Remark: {$sp_result->Remark}");
    //                     continue; // Skip to next shipment
    //                 }

    //                 if (empty($sp_result->XMLstring)) {
    //                     Log::error("Stored procedure returned empty XML for shipment ID: {$booking_shipment->Id}");
    //                     $this->error("No XML generated for shipment ID: {$booking_shipment->Id}");
    //                     continue; // Skip to next shipment
    //                 }

    //                 // Assign the generated XML to FileRespondSend
    //                 $booking_shipment->FileRespondSend = $sp_result->XMLstring;
    //                 Log::info("XML generated for shipment ID: {$booking_shipment->Id}", [
    //                     'xml_length' => strlen($sp_result->XMLstring)
    //                 ]);

    //                 // Update or create FIT_ExpressSubmissionDetails with the generated XML
    //                 $submission_exists = FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)->exists();
    //                 if ($submission_exists) {
    //                     FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)
    //                         ->update([
    //                             'FileRespondSend' => $sp_result->XMLstring,
    //                             'LastModifiedBy' => 'System',
    //                             'LastModifiedOn' => Carbon::now(),
    //                         ]);
    //                 } else {
    //                     FIT_ExpressSubmissionDetail::create([
    //                         'Id' => Str::uuid(),
    //                         'ExpressShipmentInfoID' => $booking_shipment->Id,
    //                         'ReferenceNo' => $booking_shipment->UPSShipmentNo,
    //                         'FileRespondSend' => $sp_result->XMLstring,
    //                         'CreatedBy' => 'System',
    //                         'LastModifiedBy' => 'System',
    //                         'CreatedOn' => Carbon::now(),
    //                         'LastModifiedOn' => Carbon::now(),
    //                     ]);
    //                 }
    //             }

    //             $this->pushXMLToSCM($booking_shipment);
    //         }

    //         $executionTime = microtime(true) - $startTime;
    //         Log::info('SCM:Integration completed', [
    //             'execution_time_seconds' => round($executionTime, 2),
    //             'processed_count' => count($pending_booking_shipments),
    //         ]);

    //         return 0;
    //     } catch (\Throwable $e) {
    //         Log::error('SCM:Integration failed', [
    //             'error' => $e->getMessage(),
    //             'exception_class' => get_class($e),
    //             'trace' => $e->getTraceAsString(),
    //             'queries' => DB::getQueryLog(),
    //         ]);
    //         $this->error('SCM:Integration failed: ' . $e->getMessage());
    //         return 1;
    //     } finally {
    //         DB::disableQueryLog();
    //     }
    // }
public function handle()
{
    $this->info('⚡ Command started');
    Log::info('⚡ Command started');

    $startTime = microtime(true);

    try {
        // Validate .env configuration
        $requiredEnv = ['SCM_TOKEN_URL', 'SCM_BOOKING_URL', 'SCM_USERNAME', 'SCM_PASSWORD'];
        foreach ($requiredEnv as $key) {
            if (empty(env($key))) {
                Log::error("Missing $key in .env");
                $this->error("Missing $key in .env");
                return 1;
            }
        }

        DB::enableQueryLog();

        $shipmentId = $this->argument('shipment_id');
        if ($shipmentId) {
            $pending_booking_shipments = DB::select("
                SELECT FI.Id, FI.UPSShipmentNo, SD.FileRespondSend, SD.SubmissionStatus,
                       FI.IsActive, FI.IsDeleted, FI.ShipmentStatus, FI.ProcessingStatus,
                       FI.SCMBookingID, SD.FileRespondReceived
                FROM FIT_ExpressShipmentInfo FI WITH (NOLOCK)
                INNER JOIN FIT_ExpressSubmissionDetails SD WITH (NOLOCK)
                    ON SD.ExpressShipmentInfoID = FI.Id
                WHERE FI.IsActive = 1
                  AND FI.IsDeleted = 0
                  AND FI.ShipmentStatus IN ('Delivered', 'Submitted')
                  AND (
                      FI.ProcessingStatus = 'Processed'
                      OR (
                          FI.ProcessingStatus IN ('PendingSubmission', 'Processing')
                          AND SD.FileRespondSend IS NULL
                      )
                  )
                  AND (SD.FileRespondReceived IS NULL
                       OR SD.FileRespondReceived NOT LIKE '%Success%')
                  AND FI.Id = ?
            ", [$shipmentId]);

            // Debug if no rows were returned
            if (count($pending_booking_shipments) === 0) {
                $debugRow = DB::select("
                    SELECT FI.Id, FI.UPSShipmentNo, FI.IsActive, FI.IsDeleted,
                           FI.ShipmentStatus, FI.ProcessingStatus, FI.SCMBookingID,
                           SD.FileRespondSend, SD.FileRespondReceived
                    FROM FIT_ExpressShipmentInfo FI WITH (NOLOCK)
                    LEFT JOIN FIT_ExpressSubmissionDetails SD WITH (NOLOCK)
                        ON SD.ExpressShipmentInfoID = FI.Id
                    WHERE FI.Id = ?
                ", [$shipmentId]);

                if ($debugRow) {
                    $row = (array) $debugRow[0];

                    $failedConditions = [];
                    if ($row['IsActive'] != 1) $failedConditions[] = "IsActive != 1";
                    if ($row['IsDeleted'] != 0) $failedConditions[] = "IsDeleted != 0";
                    if (!in_array($row['ShipmentStatus'], ['Delivered', 'Submitted'])) {
                        $failedConditions[] = "ShipmentStatus not in (Delivered, Submitted)";
                    }

                    // Updated condition check to match the query logic
                    $processingStatusValid = (
                        $row['ProcessingStatus'] == 'Processed' ||
                        (
                            in_array($row['ProcessingStatus'], ['PendingSubmission', 'Processing']) &&
                            empty($row['FileRespondSend'])
                        )
                    );
                    if (!$processingStatusValid) {
                        $failedConditions[] = "ProcessingStatus condition not met (must be 'Processed' OR ('PendingSubmission'/'Processing' with null FileRespondSend))";
                    }

                    if (!empty($row['FileRespondReceived']) && str_contains($row['FileRespondReceived'], 'Success')) {
                        $failedConditions[] = "FileRespondReceived contains 'Success'";
                    }

                    Log::warning("Shipment {$shipmentId} did not meet pending conditions", [
                        'row' => $row,
                        'failed_conditions' => $failedConditions
                    ]);

                    $this->warn("Shipment {$shipmentId} found but excluded due to: " . implode(', ', $failedConditions));
                } else {
                    $this->error("Shipment {$shipmentId} not found in FIT_ExpressShipmentInfo.");
                }
            }
        } else {
            // Default: get TOP 10
            $pending_booking_shipments = DB::select("
                SELECT TOP 10 FI.Id, FI.UPSShipmentNo, SD.FileRespondSend, SD.SubmissionStatus
                FROM FIT_ExpressShipmentInfo FI WITH (NOLOCK)
                INNER JOIN FIT_ExpressSubmissionDetails SD WITH (NOLOCK)
                    ON SD.ExpressShipmentInfoID = FI.Id
                WHERE FI.IsActive = 1
                  AND FI.IsDeleted = 0
                  AND FI.ShipmentStatus IN ('Delivered', 'Submitted')
                  AND (
                      FI.ProcessingStatus = 'Processed'
                      OR (
                          FI.ProcessingStatus IN ('PendingSubmission', 'Processing')
                          AND SD.FileRespondSend IS NULL
                      )
                  )
                  AND (SD.FileRespondReceived IS NULL
                       OR SD.FileRespondReceived NOT LIKE '%Success%')
            ");
        }

        $this->info('Processing ' . count($pending_booking_shipments) . ' shipment(s)...');
        Log::info('Fetched pending shipments', [
            'count' => count($pending_booking_shipments),
            'shipment_ids' => array_column($pending_booking_shipments, 'Id'),
            'queries' => DB::getQueryLog(),
        ]);

        foreach ($pending_booking_shipments as $booking_shipment) {
            $this->info('Processing shipment ID: ' . $booking_shipment->Id);

            // Regenerate XML if FileRespondSend is null or if FileRespondReceived does not indicate success
            if (
                is_null($booking_shipment->FileRespondSend) ||
                !str_contains($booking_shipment->FileRespondReceived ?? '', 'Success')
            ) {
                $this->info("Regenerating XML for shipment ID: {$booking_shipment->Id} (FileRespondSend: " . (is_null($booking_shipment->FileRespondSend) ? 'NULL' : 'exists') . ", FileRespondReceived: " . ($booking_shipment->FileRespondReceived ?? 'NULL') . ")");

                // Reset FileRespondReceived to allow fresh processing
                FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)
                    ->update([
                        'FileRespondReceived' => null,
                        'LastModifiedBy' => 'System',
                        'LastModifiedOn' => Carbon::now(),
                    ]);

                // Execute the stored procedure to generate XML
                $sp_results = DB::select(
                    "SET NOCOUNT ON;
                    DECLARE @Status AS VARCHAR(15),
                            @Remark AS VARCHAR(100),
                            @XMLstring AS NVARCHAR(MAX);
                    EXEC [dbo].[sp_SCMBookingIntegrationFORFitEx]
                        @ShipmentID = ?,
                        @Status = @Status OUTPUT,
                        @Remark = @Remark OUTPUT,
                        @XMLstring = @XMLstring OUTPUT;
                    SELECT @Status AS Status, @Remark AS Remark, @XMLstring AS XMLstring;",
                    [$booking_shipment->Id]
                );

                $sp_result = $sp_results[0];

                if ($sp_result->Status === 'Failed') {
                    Log::error("Stored procedure failed for shipment ID: {$booking_shipment->Id}", [
                        'remark' => $sp_result->Remark
                    ]);
                    $this->error("Failed to generate XML for shipment ID: {$booking_shipment->Id}. Remark: {$sp_result->Remark}");
                    continue; // Skip to next shipment
                }

                if (empty($sp_result->XMLstring)) {
                    Log::error("Stored procedure returned empty XML for shipment ID: {$booking_shipment->Id}");
                    $this->error("No XML generated for shipment ID: {$booking_shipment->Id}");
                    continue; // Skip to next shipment
                }

                // Assign the generated XML to FileRespondSend
                $booking_shipment->FileRespondSend = $sp_result->XMLstring;
                Log::info("XML generated for shipment ID: {$booking_shipment->Id}", [
                    'xml_length' => strlen($sp_result->XMLstring)
                ]);

                // Update or create FIT_ExpressSubmissionDetails with the generated XML
                $submission_exists = FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)->exists();
                if ($submission_exists) {
                    FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)
                        ->update([
                            'FileRespondSend' => $sp_result->XMLstring,
                            'LastModifiedBy' => 'System',
                            'LastModifiedOn' => Carbon::now(),
                        ]);
                } else {
                    FIT_ExpressSubmissionDetail::create([
                        'Id' => Str::uuid(),
                        'ExpressShipmentInfoID' => $booking_shipment->Id,
                        'ReferenceNo' => $booking_shipment->UPSShipmentNo,
                        'FileRespondSend' => $sp_result->XMLstring,
                        'CreatedBy' => 'System',
                        'LastModifiedBy' => 'System',
                        'CreatedOn' => Carbon::now(),
                        'LastModifiedOn' => Carbon::now(),
                    ]);
                }
            }

            $this->pushXMLToSCM($booking_shipment);
        }

        $executionTime = microtime(true) - $startTime;
        Log::info('SCM:Integration completed', [
            'execution_time_seconds' => round($executionTime, 2),
            'processed_count' => count($pending_booking_shipments),
        ]);

        return 0;
    } catch (\Throwable $e) {
        Log::error('SCM:Integration failed', [
            'error' => $e->getMessage(),
            'exception_class' => get_class($e),
            'trace' => $e->getTraceAsString(),
            'queries' => DB::getQueryLog(),
        ]);
        $this->error('SCM:Integration failed: ' . $e->getMessage());
        return 1;
    } finally {
        DB::disableQueryLog();
    }
}
    /**
     * Push XML to SCM.
     *
     * @param  object  $booking_shipment
     * @return bool
     */
    private function pushXMLToSCM($booking_shipment)
    {
        $scmXmlAccessToken = $this->generateToken();

        $submission_exists = FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)->exists();

        $booking_xml = $booking_shipment->FileRespondSend;

        // Validate XML
        libxml_use_internal_errors(true);
        $doc = simplexml_load_string($booking_xml);
        if (!$doc) {
            $errors = libxml_get_errors();
            $errorMessages = array_map(fn($e) => $e->message, $errors);
            $this->error('Invalid XML: ' . implode(', ', $errorMessages));

            Log::error($errors);
            if ($submission_exists) {
                FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)
                    ->update([
                        "ReferenceNo" => $booking_shipment->UPSShipmentNo,
                        "FileRespondSend" => $booking_xml,
                        "FileRespondReceived" => 'XML File Not Properly created',
                        "AddChargeRespond" => 'XML Error',
                        "DocumentRespond" => 'XML Error',
                        "CreatedBy" => 'System',
                        "LastModifiedBy" => 'System',
                        "CreatedOn" => Carbon::now(),
                        "LastModifiedOn" => Carbon::now(),
                    ]);
            } else {
                FIT_ExpressSubmissionDetail::create([
                    "Id" => Str::uuid(),
                    "ExpressShipmentInfoID" => $booking_shipment->Id,
                    "ReferenceNo" => $booking_shipment->UPSShipmentNo,
                    "FileRespondSend" => $booking_xml,
                    "FileRespondReceived" => 'XML File Not Properly created',
                    "AddChargeRespond" => 'XML Error',
                    "DocumentRespond" => 'XML Error',
                    "CreatedBy" => 'System',
                    "LastModifiedBy" => 'System',
                    "CreatedOn" => Carbon::now(),
                    "LastModifiedOn" => Carbon::now(),
                ]);
            }
            libxml_clear_errors();
            return false;
        }

        if ($scmXmlAccessToken['status']) {
            $scm_push_url = (App::environment() == 'PRODUCTION') ? 'https://hhtapi.freightintime.com/api/v1/Booking/ProcessBooking' : 'https://hhtuat.freightintime.com/api/v1/Booking/ProcessBookingNew';

            $curl = curl_init();
            curl_setopt_array(
                $curl,
                array(
                    CURLOPT_URL => $scm_push_url,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS => $booking_xml,
                    CURLOPT_HTTPHEADER => array(
                        'Content-Type: application/xml; php=utf-8',
                        'Authorization: Bearer ' . $scmXmlAccessToken['data'],
                        "Content-Length: " . strlen($booking_xml),
                        "Connection: keep-alive",
                        "Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8"
                    ),
                )
            );

            $response = curl_exec($curl);
            if (curl_errno($curl)) {
                $error_msg = curl_error($curl);
            }
            curl_close($curl);

            if (isset($error_msg)) {
                $this->error("cURL error: " . $error_msg);
                Log::error('Curl Error');
                return false;
            }

            $xml = simplexml_load_string($response, null, LIBXML_NOCDATA);
            $json = json_encode($xml);
            $xml_array_response = json_decode($json, TRUE);

            Log::info(json_encode($xml_array_response));

            if (count($xml_array_response) == 1 && in_array('Message', array_keys($xml_array_response))) {
                $this->info(json_encode($xml_array_response));
                Log::warning(json_encode($xml_array_response['Message']));
                return false;
            }

            if ($xml_array_response['Transaction']['Status'] == 'Fail') {
                $erro = array();
                foreach ($xml_array_response['Transaction']['Errors']['Error'] as $key => $value) {
                    if (is_numeric($key)) {
                        array_push($erro, $value['Description']);
                    } else {
                        array_push($erro, $xml_array_response['Transaction']['Errors']['Error']['Description']);
                        break;
                    }
                }
                $error_response = [
                    'TransactionID' => ($xml_array_response['Transaction']['ID'] ?? $xml_array_response['Transaction']['TransactionId']),
                    'Errors' => $erro
                ];
                $error_string = json_encode($error_response['Errors']);
                Log::warning("XML Push Errors For " . ($xml_array_response['Transaction']['ID'] ?? $xml_array_response['Transaction']['TransactionId']) . " " . $error_string);
                foreach ($erro as $item) {
                    if (strpos($item, "already exists") !== false) {
                        $error_string = "Successfully Pushed";
                    } else {
                        $error_string = $error_string;
                    }
                }
                if ($submission_exists) {
                    FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)
                        ->update([
                            "ReferenceNo" => $booking_shipment->UPSShipmentNo,
                            "FileRespondSend" => $booking_xml,
                            "FileRespondReceived" => $error_string,
                            "CreatedBy" => 'System',
                            "LastModifiedBy" => 'System',
                            "CreatedOn" => Carbon::now(),
                            "LastModifiedOn" => Carbon::now(),
                        ]);
                } else {
                    FIT_ExpressSubmissionDetail::create([
                        "Id" => Str::uuid(),
                        "ExpressShipmentInfoID" => $booking_shipment->Id,
                        "ReferenceNo" => $booking_shipment->UPSShipmentNo,
                        "FileRespondSend" => $booking_xml,
                        "FileRespondReceived" => $error_string,
                        "CreatedBy" => 'System',
                        "LastModifiedBy" => 'System',
                        "CreatedOn" => Carbon::now(),
                        "LastModifiedOn" => Carbon::now(),
                    ]);
                }
                return false;
            } else {
                Log::notice('Shipment  ' . date('Y-m-d H:i:s') . ' pushed Successfully');
                Log::notice(json_encode($xml_array_response));
                $updateResult = DB::table('FIT_ExpressShipmentInfo')
                    ->where('Id', $booking_shipment->Id)->update([
                        "SCMBookingNO" => $xml_array_response['Transaction']['ID'],
                        "SCMBookingID" => $xml_array_response['Transaction']['TransactionId'],
                        "LastModifiedBy" => 'System',
                        "LastModifiedOn" => Carbon::now(),
                    ]);
                if ($updateResult === 0) {
                    Log::error('Failed to update SCMBookingID for shipment', ['shipment_id' => $booking_shipment->Id]);
                }
                $process_update = DB::select(
                    "SET NOCOUNT ON;
                    Declare @ShipmentInfoID as Uniqueidentifier,
                    @Status as Varchar(30),
                    @Remark as Varchar(1000)
                    Exec [dbo].[Sp_SCMBookingUpdate]
                    @ShipmentInfoID = ?,
                    @Status = @Status Output,
                    @Remark = @Remark Output
                    Select @Status as Status,
                    @Remark as Remark",
                    [$booking_shipment->Id]
                )[0];

                Log::info($process_update->Remark);
                if ($process_update->Status != 'Failed') {
                    $charge_results = DB::select(
                        'SET NOCOUNT ON;
                        Declare @ShipmentInfoID as Uniqueidentifier,
                        @Status as Varchar(30),
                        @Remark as Varchar(1000)
                        Exec [dbo].[sp_FITExpress_AddCharges]
                        @ShipmentInfoID = ?,
                        @status=@status OUTPUT,
                        @Remark =@Remark OUTPUT
                        Select @Status as Status, @Remark as Remark',
                        [$booking_shipment->Id]
                    );

                    if ($charge_results[0]->Status != 'Failed') {
                        Log::notice($booking_shipment->Id . " Charges Pushed " . $charge_results[0]->Remark);
                    } else {
                        Log::error($booking_shipment->Id . " Charges Not Pushed " . $charge_results[0]->Remark);
                    }

                    $doc_results = DB::select(
                        'SET NOCOUNT ON;
                        Declare @ShipmentInfoID as Uniqueidentifier,
                        @Status as Varchar(30),
                        @Remark as Varchar(1000)
                        Exec [dbo].[Sp_AddDocumentRecord]
                        @ShipmentInfoID = ?,
                        @status=@status OUTPUT,
                        @Remark =@Remark OUTPUT
                        Select @Status as Status, @Remark as Remark',
                        [$booking_shipment->Id]
                    );

                    if ($doc_results[0]->Status != 'Failed') {
                        Log::notice($booking_shipment->Id . " Documents Pushed " . $doc_results[0]->Remark);
                    } else {
                        Log::error($booking_shipment->Id . " Documents Not Pushed " . $doc_results[0]->Remark);
                    }

                    if ($submission_exists) {
                        FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)
                            ->update([
                                "ReferenceNo" => $booking_shipment->UPSShipmentNo,
                                "FileRespondSend" => $booking_xml,
                                "FileRespondReceived" => $xml_array_response['Transaction']['Status'],
                                "AddChargeRespond" => $doc_results[0]->Remark,
                                "DocumentRespond" => $doc_results[0]->Remark,
                                "CreatedBy" => 'System',
                                "LastModifiedBy" => 'System',
                                "CreatedOn" => Carbon::now(),
                                "LastModifiedOn" => Carbon::now(),
                            ]);
                    } else {
                        FIT_ExpressSubmissionDetail::create([
                            "Id" => Str::uuid(),
                            "ExpressShipmentInfoID" => $booking_shipment->Id,
                            "ReferenceNo" => $booking_shipment->UPSShipmentNo,
                            "FileRespondSend" => $booking_xml,
                            "FileRespondReceived" => $xml_array_response['Transaction']['Status'],
                            "AddChargeRespond" => $doc_results[0]->Remark,
                            "DocumentRespond" => $doc_results[0]->Remark,
                            "CreatedBy" => 'System',
                            "LastModifiedBy" => 'System',
                            "CreatedOn" => Carbon::now(),
                            "LastModifiedOn" => Carbon::now(),
                        ]);
                    }
                }
            }
        } else {
            Log::error('Token Generation Error.');
        }
    }

    /**
     * Generate SCM XML access token.
     *
     * @return array
     */
    private function generateToken()
    {
        $scm_url = (App::environment() == 'PRODUCTION') ? 'https://hhtapi.freightintime.com/token' : 'https://hhtuat.freightintime.com/token';

        $curl = curl_init();
        curl_setopt_array(
            $curl,
            array(
                CURLOPT_URL => $scm_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => 'grant_type=password&username=fitexpress&password=Forwarder@8082',
                CURLOPT_HTTPHEADER => array('Content-Type: application/x-www-form-urlencoded'),
            )
        );

        $response = curl_exec($curl);

        curl_close($curl);

        if (isset($error_msg)) {
            return ['status' => false, 'data' => $error_msg];
        }

        $responseObj = json_decode($response);

        if (!isset($responseObj->access_token)) {
            Log::error('SCM token response missing access_token', ['response' => $response]);
            return ['status' => false, 'data' => 'Missing access_token in response'];
        }

        return ['status' => true, 'data' => $responseObj->access_token];
    }

//     private function generateToken()
// {
//     $scm_url = (App::environment() == 'PRODUCTION')
//         ? 'https://hhtapi.freightintime.com/token'
//         : 'https://hhtuat.freightintime.com/token';

//     $curl = curl_init();
//     curl_setopt_array($curl, [
//         CURLOPT_URL => $scm_url,
//         CURLOPT_RETURNTRANSFER => true,
//         CURLOPT_ENCODING => '',
//         CURLOPT_MAXREDIRS => 10,
//         CURLOPT_TIMEOUT => 30,
//         CURLOPT_FOLLOWLOCATION => true,
//         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//         CURLOPT_CUSTOMREQUEST => 'POST',
//         CURLOPT_POSTFIELDS => 'grant_type=password&username=fitexpress&password=Forwarder@8082',
//         CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
//     ]);

//     $response = curl_exec($curl);
//     $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
//     $curlError = curl_error($curl);
//     curl_close($curl);

//     // Log everything for debugging
//     Log::info('Token request sent', [
//         'url' => $scm_url,
//         'http_code' => $httpCode,
//         'curl_error' => $curlError,
//         'response' => $response,
//     ]);

//     if ($curlError) {
//         Log::error('cURL error in token generation', ['error' => $curlError]);
//         return ['status' => false, 'data' => $curlError];
//     }

//     if ($httpCode !== 200) {
//         Log::error('Token endpoint returned non-200', [
//             'http_code' => $httpCode,
//             'response' => $response
//         ]);
//         return ['status' => false, 'data' => "HTTP $httpCode"];
//     }

//     $responseObj = json_decode($response);

//     if (!$responseObj || !isset($responseObj->access_token)) {
//         Log::error('SCM token response missing access_token', [
//             'response' => $response,
//             'decoded' => $responseObj
//         ]);
//         return ['status' => false, 'data' => 'Missing access_token'];
//     }

//     return ['status' => true, 'data' => $responseObj->access_token];
// }

}
