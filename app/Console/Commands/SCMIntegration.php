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
        // Add a 41-minute delay (2460 seconds)
        Log::info("SCM: Delaying execution for 41 minutes");
        $this->info("Delaying execution for 41 minutes...");
        sleep(2460); // 41 minutes * 60 seconds = 2460 seconds
        Log::info("SCM: Delay completed, proceeding with command execution");

        $startTime = microtime(true);
        Log::info('SCM:Integration started123', ['timestamp' => now()->toDateTimeString()]);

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

            // New query without the date filter and with additional fields
            $pending_booking_shipments = DB::select("
            SELECT Top 10 FI.Id, FI.UPSShipmentNo, SD.FileRespondSend, SD.SubmissionStatus
            FROM FIT_ExpressShipmentInfo FI WITH (NOLOCK)
            INNER JOIN FIT_ExpressSubmissionDetails SD WITH (NOLOCK)
                ON SD.ExpressShipmentInfoID = FI.Id
            WHERE FI.IsActive = 1
            AND FI.IsDeleted = 0
            AND FI.ShipmentStatus IN ('Delivered', 'Submitted')
            AND FI.ProcessingStatus = 'Processed'
            AND FI.SCMBookingID IS NULL
            AND SD.FileRespondSend IS NOT NULL
            AND SD.FileRespondReceived IS NULL
        ");

            Log::info('Fetched pending shipments', [
                'count' => count($pending_booking_shipments),
                'shipment_ids' => array_column($pending_booking_shipments, 'Id'),
                'queries' => DB::getQueryLog(),
            ]);

            $this->info('Processing ' . count($pending_booking_shipments) . ' pending shipments...');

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

            try {
                $schema = DB::select("SELECT COLUMN_NAME, DATA_TYPE
                                  FROM INFORMATION_SCHEMA.COLUMNS
                                  WHERE TABLE_NAME = 'FIT_ExpressShipmentInfo'");
                $statuses = DB::select("SELECT DISTINCT ShipmentStatus
                                    FROM FIT_ExpressShipmentInfo
                                    WHERE IsActive = 1 AND IsDeleted = 0");
                Log::info('Table schema and statuses', [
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

    // public function handle()
    // {
    //     $startTime = microtime(true);
    //     Log::info('SCM:Integration started123', ['timestamp' => now()->toDateTimeString()]);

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

    //         // Enable query logging
    //         DB::enableQueryLog();

    //         // New query without the date filter and with additional fields
    //         $pending_booking_shipments = DB::select("
    //             SELECT Top 10 FI.Id, FI.UPSShipmentNo, SD.FileRespondSend, SD.SubmissionStatus
    //             FROM FIT_ExpressShipmentInfo FI WITH (NOLOCK)
    //             INNER JOIN FIT_ExpressSubmissionDetails SD WITH (NOLOCK)
    //                 ON SD.ExpressShipmentInfoID = FI.Id
    //             WHERE FI.IsActive = 1
    //             AND FI.IsDeleted = 0
    //             AND FI.ShipmentStatus IN ('Delivered', 'Submitted')
    //             AND FI.ProcessingStatus = 'Processed'
    //             AND FI.SCMBookingID IS NULL
    //             AND SD.FileRespondSend IS NOT NULL
    //             AND SD.FileRespondReceived IS NULL
    //         ");

    //         Log::info('Fetched pending shipments', [
    //             'count' => count($pending_booking_shipments),
    //             'shipment_ids' => array_column($pending_booking_shipments, 'Id'),
    //             'queries' => DB::getQueryLog(),
    //         ]);

    //         $this->info('Processing ' . count($pending_booking_shipments) . ' pending shipments...');

    //         foreach ($pending_booking_shipments as $booking_shipment) {
    //             $this->info('Processing shipment ID: ' . $booking_shipment->Id);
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
    //             'error' => method_exists($e, 'getMessage') ? $e->getMessage() : 'No message available',
    //             'exception_class' => get_class($e),
    //             'trace' => $e->getTraceAsString(),
    //             'queries' => DB::getQueryLog(),
    //         ]);

    //         try {
    //             $schema = DB::select("SELECT COLUMN_NAME, DATA_TYPE
    //                                   FROM INFORMATION_SCHEMA.COLUMNS
    //                                   WHERE TABLE_NAME = 'FIT_ExpressShipmentInfo'");
    //             $statuses = DB::select("SELECT DISTINCT ShipmentStatus
    //                                     FROM FIT_ExpressShipmentInfo
    //                                     WHERE IsActive = 1 AND IsDeleted = 0");
    //             Log::info('Table schema and statuses', [
    //                 'schema' => $schema,
    //                 'statuses' => $statuses,
    //             ]);
    //         } catch (\Throwable $schemaError) {
    //             Log::error('Failed to fetch schema', [
    //                 'error' => method_exists($schemaError, 'getMessage') ? $schemaError->getMessage() : 'No message available',
    //                 'exception_class' => get_class($schemaError),
    //             ]);
    //         }

    //         $this->error('SCM:Integration failed: ' . (method_exists($e, 'getMessage') ? $e->getMessage() : 'Unknown error'));
    //         return 1;
    //     } finally {
    //         DB::disableQueryLog();
    //     }
    // }


    private function pushXMLToSCM($booking_shipment)
    {
        try {
            $scmXmlAccessToken = $this->generateToken();
            if (!$scmXmlAccessToken['status']) {
                Log::error("Token Generation Error for shipment ID: {$booking_shipment->Id}", [
                    'error' => $scmXmlAccessToken['data'],
                    'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
                ]);
                $this->updateSubmissionDetail($booking_shipment, 'Token Generation Error: ' . $scmXmlAccessToken['data']);
                return false;
            }

            $submission_exists = FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)->exists();
            $booking_xml = $booking_shipment->FileRespondSend;

            // Validate XML
            libxml_use_internal_errors(true);
            $doc = simplexml_load_string($booking_xml);
            if (!$doc) {
                $errors = libxml_get_errors();
                Log::error("Invalid XML format for shipment ID: {$booking_shipment->Id}", [
                    'errors' => array_map(fn($e) => $e->message, $errors),
                    'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
                ]);
                $this->updateSubmissionDetail($booking_shipment, 'XML File Not Properly Created', $submission_exists);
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
                Log::error("cURL Error for shipment ID: {$booking_shipment->Id}", [
                    'error' => $error_msg,
                    'http_code' => $http_code,
                    'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
                ]);
                $this->updateSubmissionDetail($booking_shipment, 'cURL Error: ' . $error_msg, $submission_exists);
                return false;
            }

            libxml_use_internal_errors(true);
            $xml = simplexml_load_string($response, null, LIBXML_NOCDATA);
            if (!$xml) {
                $errors = libxml_get_errors();
                Log::error("Invalid XML response for shipment ID: {$booking_shipment->Id}", [
                    'errors' => array_map(fn($e) => $e->message, $errors),
                    'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
                ]);
                $this->updateSubmissionDetail($booking_shipment, 'Invalid XML Response', $submission_exists);
                libxml_clear_errors();
                return false;
            }
            libxml_clear_errors();

            $json = json_encode($xml);
            $xml_array_response = json_decode($json, true);

            Log::info("SCM Response for shipment ID: {$booking_shipment->Id}", [
                'response' => Str::limit($json, 1000),
                'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
            ]);

            // Handle SCM error message
            if (count($xml_array_response) == 1 && in_array('Message', array_keys($xml_array_response))) {
                Log::warning("SCM Error for shipment ID: {$booking_shipment->Id}", [
                    'message' => $xml_array_response['Message'],
                    'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
                ]);
                $this->updateSubmissionDetail($booking_shipment, $xml_array_response['Message'], $submission_exists);
                return false;
            }

            // Validate SCM response
            if (!isset($xml_array_response['Transaction']['ID']) || !isset($xml_array_response['Transaction']['TransactionId'])) {
                Log::error("Incomplete SCM response for shipment ID: {$booking_shipment->Id}", [
                    'response' => $xml_array_response,
                    'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
                ]);
                $this->updateSubmissionDetail($booking_shipment, 'Incomplete SCM Response', $submission_exists);
                return false;
            }

            // Handle transaction failure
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
                    'TransactionID' => ($xml_array_response['Transaction']['ID'] ?? $xml_array_response['Transaction']['TransactionId'] ?? null),
                    'Errors' => $erro,
                ];
                $error_string = json_encode($error_response['Errors']);
                $already_exists = false;

                // Check if error indicates shipment already exists
                foreach ($erro as $item) {
                    if (strpos(strtolower($item), 'already exists') !== false) {
                        $already_exists = true;
                        break;
                    }
                }

                if ($already_exists && isset($error_response['TransactionID'])) {
                    DB::beginTransaction();
                    try {
                        DB::table('FIT_ExpressShipmentInfo')
                            ->where('Id', $booking_shipment->Id)
                            ->update([
                                'SCMBookingNO' => $xml_array_response['Transaction']['ID'],
                                'SCMBookingID' => $xml_array_response['Transaction']['TransactionId'],
                                'LastModifiedBy' => 'System',
                                'LastModifiedOn' => Carbon::now(),
                            ]);
                        $this->updateSubmissionDetail($booking_shipment, 'Successfully Pushed (Already Exists)', $submission_exists);
                        DB::commit();
                        Log::notice("Shipment ID {$booking_shipment->Id} already exists in SCM, marked as processed", [
                            'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
                            'SCMBookingID' => $xml_array_response['Transaction']['TransactionId'],
                        ]);
                        // Verify update
                        $shipment = DB::table('FIT_ExpressShipmentInfo')->where('Id', $booking_shipment->Id)->first();
                        $submission = FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)->first();
                        if (!$shipment || !$submission || $submission->FileRespondReceived !== 'Successfully Pushed (Already Exists)') {
                            Log::error("Verification failed for shipment ID: {$booking_shipment->Id}", [
                                'SCMBookingID' => $shipment ? $shipment->SCMBookingID : null,
                                'FileRespondReceived' => $submission ? $submission->FileRespondReceived : null,
                                'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
                            ]);
                        }
                    } catch (\Throwable $e) {
                        DB::rollBack();
                        Log::error("Failed to update database for already existing shipment ID: {$booking_shipment->Id}", [
                            'error' => $e->getMessage(),
                            'trace' => $e->getTraceAsString(),
                            'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
                        ]);
                        $this->updateSubmissionDetail($booking_shipment, 'Database Update Error: ' . $e->getMessage(), $submission_exists);
                        return false;
                    }
                } else {
                    Log::warning("XML Push Errors for shipment ID: {$booking_shipment->Id}", [
                        'errors' => $error_string,
                        'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
                    ]);
                    $this->updateSubmissionDetail($booking_shipment, $error_string, $submission_exists);
                }
                return false;
            }

            // Successful SCM push
            Log::notice("Shipment ID {$booking_shipment->Id} pushed successfully", [
                'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
                'SCMBookingID' => $xml_array_response['Transaction']['TransactionId'],
            ]);
            DB::beginTransaction();
            try {
                DB::table('FIT_ExpressShipmentInfo')
                    ->where('Id', $booking_shipment->Id)
                    ->update([
                        'SCMBookingNO' => $xml_array_response['Transaction']['ID'],
                        'SCMBookingID' => $xml_array_response['Transaction']['TransactionId'],
                        'LastModifiedBy' => 'System',
                        'LastModifiedOn' => Carbon::now(),
                    ]);

                // Update FileRespondReceived immediately after successful SCM push
                $this->updateSubmissionDetail($booking_shipment, $xml_array_response['Transaction']['Status'], $submission_exists);

                // Verify update
                $shipment = DB::table('FIT_ExpressShipmentInfo')->where('Id', $booking_shipment->Id)->first();
                $submission = FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)->first();
                if (!$shipment || !$submission || $submission->FileRespondReceived !== $xml_array_response['Transaction']['Status']) {
                    throw new \Exception("Failed to verify database updates for shipment ID: {$booking_shipment->Id}, SCMBookingID: " . ($shipment ? $shipment->SCMBookingID : 'null') . ", FileRespondReceived: " . ($submission ? $submission->FileRespondReceived : 'null'));
                }

                DB::commit();
            } catch (\Throwable $e) {
                DB::rollBack();
                Log::error("Failed to update database for shipment ID: {$booking_shipment->Id}", [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                    'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
                ]);
                $this->updateSubmissionDetail($booking_shipment, 'Database Update Error: ' . $e->getMessage(), $submission_exists);
                return false;
            }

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

            Log::info("SCM Booking Update for shipment ID: {$booking_shipment->Id}", [
                'remark' => $process_update->Remark,
                'status' => $process_update->Status,
                'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
                'SCMBookingNO' => $xml_array_response['Transaction']['ID'],
            ]);

            // Process charges and documents only if booking update succeeds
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

                Log::log($charge_results->Status != 'Failed' ? 'notice' : 'error', "Charges for shipment ID: {$booking_shipment->Id}", [
                    'remark' => $charge_results->Remark,
                    'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
                ]);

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

                Log::log($doc_results->Status != 'Failed' ? 'notice' : 'error', "Documents for shipment ID: {$booking_shipment->Id}", [
                    'remark' => $doc_results->Remark,
                    'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
                ]);

                DB::beginTransaction();
                try {
                    $this->updateSubmissionDetail(
                        $booking_shipment,
                        $xml_array_response['Transaction']['Status'],
                        $submission_exists,
                        $charge_results->Remark,
                        $doc_results->Remark
                    );
                    DB::commit();
                } catch (\Throwable $e) {
                    DB::rollBack();
                    Log::error("Failed to update submission details for shipment ID: {$booking_shipment->Id}", [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString(),
                        'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
                    ]);
                    return false;
                }
            } else {
                Log::error("SCM Booking Update failed for shipment ID: {$booking_shipment->Id}", [
                    'remark' => $process_update->Remark,
                    'status' => $process_update->Status,
                    'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
                    'SCMBookingNO' => $xml_array_response['Transaction']['ID'],
                ]);
                $this->updateSubmissionDetail($booking_shipment, $xml_array_response['Transaction']['Status'] . ' (Booking Update Failed: ' . $process_update->Remark . ')', $submission_exists);
                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::error("Error processing shipment ID: {$booking_shipment->Id}", [
                'error' => method_exists($e, 'getMessage') ? $e->getMessage() : 'No message available',
                'exception_class' => get_class($e),
                'trace' => $e->getTraceAsString(),
                'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
            ]);
            $this->updateSubmissionDetail($booking_shipment, 'Processing Error: ' . (method_exists($e, 'getMessage') ? $e->getMessage() : 'Unknown error'), $submission_exists);
            return false;
        }
    }

    private function updateSubmissionDetail($booking_shipment, $fileRespondReceived, $submission_exists = false, $addChargeRespond = null, $documentRespond = null)
    {
        $data = [
            'ReferenceNo' => $booking_shipment->UPSShipmentNo,
            'FileRespondSend' => $booking_shipment->FileRespondSend,
            'FileRespondReceived' => $fileRespondReceived,
            'CreatedBy' => 'System',
            'LastModifiedBy' => 'System',
            'CreatedOn' => Carbon::now(),
            'LastModifiedOn' => Carbon::now(),
        ];

        if ($addChargeRespond !== null) {
            $data['AddChargeRespond'] = $addChargeRespond;
        }
        if ($documentRespond !== null) {
            $data['DocumentRespond'] = $documentRespond;
        }

        DB::beginTransaction();
        try {
            if ($submission_exists) {
                $affected = FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)
                    ->update($data);
                Log::info("Submission detail update attempted for shipment ID: {$booking_shipment->Id}", [
                    'affected_rows' => $affected,
                    'FileRespondReceived' => $fileRespondReceived,
                    'submission_exists' => $submission_exists,
                    'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
                ]);
            } else {
                $data['Id'] = Str::uuid();
                $data['ExpressShipmentInfoID'] = $booking_shipment->Id;
                FIT_ExpressSubmissionDetail::create($data);
                Log::info("Submission detail created for shipment ID: {$booking_shipment->Id}", [
                    'FileRespondReceived' => $fileRespondReceived,
                    'submission_exists' => $submission_exists,
                    'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
                ]);
            }

            // Verify the update
            $submission = FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $booking_shipment->Id)->first();
            if (!$submission || $submission->FileRespondReceived !== $fileRespondReceived) {
                throw new \Exception("Failed to verify FileRespondReceived update for shipment ID: {$booking_shipment->Id}, expected: {$fileRespondReceived}, found: " . ($submission ? $submission->FileRespondReceived : 'null'));
            }

            DB::commit();
            Log::info("Submission detail updated successfully for shipment ID: {$booking_shipment->Id}", [
                'FileRespondReceived' => $fileRespondReceived,
                'submission_exists' => $submission_exists,
                'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("Failed to update submission detail for shipment ID: {$booking_shipment->Id}", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'UPSShipmentNo' => $booking_shipment->UPSShipmentNo,
            ]);
            throw $e; // Re-throw to ensure the error is caught in the calling method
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
                    CURLOPT_TIMEOUT => 90,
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
