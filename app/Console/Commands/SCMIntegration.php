<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\FIT_ExpressSubmissionDetail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SCMIntegration extends Command
{
    protected $signature = 'SCM:Integration';
    protected $description = 'Push XML Requests To SCM (Create Booking), Push Charges, and Documents';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $startTime = microtime(true);
        Log::info('SCM:Integration started', ['timestamp' => now()->toDateTimeString()]);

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

            // Enable query logging
            DB::enableQueryLog();

            $comparisonDate = '2024-08-10';
            Log::debug('Comparison date', ['date' => $comparisonDate]);

            // Note: Single quotes in PHP ('Delivered') become single quotes in SQL ('Delivered')
            $pending_booking_shipments = DB::select("
                SELECT FI.Id, FI.UPSShipmentNo, SD.FileRespondSend
                FROM FIT_ExpressShipmentInfo FI WITH (NOLOCK)
                INNER JOIN FIT_ExpressSubmissionDetails SD WITH (NOLOCK) ON SD.ExpressShipmentInfoID = FI.Id
                WHERE FI.IsActive = 1
                AND FI.IsDeleted = 0
                AND FI.ShipmentStatus IN ('Delivered', 'Submitted')
                AND FI.ProcessingStatus = 'Processed'
                AND FI.SCMBookingID IS NULL
                AND CAST(FI.CreatedOn AS DATE) > ?
            ", [$comparisonDate]);

            Log::info('Fetched pending shipments', [
                'count' => count($pending_booking_shipments),
                'shipment_ids' => array_column($pending_booking_shipments, 'Id'),
                'queries' => DB::getQueryLog(),
            ]);

            $this->info(count($pending_booking_shipments) . ' pending shipment(s) found.');
            if (count($pending_booking_shipments) == 0) {
                Log::notice('No Data for pushing to SCM');
                return 0;
            }

            foreach ($pending_booking_shipments as $booking_shipment) {
                $this->info('Processing shipment ID: ' . $booking_shipment->Id);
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
                'error' => method_exists($e, 'getMessage') ? $e->getMessage() : 'No message available',
                'exception_class' => get_class($e),
                'trace' => $e->getTraceAsString(),
                'queries' => DB::getQueryLog(),
            ]);
            // Log schema for debugging
            try {
                $schema = DB::select("SELECT COLUMN_NAME, DATA_TYPE
                                      FROM INFORMATION_SCHEMA.COLUMNS
                                      WHERE TABLE_NAME = 'FIT_ExpressShipmentInfo'");
                $statuses = DB::select("SELECT DISTINCT ShipmentStatus
                                        FROM FIT_ExpressShipmentInfo
                                        WHERE IsActive = 1 AND IsDeleted = 0");
                Log::debug('Table schema and statuses', [
                    'schema' => $schema,
                    'statuses' => $statuses,
                ]);
            } catch (\Throwable $schemaError) {
                Log::error('Failed to fetch schema', [
                    'error' => method_exists($schemaError, 'getMessage') ? $schemaError->getMessage() : 'No message available',
                    'exception_class' => get_class($schemaError),
                ]);
            }
            $this->error('SCM:Integration failed: ' . (method_exists($e, 'getMessage') ? $e->getMessage() : 'Unknown error'));
            return 1;
        } finally {
            DB::disableQueryLog();
        }
    }

    private function pushXMLToSCM($booking_shipment)
    {
        try {
            $scmXmlAccessToken = $this->generateToken();
            if (!$scmXmlAccessToken['status']) {
                Log::error("Token Generation Error for shipment ID: {$booking_shipment->Id}", ['error' => $scmXmlAccessToken['data']]);
                return false;
            }

            $submission_exists = FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)->exists();
            $booking_xml = $booking_shipment->FileRespondSend;

            // Validate XML
            libxml_use_internal_errors(true);
            $doc = simplexml_load_string($booking_xml);
            if (!$doc) {
                $errors = libxml_get_errors();
                Log::error("Invalid XML format for shipment ID: {$booking_shipment->Id}", ['errors' => array_map(fn($e) => $e->message, $errors)]);
                if ($submission_exists) {
                    FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)
                        ->update([
                            'ReferenceNo' => $booking_shipment->UPSShipmentNo,
                            'FileRespondSend' => $booking_xml,
                            'FileRespondReceived' => 'XML File Not Properly created',
                            'AddChargeRespond' => 'XML Error',
                            'DocumentRespond' => 'XML Error',
                            'CreatedBy' => 'System',
                            'LastModifiedBy' => 'System',
                            'CreatedOn' => Carbon::now(),
                            'LastModifiedOn' => Carbon::now(),
                        ]);
                } else {
                    FIT_ExpressSubmissionDetail::create([
                        'Id' => Str::uuid(),
                        'ExpressShipmentInfoID' => $booking_shipment->Id,
                        'ReferenceNo' => $booking_shipment->UPSShipmentNo,
                        'FileRespondSend' => $booking_xml,
                        'FileRespondReceived' => 'XML File Not Properly created',
                        'AddChargeRespond' => 'XML Error',
                        'DocumentRespond' => 'XML Error',
                        'CreatedBy' => 'System',
                        'LastModifiedBy' => 'System',
                        'CreatedOn' => Carbon::now(),
                        'LastModifiedOn' => Carbon::now(),
                    ]);
                }
                libxml_clear_errors();
                return false;
            }
            libxml_clear_errors();

            $scm_push_url = env('SCM_BOOKING_URL');
            $curl = curl_init();
            curl_setopt_array($curl, [
                CURLOPT_URL => $scm_push_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => $booking_xml,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/xml; charset=utf-8',
                    'Authorization: Bearer ' . $scmXmlAccessToken['data'],
                    'Content-Length: ' . strlen($booking_xml),
                    'Connection: keep-alive',
                    'Accept: application/xml',
                ],
            ]);

            $response = curl_exec($curl);
            $error_msg = curl_error($curl);
            $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);

            if ($error_msg) {
                Log::error("cURL Error for shipment ID: {$booking_shipment->Id}", ['error' => $error_msg, 'http_code' => $http_code]);
                if ($submission_exists) {
                    FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)
                        ->update([
                            'ReferenceNo' => $booking_shipment->UPSShipmentNo,
                            'FileRespondSend' => $booking_xml,
                            'FileRespondReceived' => 'cURL Error: ' . $error_msg,
                            'CreatedBy' => 'System',
                            'LastModifiedBy' => 'System',
                            'CreatedOn' => Carbon::now(),
                            'LastModifiedOn' => Carbon::now(),
                        ]);
                } else {
                    FIT_ExpressSubmissionDetail::create([
                        'Id' => Str::uuid(),
                        'ExpressShipmentInfoID' => $booking_shipment->Id,
                        'ReferenceNo' => $booking_shipment->UPSShipmentNo,
                        'FileRespondSend' => $booking_xml,
                        'FileRespondReceived' => 'cURL Error: ' . $error_msg,
                        'CreatedBy' => 'System',
                        'LastModifiedBy' => 'System',
                        'CreatedOn' => Carbon::now(),
                        'LastModifiedOn' => Carbon::now(),
                    ]);
                }
                return false;
            }

            libxml_use_internal_errors(true);
            $xml = simplexml_load_string($response, null, LIBXML_NOCDATA);
            if (!$xml) {
                $errors = libxml_get_errors();
                Log::error("Invalid XML response for shipment ID: {$booking_shipment->Id}", ['errors' => array_map(fn($e) => $e->message, $errors)]);
                if ($submission_exists) {
                    FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)
                        ->update([
                            'ReferenceNo' => $booking_shipment->UPSShipmentNo,
                            'FileRespondSend' => $booking_xml,
                            'FileRespondReceived' => 'Invalid XML Response',
                            'CreatedBy' => 'System',
                            'LastModifiedBy' => 'System',
                            'CreatedOn' => Carbon::now(),
                            'LastModifiedOn' => Carbon::now(),
                        ]);
                } else {
                    FIT_ExpressSubmissionDetail::create([
                        'Id' => Str::uuid(),
                        'ExpressShipmentInfoID' => $booking_shipment->Id,
                        'ReferenceNo' => $booking_shipment->UPSShipmentNo,
                        'FileRespondSend' => $booking_xml,
                        'FileRespondReceived' => 'Invalid XML Response',
                        'CreatedBy' => 'System',
                        'LastModifiedBy' => 'System',
                        'CreatedOn' => Carbon::now(),
                        'LastModifiedOn' => Carbon::now(),
                    ]);
                }
                libxml_clear_errors();
                return false;
            }
            libxml_clear_errors();

            $json = json_encode($xml);
            $xml_array_response = json_decode($json, true);

            Log::info("SCM Response for shipment ID: {$booking_shipment->Id}", ['response' => Str::limit($json, 1000)]);

            if (count($xml_array_response) == 1 && in_array('Message', array_keys($xml_array_response))) {
                Log::warning("SCM Error for shipment ID: {$booking_shipment->Id}", ['message' => $xml_array_response['Message']]);
                if ($submission_exists) {
                    FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)
                        ->update([
                            'ReferenceNo' => $booking_shipment->UPSShipmentNo,
                            'FileRespondSend' => $booking_xml,
                            'FileRespondReceived' => $xml_array_response['Message'],
                            'CreatedBy' => 'System',
                            'LastModifiedBy' => 'System',
                            'CreatedOn' => Carbon::now(),
                            'LastModifiedOn' => Carbon::now(),
                        ]);
                } else {
                    FIT_ExpressSubmissionDetail::create([
                        'Id' => Str::uuid(),
                        'ExpressShipmentInfoID' => $booking_shipment->Id,
                        'ReferenceNo' => $booking_shipment->UPSShipmentNo,
                        'FileRespondSend' => $booking_xml,
                        'FileRespondReceived' => $xml_array_response['Message'],
                        'CreatedBy' => 'System',
                        'LastModifiedBy' => 'System',
                        'CreatedOn' => Carbon::now(),
                        'LastModifiedOn' => Carbon::now(),
                    ]);
                }
                return false;
            }

            if ($xml_array_response['Transaction']['Status'] == 'Fail') {
                $erro = [];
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
                    'Errors' => $erro,
                ];
                $error_string = json_encode($error_response['Errors']);
                Log::warning("XML Push Errors for shipment ID: {$booking_shipment->Id}", ['errors' => $error_string]);
                foreach ($erro as $item) {
                    if (strpos($item, 'already exists') !== false) {
                        $error_string = 'Successfully Pushed';
                    }
                }
                if ($submission_exists) {
                    FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)
                        ->update([
                            'ReferenceNo' => $booking_shipment->UPSShipmentNo,
                            'FileRespondSend' => $booking_xml,
                            'FileRespondReceived' => $error_string,
                            'CreatedBy' => 'System',
                            'LastModifiedBy' => 'System',
                            'CreatedOn' => Carbon::now(),
                            'LastModifiedOn' => Carbon::now(),
                        ]);
                } else {
                    FIT_ExpressSubmissionDetail::create([
                        'Id' => Str::uuid(),
                        'ExpressShipmentInfoID' => $booking_shipment->Id,
                        'ReferenceNo' => $booking_shipment->UPSShipmentNo,
                        'FileRespondSend' => $booking_xml,
                        'FileRespondReceived' => $error_string,
                        'CreatedBy' => 'System',
                        'LastModifiedBy' => 'System',
                        'CreatedOn' => Carbon::now(),
                        'LastModifiedOn' => Carbon::now(),
                    ]);
                }
                return false;
            }

            Log::notice("Shipment ID {$booking_shipment->Id} pushed successfully");
            DB::table('FIT_ExpressShipmentInfo')
                ->where('Id', $booking_shipment->Id)
                ->update([
                    'SCMBookingNO' => $xml_array_response['Transaction']['ID'],
                    'SCMBookingID' => $xml_array_response['Transaction']['TransactionId'],
                    'LastModifiedBy' => 'System',
                    'LastModifiedOn' => Carbon::now(),
                ]);

            $process_update = DB::select(
                'SET NOCOUNT ON;
                DECLARE @ShipmentInfoID AS UNIQUEIDENTIFIER,
                        @Status AS VARCHAR(30),
                        @Remark AS VARCHAR(1000)
                EXEC [dbo].[Sp_SCMBookingUpdate]
                    @ShipmentInfoID = ?,
                    @Status = @Status OUTPUT,
                    @Remark = @Remark OUTPUT
                SELECT @Status AS Status, @Remark AS Remark',
                [$booking_shipment->Id]
            )[0];

            Log::info("SCM Booking Update for shipment ID: {$booking_shipment->Id}", ['remark' => $process_update->Remark]);

            if ($process_update->Status != 'Failed') {
                $charge_results = DB::select(
                    'SET NOCOUNT ON;
                    DECLARE @ShipmentInfoID AS UNIQUEIDENTIFIER,
                            @Status AS VARCHAR(30),
                            @Remark AS VARCHAR(1000)
                    EXEC [dbo].[Sp_AddFITExpressCharges]
                        @ShipmentInfoID = ?,
                        @Status = @Status OUTPUT,
                        @Remark = @Remark OUTPUT
                    SELECT @Status AS Status, @Remark AS Remark',
                    [$booking_shipment->Id]
                )[0];

                Log::log($charge_results->Status != 'Failed' ? 'notice' : 'error', "Charges for shipment ID: {$booking_shipment->Id}", ['remark' => $charge_results->Remark]);

                $doc_results = DB::select(
                    'SET NOCOUNT ON;
                    DECLARE @ShipmentInfoID AS UNIQUEIDENTIFIER,
                            @Status AS VARCHAR(30),
                            @Remark AS VARCHAR(1000)
                    EXEC [dbo].[Sp_AddDocumentRecord]
                        @ShipmentInfoID = ?,
                        @Status = @Status OUTPUT,
                        @Remark = @Remark OUTPUT
                    SELECT @Status AS Status, @Remark AS Remark',
                    [$booking_shipment->Id]
                )[0];

                Log::log($doc_results->Status != 'Failed' ? 'notice' : 'error', "Documents for shipment ID: {$booking_shipment->Id}", ['remark' => $doc_results->Remark]);

                if ($submission_exists) {
                    FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)
                        ->update([
                            'ReferenceNo' => $booking_shipment->UPSShipmentNo,
                            'FileRespondSend' => $booking_xml,
                            'FileRespondReceived' => $xml_array_response['Transaction']['Status'],
                            'AddChargeRespond' => $charge_results->Remark,
                            'DocumentRespond' => $doc_results->Remark,
                            'CreatedBy' => 'System',
                            'LastModifiedBy' => 'System',
                            'CreatedOn' => Carbon::now(),
                            'LastModifiedOn' => Carbon::now(),
                        ]);
                } else {
                    FIT_ExpressSubmissionDetail::create([
                        'Id' => Str::uuid(),
                        'ExpressShipmentInfoID' => $booking_shipment->Id,
                        'ReferenceNo' => $booking_shipment->UPSShipmentNo,
                        'FileRespondSend' => $booking_xml,
                        'FileRespondReceived' => $xml_array_response['Transaction']['Status'],
                        'AddChargeRespond' => $charge_results->Remark,
                        'DocumentRespond' => $doc_results->Remark,
                        'CreatedBy' => 'System',
                        'LastModifiedBy' => 'System',
                        'CreatedOn' => Carbon::now(),
                        'LastModifiedOn' => Carbon::now(),
                    ]);
                }
            }
            return true;
        } catch (\Throwable $e) {
            Log::error("Error processing shipment ID: {$booking_shipment->Id}", [
                'error' => method_exists($e, 'getMessage') ? $e->getMessage() : 'No message available',
                'exception_class' => get_class($e),
                'trace' => $e->getTraceAsString(),
            ]);
            return false;
        }
    }

    private function generateToken(int $retries = 3): array
    {
        $scm_url = env('SCM_TOKEN_URL');
        $username = env('SCM_USERNAME');
        $password = env('SCM_PASSWORD');

        $attempt = 0;
        while ($attempt < $retries) {
            try {
                $curl = curl_init();
                curl_setopt_array($curl, [
                    CURLOPT_URL => $scm_url,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 30,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS => http_build_query([
                        'grant_type' => 'password',
                        'username' => $username,
                        'password' => $password,
                    ]),
                    CURLOPT_HTTPHEADER => [
                        'Content-Type: application/x-www-form-urlencoded',
                    ],
                ]);

                $response = curl_exec($curl);
                $error_msg = curl_error($curl);
                $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
                curl_close($curl);

                if ($error_msg) {
                    Log::error("cURL error generating token (Attempt " . ($attempt + 1) . ")", [
                        'error' => $error_msg,
                        'http_code' => $http_code,
                    ]);
                    $attempt++;
                    sleep(1);
                    continue;
                }

                $data = json_decode($response, true);
                if (isset($data['access_token'])) {
                    Log::debug("Token generated successfully (Attempt " . ($attempt + 1) . ")");
                    return ['status' => true, 'data' => $data['access_token']];
                }

                Log::error("Token generation failed: Invalid response (Attempt " . ($attempt + 1) . ")", [
                    'response' => Str::limit($response, 1000),
                    'http_code' => $http_code,
                ]);
                $attempt++;
                sleep(1);
            } catch (\Throwable $e) {
                Log::error("Exception generating token (Attempt " . ($attempt + 1) . ")", [
                    'error' => method_exists($e, 'getMessage') ? $e->getMessage() : 'No message available',
                    'exception_class' => get_class($e),
                    'trace' => $e->getTraceAsString(),
                ]);
                $attempt++;
                sleep(1);
            }
        }

        Log::error("Failed to generate token after $retries attempts");
        return ['status' => false, 'data' => 'Failed to generate token after ' . $retries . ' attempts'];
    }
}
