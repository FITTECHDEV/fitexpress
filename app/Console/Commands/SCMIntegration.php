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

    protected $messages = []; // Store messages for each shipment

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $this->info('⚡ Command started');
        Log::info('⚡ SCM:Integration command started', [
            'timestamp' => Carbon::now()->toDateTimeString(),
        ]);

        $startTime = microtime(true);

        try {
            // Validate .env configuration
            $requiredEnv = ['SCM_TOKEN_URL', 'SCM_BOOKING_URL', 'SCM_USERNAME', 'SCM_PASSWORD'];
            foreach ($requiredEnv as $key) {
                if (empty(env($key))) {
                    $message = "Missing environment variable: {$key}";
                    Log::error($message);
                    $this->error($message);
                    $this->messages['global'] = $message;
                    $this->outputMessages();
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
                      AND FI.ProcessingStatus = 'Processed'
                      AND FI.SCMBookingID IS NULL
                      AND (SD.FileRespondReceived IS NULL OR SD.FileRespondReceived NOT LIKE '%Success%')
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
                        if (!in_array($row['ShipmentStatus'], ['Delivered', 'Submitted'])) $failedConditions[] = "ShipmentStatus not in (Delivered, Submitted)";
                        if ($row['ProcessingStatus'] != 'Processed') $failedConditions[] = "ProcessingStatus != 'Processed'";
                        if (!empty($row['SCMBookingID'])) $failedConditions[] = "SCMBookingID not null";
                        if (!empty($row['FileRespondReceived']) && stripos($row['FileRespondReceived'], 'Success') !== false) {
                            $failedConditions[] = "FileRespondReceived contains 'Success'";
                        }

                        $message = "Shipment {$shipmentId} found but excluded due to: " . implode(', ', $failedConditions);
                        Log::warning($message, [
                            'row' => $row,
                            'failed_conditions' => $failedConditions,
                        ]);
                        $this->warn($message);
                        $this->messages[$shipmentId] = $message;
                        $this->outputMessages();
                        return 0;
                    } else {
                        $message = "Shipment {$shipmentId} not found in FIT_ExpressShipmentInfo.";
                        $this->error($message);
                        $this->messages[$shipmentId] = $message;
                        $this->outputMessages();
                        return 0;
                    }
                }
            } else {
                $pending_booking_shipments = DB::select("
                    SELECT TOP 10 FI.Id, FI.UPSShipmentNo, SD.FileRespondSend, SD.SubmissionStatus
                    FROM FIT_ExpressShipmentInfo FI WITH (NOLOCK)
                    INNER JOIN FIT_ExpressSubmissionDetails SD WITH (NOLOCK)
                        ON SD.ExpressShipmentInfoID = FI.Id
                    WHERE FI.IsActive = 1
                      AND FI.IsDeleted = 0
                      AND FI.ShipmentStatus IN ('Delivered', 'Submitted')
                      AND FI.ProcessingStatus = 'Processed'
                      AND FI.SCMBookingID IS NULL
                      AND (SD.FileRespondReceived IS NULL OR SD.FileRespondReceived NOT LIKE '%Success%')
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
                Log::info('Processing shipment', [
                    'shipment_id' => $booking_shipment->Id,
                    'ups_shipment_no' => $booking_shipment->UPSShipmentNo,
                    'file_respond_received' => $booking_shipment->FileRespondReceived ?? 'NULL',
                ]);

                // Generate XML via stored procedure
                $this->info("Generating XML for shipment ID: {$booking_shipment->Id} via stored procedure [dbo].[sp_SCMBookingIntegrationFORFitEx].");
                Log::info('Generating XML via stored procedure [dbo].[sp_SCMBookingIntegrationFORFitEx]', [
                    'shipment_id' => $booking_shipment->Id,
                ]);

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
                    $message = "Failed to generate XML for shipment ID: {$booking_shipment->Id}. Remark: {$sp_result->Remark}";
                    Log::error("Stored procedure [dbo].[sp_SCMBookingIntegrationFORFitEx] failed", [
                        'shipment_id' => $booking_shipment->Id,
                        'remark' => $sp_result->Remark,
                    ]);
                    $this->error($message);
                    $this->messages[$booking_shipment->Id] = $message;
                    continue;
                }

                if (empty($sp_result->XMLstring)) {
                    $message = "No XML generated for shipment ID: {$booking_shipment->Id}";
                    Log::error("Stored procedure [dbo].[sp_SCMBookingIntegrationFORFitEx] returned empty XML", [
                        'shipment_id' => $booking_shipment->Id,
                    ]);
                    $this->error($message);
                    $this->messages[$booking_shipment->Id] = $message;
                    continue;
                }

                $booking_shipment->FileRespondSend = $sp_result->XMLstring;
                Log::info("XML successfully generated by stored procedure [dbo].[sp_SCMBookingIntegrationFORFitEx] for shipment ID: {$booking_shipment->Id}", [
                    'xml_length' => strlen($sp_result->XMLstring),
                    'xml_snippet' => substr($sp_result->XMLstring, 0, 500),
                ]);
                $this->info("XML generated for shipment ID: {$booking_shipment->Id} (Length: " . strlen($sp_result->XMLstring) . " characters).");

                // Update FIT_ExpressSubmissionDetails with the generated XML
                $submission_exists = FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)->exists();
                if ($submission_exists) {
                    FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)
                        ->update([
                            'FileRespondSend' => $sp_result->XMLstring,
                            'LastModifiedBy' => 'System',
                            'LastModifiedOn' => Carbon::now(),
                        ]);
                    Log::info("Updated FIT_ExpressSubmissionDetails with new XML for shipment ID: {$booking_shipment->Id}");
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
                    Log::info("Created new FIT_ExpressSubmissionDetails record with XML for shipment ID: {$booking_shipment->Id}");
                }

                $result = $this->pushXMLToSCM($booking_shipment);
                if ($result !== true) {
                    // Message already set in pushXMLToSCM
                    continue;
                }

                // If we reach here, SCM push was successful
                $this->messages[$booking_shipment->Id] = "SCM integration successful for shipment ID: {$booking_shipment->Id}";
            }

            $executionTime = microtime(true) - $startTime;
            Log::info('SCM:Integration completed', [
                'execution_time_seconds' => round($executionTime, 2),
                'processed_count' => count($pending_booking_shipments),
                'messages' => $this->messages,
            ]);
            $this->info("SCM:Integration completed in " . round($executionTime, 2) . " seconds. Processed " . count($pending_booking_shipments) . " shipment(s).");

            $this->outputMessages();
            return 0;

        } catch (\Throwable $e) {
            $message = 'SCM:Integration failed: ' . $e->getMessage();
            Log::error('SCM:Integration failed', [
                'error' => $e->getMessage(),
                'exception_class' => get_class($e),
                'trace' => $e->getTraceAsString(),
                'queries' => DB::getQueryLog(),
            ]);
            $this->error($message);
            $this->messages['global'] = $message;
            $this->outputMessages();
            return 1;
        } finally {
            DB::disableQueryLog();
        }
    }

    /**
     * Output collected messages as JSON.
     */
    private function outputMessages()
    {
        Log::debug('Outputting messages as JSON', ['messages' => $this->messages]);
        $this->output->write(json_encode($this->messages, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));
    }

    /**
     * Push XML to SCM.
     *
     * @param  object  $booking_shipment
     * @return bool
     */
    private function pushXMLToSCM($booking_shipment)
    {
        Log::info('Attempting to push XML to SCM for shipment ID: ' . $booking_shipment->Id);
        $scmXmlAccessToken = $this->generateToken();

        if (!$scmXmlAccessToken['status']) {
            $message = "Token generation failed for shipment ID: {$booking_shipment->Id}: {$scmXmlAccessToken['data']}";
            Log::error($message);
            $this->messages[$booking_shipment->Id] = $message;
            $this->error($message);
            return false;
        }

        $submission_exists = FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)->exists();
        $booking_xml = $booking_shipment->FileRespondSend;

        // Validate XML
        libxml_use_internal_errors(true);
        $doc = simplexml_load_string($booking_xml);
        if (!$doc) {
            $errors = libxml_get_errors();
            $errorMessages = array_map(fn($e) => $e->message, $errors);
            $message = 'Invalid XML for shipment ID: ' . $booking_shipment->Id . ': ' . implode(', ', $errorMessages);
            $this->error($message);
            Log::error($message, [
                'errors' => $errorMessages,
                'xml_snippet' => substr($booking_xml, 0, 500),
            ]);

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
                Log::info("Updated FIT_ExpressSubmissionDetails with error status for shipment ID: {$booking_shipment->Id}");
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
                Log::info("Created FIT_ExpressSubmissionDetails with error status for shipment ID: {$booking_shipment->Id}");
            }
            libxml_clear_errors();
            $this->messages[$booking_shipment->Id] = $message;
            return false;
        }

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
            $message = "cURL error for shipment ID: {$booking_shipment->Id}: {$error_msg}";
            $this->error($message);
            Log::error('cURL error for shipment ID: ' . $booking_shipment->Id, [
                'error' => $error_msg,
            ]);
            curl_close($curl);
            $this->messages[$booking_shipment->Id] = $message;
            return false;
        }
        curl_close($curl);

        $xml = simplexml_load_string($response, null, LIBXML_NOCDATA);
        if (!$xml) {
            $message = "Failed to parse SCM response XML for shipment ID: {$booking_shipment->Id}";
            Log::error($message, ['response' => substr($response, 0, 500)]);
            $this->messages[$booking_shipment->Id] = $message;
            $this->error($message);
            return false;
        }

        $json = json_encode($xml);
        $xml_array_response = json_decode($json, TRUE);

        Log::info('SCM response for shipment ID: ' . $booking_shipment->Id, [
            'response' => $xml_array_response,
        ]);

        if (count($xml_array_response) == 1 && isset($xml_array_response['Message'])) {
            $message = "SCM response error for shipment ID: {$booking_shipment->Id}: {$xml_array_response['Message']}";
            $this->error($message);
            Log::warning($message, [
                'message' => $xml_array_response['Message'],
            ]);

            if ($submission_exists) {
                FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)
                    ->update([
                        "ReferenceNo" => $booking_shipment->UPSShipmentNo,
                        "FileRespondSend" => $booking_xml,
                        "FileRespondReceived" => $xml_array_response['Message'],
                        "CreatedBy" => 'System',
                        "LastModifiedBy" => 'System',
                        "CreatedOn" => Carbon::now(),
                        "LastModifiedOn" => Carbon::now(),
                    ]);
                Log::info("Updated FIT_ExpressSubmissionDetails with error response for shipment ID: {$booking_shipment->Id}");
            } else {
                FIT_ExpressSubmissionDetail::create([
                    "Id" => Str::uuid(),
                    "ExpressShipmentInfoID" => $booking_shipment->Id,
                    "ReferenceNo" => $booking_shipment->UPSShipmentNo,
                    "FileRespondSend" => $booking_xml,
                    "FileRespondReceived" => $xml_array_response['Message'],
                    "CreatedBy" => 'System',
                    "LastModifiedBy" => 'System',
                    "CreatedOn" => Carbon::now(),
                    "LastModifiedOn" => Carbon::now(),
                ]);
                Log::info("Created FIT_ExpressSubmissionDetails with error response for shipment ID: {$booking_shipment->Id}");
            }

            $this->messages[$booking_shipment->Id] = $message;
            return false;
        }

        if (isset($xml_array_response['Transaction']['Status']) && $xml_array_response['Transaction']['Status'] == 'Fail') {
            $erro = [];
            $errors = $xml_array_response['Transaction']['Errors']['Error'] ?? [];
            if (isset($errors['Description'])) {
                $erro = [(string)$errors['Description']];
            } else {
                foreach ($errors as $key => $value) {
                    if (is_numeric($key)) {
                        $erro[] = (string)$value['Description'];
                    } else {
                        $erro[] = (string)$xml_array_response['Transaction']['Errors']['Error']['Description'];
                        break;
                    }
                }
            }
            $error_response = [
                'TransactionID' => ($xml_array_response['Transaction']['ID'] ?? $xml_array_response['Transaction']['TransactionId'] ?? 'Unknown'),
                'Errors' => $erro,
            ];
            $error_string = json_encode($erro, JSON_UNESCAPED_SLASHES);
            $message = "SCM push failed for shipment ID: {$booking_shipment->Id}. Errors: {$error_string}";
            Log::warning("XML Push Errors for Transaction ID: " . $error_response['TransactionID'], [
                'shipment_id' => $booking_shipment->Id,
                'errors' => $error_string,
            ]);

            $fileRespondReceived = $error_string;
            foreach ($erro as $item) {
                if (stripos($item, "already exists") !== false) {
                    $fileRespondReceived = "Successfully Pushed";
                    $message = "SCM integration successful for shipment ID: {$booking_shipment->Id} (already exists)";
                }
            }

            if ($submission_exists) {
                FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)
                    ->update([
                        "ReferenceNo" => $booking_shipment->UPSShipmentNo,
                        "FileRespondSend" => $booking_xml,
                        "FileRespondReceived" => $fileRespondReceived,
                        "CreatedBy" => 'System',
                        "LastModifiedBy" => 'System',
                        "CreatedOn" => Carbon::now(),
                        "LastModifiedOn" => Carbon::now(),
                    ]);
                Log::info("Updated FIT_ExpressSubmissionDetails with error response for shipment ID: {$booking_shipment->Id}");
            } else {
                FIT_ExpressSubmissionDetail::create([
                    "Id" => Str::uuid(),
                    "ExpressShipmentInfoID" => $booking_shipment->Id,
                    "ReferenceNo" => $booking_shipment->UPSShipmentNo,
                    "FileRespondSend" => $booking_xml,
                    "FileRespondReceived" => $fileRespondReceived,
                    "CreatedBy" => 'System',
                    "LastModifiedBy" => 'System',
                    "CreatedOn" => Carbon::now(),
                    "LastModifiedOn" => Carbon::now(),
                ]);
                Log::info("Created FIT_ExpressSubmissionDetails with error response for shipment ID: {$booking_shipment->Id}");
            }

            $this->messages[$booking_shipment->Id] = $message;
            $this->error($message);
            return false;
        }

        // Successful SCM push
        Log::notice('Shipment pushed successfully on ' . date('Y-m-d H:i:s'), [
            'shipment_id' => $booking_shipment->Id,
            'transaction_id' => $xml_array_response['Transaction']['ID'] ?? $xml_array_response['Transaction']['TransactionId'] ?? 'Unknown',
        ]);
        $updateResult = DB::table('FIT_ExpressShipmentInfo')
            ->where('Id', $booking_shipment->Id)->update([
                "SCMBookingNO" => $xml_array_response['Transaction']['ID'] ?? null,
                "SCMBookingID" => $xml_array_response['Transaction']['TransactionId'] ?? null,
                "LastModifiedBy" => 'System',
                "LastModifiedOn" => Carbon::now(),
            ]);
        if ($updateResult === 0) {
            $message = "Failed to update SCMBookingID for shipment ID: {$booking_shipment->Id}";
            Log::error('Failed to update SCMBookingID for shipment', [
                'shipment_id' => $booking_shipment->Id,
            ]);
            $this->messages[$booking_shipment->Id] = $message;
            $this->error($message);
            return false;
        }

        $process_update = DB::select(
            "SET NOCOUNT ON;
            DECLARE @ShipmentInfoID AS Uniqueidentifier,
                    @Status AS Varchar(30),
                    @Remark AS Varchar(1000)
            EXEC [dbo].[Sp_SCMBookingUpdate]
                @ShipmentInfoID = ?,
                @Status = @Status OUTPUT,
                @Remark = @Remark OUTPUT
            SELECT @Status AS Status, @Remark AS Remark",
            [$booking_shipment->Id]
        )[0];

        Log::info('SCM Booking Update result for shipment ID: ' . $booking_shipment->Id, [
            'status' => $process_update->Status,
            'remark' => $process_update->Remark,
        ]);

        if ($process_update->Status == 'Failed') {
            $message = "SCM booking update failed for shipment ID: {$booking_shipment->Id}: {$process_update->Remark}";
            Log::error($message);
            $this->messages[$booking_shipment->Id] = $message;
            $this->error($message);
            return false;
        }

        $charge_results = DB::select(
            'SET NOCOUNT ON;
            DECLARE @ShipmentInfoID AS Uniqueidentifier,
                    @Status AS Varchar(30),
                    @Remark AS Varchar(1000)
            EXEC [dbo].[Sp_AddFITExpressCharges]
                @ShipmentInfoID = ?,
                @status=@status OUTPUT,
                @Remark =@Remark OUTPUT
            SELECT @Status AS Status, @Remark AS Remark',
            [$booking_shipment->Id]
        );

        if ($charge_results[0]->Status == 'Failed') {
            $message = "Charges push failed for shipment ID: {$booking_shipment->Id}: {$charge_results[0]->Remark}";
            Log::error($message);
            $this->messages[$booking_shipment->Id] = $message;
            $this->error($message);
            return false;
        } else {
            Log::notice("Charges pushed for shipment ID: {$booking_shipment->Id}", [
                'remark' => $charge_results[0]->Remark,
            ]);
        }

        $doc_results = DB::select(
            'SET NOCOUNT ON;
            DECLARE @ShipmentInfoID AS Uniqueidentifier,
                    @Status AS Varchar(30),
                    @Remark AS Varchar(1000)
            EXEC [dbo].[Sp_AddDocumentRecord]
                @ShipmentInfoID = ?,
                @status=@status OUTPUT,
                @Remark =@Remark OUTPUT
            SELECT @Status AS Status, @Remark AS Remark',
            [$booking_shipment->Id]
        );

        if ($doc_results[0]->Status == 'Failed') {
            $message = "Documents push failed for shipment ID: {$booking_shipment->Id}: {$doc_results[0]->Remark}";
            Log::error($message);
            $this->messages[$booking_shipment->Id] = $message;
            $this->error($message);
            return false;
        } else {
            Log::notice("Documents pushed for shipment ID: {$booking_shipment->Id}", [
                'remark' => $doc_results[0]->Remark,
            ]);
        }

        if ($submission_exists) {
            FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)
                ->update([
                    "ReferenceNo" => $booking_shipment->UPSShipmentNo,
                    "FileRespondSend" => $booking_xml,
                    "FileRespondReceived" => $xml_array_response['Transaction']['Status'],
                    "AddChargeRespond" => $charge_results[0]->Remark,
                    "DocumentRespond" => $doc_results[0]->Remark,
                    "CreatedBy" => 'System',
                    "LastModifiedBy" => 'System',
                    "CreatedOn" => Carbon::now(),
                    "LastModifiedOn" => Carbon::now(),
                ]);
            Log::info("Updated FIT_ExpressSubmissionDetails with SCM response for shipment ID: {$booking_shipment->Id}");
        } else {
            FIT_ExpressSubmissionDetail::create([
                "Id" => Str::uuid(),
                "ExpressShipmentInfoID" => $booking_shipment->Id,
                "ReferenceNo" => $booking_shipment->UPSShipmentNo,
                "FileRespondSend" => $booking_xml,
                "FileRespondReceived" => $xml_array_response['Transaction']['Status'],
                "AddChargeRespond" => $charge_results[0]->Remark,
                "DocumentRespond" => $doc_results[0]->Remark,
                "CreatedBy" => 'System',
                "LastModifiedBy" => 'System',
                "CreatedOn" => Carbon::now(),
                "LastModifiedOn" => Carbon::now(),
            ]);
            Log::info("Created FIT_ExpressSubmissionDetails with SCM response for shipment ID: {$booking_shipment->Id}");
        }

        return true;
    }

    /**
     * Generate SCM XML access token.
     *
     * @return array
     */
    private function generateToken()
    {
        Log::info('Generating SCM access token');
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
                CURLOPT_POSTFIELDS => 'grant_type=password&username=fitexpress&password=Forwarder@8082UAT',
                CURLOPT_HTTPHEADER => array('Content-Type: application/x-www-form-urlencoded'),
            )
        );

        $response = curl_exec($curl);

        if (curl_errno($curl)) {
            $error_msg = curl_error($curl);
            Log::error('cURL error during token generation', [
                'error' => $error_msg,
            ]);
            curl_close($curl);
            return ['status' => false, 'data' => $error_msg];
        }
        curl_close($curl);

        $responseObj = json_decode($response);

        if (!isset($responseObj->access_token)) {
            Log::error('SCM token response missing access_token', [
                'response' => $response,
            ]);
            return ['status' => false, 'data' => 'Missing access_token in response'];
        }

        Log::info('SCM access token generated successfully');
        return ['status' => true, 'data' => $responseObj->access_token];
    }
}
