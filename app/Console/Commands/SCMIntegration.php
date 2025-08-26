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
    //     $this->info('SCM Push XML Started 123');

    //     $shipmentId = $this->argument('shipment_id');

    //     if ($shipmentId) {
    //         // Fetch specific shipment
    //         $pending_booking_shipments = DB::select('
    //             SELECT FI.Id, FI.UPSShipmentNo, SD.FileRespondSend
    //             FROM FIT_ExpressShipmentInfo FI WITH (NOLOCK)
    //             INNER JOIN FIT_ExpressSubmissionDetails SD WITH (NOLOCK) ON SD.ExpressShipmentInfoID = FI.Id
    //             WHERE FI.IsActive = 1
    //             AND FI.IsDeleted = 0
    //             AND FI.ShipmentStatus IN (\'Delivered\', \'Submitted\')
    //             AND FI.ProcessingStatus = \'Processed\'
    //             AND FI.SCMBookingID IS NULL
    //             AND FI.Id = ?
    //         ', [$shipmentId]);
    //     } else {
    //         // Fetch pending shipments with CreatedOn after 10 July 2024
    //         $comparisonDate = '2024-08-10';
    //         $pending_booking_shipments = DB::select('
    //             SELECT FI.Id, FI.UPSShipmentNo, SD.FileRespondSend
    //             FROM FIT_ExpressShipmentInfo FI WITH (NOLOCK)
    //             INNER JOIN FIT_ExpressSubmissionDetails SD WITH (NOLOCK) ON SD.ExpressShipmentInfoID = FI.Id
    //             WHERE FI.IsActive = 1
    //             AND FI.IsDeleted = 0
    //             AND FI.ShipmentStatus IN (\'Delivered\', \'Submitted\')
    //             AND FI.ProcessingStatus = \'Processed\'
    //             AND FI.SCMBookingID IS NULL
    //             AND CAST(FI.CreatedOn AS DATE) > ?
    //         ', [$comparisonDate]);
    //     }

    //     $this->info(count($pending_booking_shipments) . ' pending shipment(s) found.');
    //     if (count($pending_booking_shipments) > 0) {
    //         foreach ($pending_booking_shipments as $booking_shipment) {
    //             $this->info($booking_shipment->Id);
    //             $this->pushXMLToSCM($booking_shipment);
    //         }
    //     } else {
    //         $this->error('No Data for pushing to SCM');
    //         return 1; // Return non-zero to indicate failure
    //     }
    //     Log::info('SCM Push XML Ended345.');
    //     return 0; // Return zero to indicate success
    // }

    public function handle()
    {
        $this->info('⚡ Command started');
        Log::info('⚡ Command started');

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
            $this->error('Invalid XML: ' . implode(', ', $errorMessages)); // 👈 This line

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
                $this->error("cURL error: " . $error_msg); // 👈 Add this line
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
                Log::notice('Shipment batch123 ' . date('Y-m-d H:i:s') . ' pushed Successfully');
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
                        Exec [dbo].[Sp_AddFITExpressCharges]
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
        // $scm_url = (App::environment() == 'PRODUCTION') ? 'http://fit.hht.freightintime.com/token' :  'http://fitnewuat.hht.freightintime.com/token';
        $scm_url = (App::environment() == 'PRODUCTION') ? 'https://hhtapi.freightintime.com/token' : 'https://hhtuat.freightintime.com/token';

        $curl = curl_init();
        // FIXME : move username and password to env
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

        curl_close($curl);

        if (isset($error_msg)) {
            return ['status' => false, 'data' => $error_msg];
        }

        $responseObj = json_decode($response);

        // Log the raw response if needed
        if (!isset($responseObj->access_token)) {
            Log::error('SCM token response missing access_token', ['response' => $response]);
            return ['status' => false, 'data' => 'Missing access_token in response'];
        }

        return ['status' => true, 'data' => $responseObj->access_token];
    }
}
