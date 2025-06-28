<?php

namespace App\Http\Controllers;

use App\Models\FIT_ExpressChargeSheet;
use App\Models\FIT_ExpressPartyDetail;
use App\Models\FIT_ExpressShipmentInfo;
use App\Models\FIT_ExpressSubmissionDetail;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class SCMController extends Controller
{
    function __construct()
    {
        // $this->middleware(['auth']);

    }

    // public function index()
    // {
    //     if (!\request()->hasValidSignature()) {
    //         abort(401);
    //     }

    //     $subDetails = FIT_ExpressSubmissionDetail::whereBetween('FIT_ExpressSubmissionDetails.CreatedOn', [now()->subMonths(3), now()])
    //         ->join('FIT_ExpressShipmentInfo', 'FIT_ExpressShipmentInfo.Id', '=', 'FIT_ExpressSubmissionDetails.ExpressShipmentInfoID')
    //         ->select([
    //             "FIT_ExpressSubmissionDetails.Id AS Id",
    //             "ReferenceNo",
    //             "ExpressShipmentInfoID",
    //             "FIT_ExpressShipmentInfo.ServiceType AS ServiceType",
    //             // DB::raw('COALESCE(FIT_ExpressSubmissionDetails.ServiceType, FIT_ExpressShipmentInfo.ServiceType) AS ServiceType'), // Fallback for ServiceType
    //             "Shipper",
    //             "Consignee",
    //             "Origin",
    //             "Destination",
    //             "Revenue",
    //             "Cost",
    //             "FileRespondSend",
    //             "FileRespondReceived",
    //             "AddChargeRespond",
    //             "DocumentRespond",
    //             "SubmissionStatus",
    //             "FIT_ExpressSubmissionDetails.CreatedBy as CreatedBy",
    //             "FIT_ExpressSubmissionDetails.LastModifiedBy as LastModifiedBy",
    //             "FIT_ExpressSubmissionDetails.CreatedOn as CreatedOn",
    //             "FIT_ExpressSubmissionDetails.LastModifiedOn as LastModifiedOn",
    //         ])
    //         ->whereNull('FIT_ExpressSubmissionDetails.DeletedOn')
    //         ->orderBy('FIT_ExpressSubmissionDetails.LastModifiedOn', 'desc')
    //         ->get();


    //     // dd($subDetails);


    //     $stats = FIT_ExpressSubmissionDetail::select(DB::raw('Count(*) as StatusCount, SubmissionStatus'))
    //         ->whereNotNull('SubmissionStatus')
    //         ->groupBy('SubmissionStatus')
    //         ->get()->toArray();

    //     $StatusCounts = array_map(function ($stat) {
    //         return number_format($stat['StatusCount'], 2);
    //     }, $stats);

    //     $stats_total = array_sum($StatusCounts);

    //     $final_stats = $this->stats();
    //     foreach ($stats as $key => $stat) {
    //         $percentage = number_format(($stat['StatusCount'] / $stats_total) * 100, 2);
    //         $final_stats[$stat['SubmissionStatus']]['StatusCount'] = $stat['StatusCount'];
    //         $final_stats[$stat['SubmissionStatus']]['Percentage'] = $percentage;
    //     }
    //     // dd($final_stats);

    //     return view('scm.dashboard', compact('subDetails', 'final_stats'));
    // }

    // public function stats()
    // {
    //     return [
    //         "Pending_Billing" => [
    //             "StatusCount" => 0,
    //             "Percentage" => 0,
    //             "Color" => "warning",
    //         ],
    //         "Ready_For_Billing" => [
    //             "StatusCount" => 0,
    //             "Percentage" => 0,
    //             "Color" => "primary",
    //         ],
    //         "Invoiced" => [
    //             "StatusCount" => 0,
    //             "Percentage" => 0,
    //             "Color" => "success",
    //         ],

    //     ];
    // }
    // public function index()
    // {
    //     // Validate the request signature
    //     if (!request()->hasValidSignature()) {
    //         abort(401, 'Invalid or expired signature.');
    //     }

    //     // Fetch submission details for the last 3 months
    //     $subDetails = FIT_ExpressSubmissionDetail::whereBetween('FIT_ExpressSubmissionDetails.CreatedOn', [now()->subMonths(3), now()])
    //         ->join('FIT_ExpressShipmentInfo', 'FIT_ExpressShipmentInfo.Id', '=', 'FIT_ExpressSubmissionDetails.ExpressShipmentInfoID')
    //         ->select([
    //             "FIT_ExpressSubmissionDetails.Id AS Id",
    //             "ReferenceNo",
    //             "ExpressShipmentInfoID",
    //             "FIT_ExpressShipmentInfo.ServiceType AS ServiceType",
    //             "Shipper",
    //             "Consignee",
    //             "Origin",
    //             "Destination",
    //             "Revenue",
    //             "Cost",
    //             "FileRespondSend",
    //             "FileRespondReceived",
    //             "AddChargeRespond",
    //             "DocumentRespond",
    //             "SubmissionStatus",
    //             "FIT_ExpressSubmissionDetails.CreatedBy as CreatedBy",
    //             "FIT_ExpressSubmissionDetails.LastModifiedBy as LastModifiedBy",
    //             "FIT_ExpressSubmissionDetails.CreatedOn as CreatedOn",
    //             "FIT_ExpressSubmissionDetails.LastModifiedOn as LastModifiedOn",
    //         ])
    //         ->whereNull('FIT_ExpressSubmissionDetails.DeletedOn')
    //         ->orderBy('FIT_ExpressSubmissionDetails.LastModifiedOn', 'desc')
    //         ->get();

    //     // Fetch statistics for submission statuses
    //     $stats = FIT_ExpressSubmissionDetail::select(DB::raw('COUNT(*) as StatusCount, SubmissionStatus'))
    //         ->whereNotNull('SubmissionStatus')
    //         ->groupBy('SubmissionStatus')
    //         ->get()
    //         ->keyBy('SubmissionStatus') // Key the results by SubmissionStatus for easier access
    //         ->toArray();

    //     // Initialize final stats with default values
    //     $final_stats = $this->stats();

    //     // Calculate total count of submissions
    //     $stats_total = array_sum(array_column($stats, 'StatusCount'));

    //     // Update final stats with counts and percentages
    //     foreach ($stats as $status => $stat) {
    //         if (isset($final_stats[$status])) {
    //             $final_stats[$status]['StatusCount'] = $stat['StatusCount'];
    //             $final_stats[$status]['Percentage'] = number_format(($stat['StatusCount'] / $stats_total) * 100, 2);
    //         }
    //     }

    //     // Return the view with data
    //     return view('scm.dashboard', compact('subDetails', 'final_stats'));
    // }

    public function index()
    {
        // Validate the request signature
        if (!request()->hasValidSignature()) {
            abort(401, 'Invalid or expired signature.');
        }

        // Define the date range for the last 3 months
        $startDate = now()->subMonths(3);
        $endDate = now();

        // Fetch submission details for the last 3 months
        $subDetails = FIT_ExpressSubmissionDetail::whereBetween('FIT_ExpressSubmissionDetails.CreatedOn', [$startDate, $endDate])
            ->join('FIT_ExpressShipmentInfo', 'FIT_ExpressShipmentInfo.Id', '=', 'FIT_ExpressSubmissionDetails.ExpressShipmentInfoID')
            ->select([
                "FIT_ExpressSubmissionDetails.Id AS Id",
                "ReferenceNo",
                "ExpressShipmentInfoID",
                "FIT_ExpressShipmentInfo.ServiceType AS ServiceType",
                "Shipper",
                "Consignee",
                "Origin",
                "Destination",
                "Revenue",
                "Cost",
                "FileRespondSend",
                "FileRespondReceived",
                "AddChargeRespond",
                "DocumentRespond",
                "SubmissionStatus",
                "FIT_ExpressSubmissionDetails.CreatedBy as CreatedBy",
                "FIT_ExpressSubmissionDetails.LastModifiedBy as LastModifiedBy",
                "FIT_ExpressSubmissionDetails.CreatedOn as CreatedOn",
                "FIT_ExpressSubmissionDetails.LastModifiedOn as LastModifiedOn",
            ])
            ->whereNull('FIT_ExpressSubmissionDetails.DeletedOn')
            ->orderBy('FIT_ExpressSubmissionDetails.LastModifiedOn', 'desc')
            ->get();


        // Fetch statistics for submission statuses (last 3 months)
        $stats = FIT_ExpressSubmissionDetail::select(DB::raw('COUNT(*) as StatusCount, SubmissionStatus'))
            ->whereBetween('CreatedOn', [$startDate, $endDate]) // Filter for last 3 months
            ->whereNotNull('SubmissionStatus')
            ->whereNull('DeletedOn')
            ->groupBy('SubmissionStatus')
            ->get()
            ->keyBy('SubmissionStatus') // Key the results by SubmissionStatus for easier access
            ->toArray();

        // Calculate the total count of all shipments for the last 3 months
        $totalShipmentsLast3Months = FIT_ExpressSubmissionDetail::whereBetween('CreatedOn', [$startDate, $endDate])
            ->whereNull('DeletedOn')
            ->count();

        // Initialize final stats with default values
        $final_stats = $this->stats();

        // Calculate total count of submissions for the last 3 months
        $stats_total = array_sum(array_column($stats, 'StatusCount'));

        // Update final stats with counts and percentages
        foreach ($stats as $status => $stat) {
            if (isset($final_stats[$status])) {
                $final_stats[$status]['StatusCount'] = $stat['StatusCount'];
                $final_stats[$status]['Percentage'] = number_format(($stat['StatusCount'] / $stats_total) * 100, 2);
            }
        }

        // Return the view with data
        return view('scm.dashboard', compact('subDetails', 'final_stats', 'totalShipmentsLast3Months'));
    }
    public function stats()
    {
        return [
            "Pending_Billing" => [
                "StatusCount" => 0,
                "Percentage" => 0,
                "Color" => "warning",
            ],
            "Ready_For_Billing" => [
                "StatusCount" => 0,
                "Percentage" => 0,
                "Color" => "primary",
            ],
            "Invoiced" => [
                "StatusCount" => 0,
                "Percentage" => 0,
                "Color" => "success",
            ],
        ];
    }
    public function generateToken(): array
    {
        // dd(config('scm.token_url'), config('scm.auth_string'));

        $curl = curl_init();


        curl_setopt_array(
            $curl,
            array(
                CURLOPT_URL => config('scm.token_url'),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => config('scm.auth_string'),
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json'
                ),
            )
        );


        $response = curl_exec($curl);

        // dd($response);

        if ($response === false) {
            $error = curl_error($curl);
            $errorCode = curl_errno($curl);
            // dd($error, $errorCode);
            // Handle the cURL error
            return ['status' => false, 'data' => ['actual' => $error, 'custom' => 'SCM Access Token Error.']];
        } else {
            // Process the response
            curl_close($curl);
            Log::warning($response);
            $token = json_decode($response)->access_token;

            return ['status' => true, 'data' => ['actual' => $token, 'custom' => 'Token Generated Successfully.']];
        }
    }

    // public function getMilestone($shipmentNo)
    // {
    //     // Generate the token first
    //     $tokenResponse = $this->generateToken();

    //     if (!$tokenResponse['status']) {
    //         return response()->json($tokenResponse['data'], 500);
    //     }

    //     // If token generation is successful, proceed to execute the stored procedure
    //     try {
    //         // Execute the stored procedure and retrieve the output parameters
    //         $output = DB::select('
    //         DECLARE @Status VARCHAR(10),
    //                 @Remark VARCHAR(100),
    //                 @JsonQuery NVARCHAR(MAX);

    //         EXEC [FITSCMUAT].dbo.sp_Milestone :shipmentNo, @Status = @Status OUTPUT, @Remark = @Remark OUTPUT, @JsonQuery = @JsonQuery OUTPUT;

    //         SELECT @Status AS Status, @Remark AS Remark, @JsonQuery AS JsonQuery;
    //     ', [
    //             'shipmentNo' => $shipmentNo
    //         ]);

    //         // Extract the JsonQuery value from the output
    //         $milestoneDetails = $output[0]->JsonQuery;

    //         // Validate the JSON format
    //         $decodedJson = json_decode($milestoneDetails, true);
    //         if (json_last_error() !== JSON_ERROR_NONE) {
    //             // JSON is invalid, return an error response
    //             return response()->json(['status' => 'Failed', 'remark' => 'Invalid JSON format'], 500);
    //         }

    //         // Return the milestoneDetails as JSON directly
    //         return response()->json(json_decode($milestoneDetails));
    //     } catch (\Exception $e) {
    //         return response()->json(['status' => 'Failed', 'remark' => $e->getMessage()], 500);
    //     }
    // }

    public function getMilestone($shipmentNo)
    {
        // Validate the shipment number
        if (empty($shipmentNo)) {
            return response()->json(['status' => 'Failed', 'remark' => 'Shipment number is required'], 400);
        }

        // Generate the token
        $tokenResponse = $this->generateToken();

        if (!$tokenResponse['status']) {
            Log::error('Token generation failed', ['response' => $tokenResponse]);
            return response()->json($tokenResponse['data'], 500);
        }

        try {
            // Execute the stored procedure
            $output = DB::select('
            DECLARE @Status VARCHAR(10),
                    @Remark VARCHAR(100),
                    @JsonQuery NVARCHAR(MAX);

            EXEC [FITSCM].dbo.sp_Milestone :shipmentNo, @Status = @Status OUTPUT, @Remark = @Remark OUTPUT, @JsonQuery = @JsonQuery OUTPUT;

            SELECT @Status AS Status, @Remark AS Remark, @JsonQuery AS JsonQuery;
        ', [
                'shipmentNo' => $shipmentNo
            ]);

            // Check if output is empty or invalid
            if (empty($output)) {
                Log::error('Stored procedure returned no output', ['shipmentNo' => $shipmentNo]);
                return response()->json(['status' => 'Failed', 'remark' => 'No data returned from the stored procedure'], 500);
            }

            // Extract the JsonQuery value from the output
            $milestoneDetails = $output[0]->JsonQuery;

            // Handle null or empty JsonQuery
            if (is_null($milestoneDetails) || empty($milestoneDetails)) {
                Log::warning('Milestone details are null or empty', ['shipmentNo' => $shipmentNo]);
                return response()->json(['status' => 'Failed', 'remark' => 'No milestone details found for the given shipment number'], 404);
            }

            // Validate the JSON format
            $decodedJson = json_decode($milestoneDetails, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('Invalid JSON format returned from stored procedure', ['shipmentNo' => $shipmentNo, 'json' => $milestoneDetails]);
                return response()->json(['status' => 'Failed', 'remark' => 'Invalid JSON format'], 500);
            }

            // Return the milestoneDetails as JSON directly
            return response()->json($decodedJson);

        } catch (\Exception $e) {
            Log::error('Error fetching milestone details', ['shipmentNo' => $shipmentNo, 'error' => $e->getMessage()]);
            return response()->json(['status' => 'Failed', 'remark' => $e->getMessage()], 500);
        }
    }

    public function generateAndPushXML($data = null)
    {
        // generate token
        $token = $this->generateToken();
        // dd($token);
        if (!$token['status']) {
            return ['status' => $token['status'], 'message' => $token['data']['custom'], 'title' => 'Intergration Token'];
        }
        // Get data from the DB.
        $booking_data = DB::select(
            'SET NOCOUNT ON;
                        Declare @ShipmentID as Uniqueidentifier
                            Exec [dbo].[sp_SCMBookingIntegration]
                        @ShipmentID = ?',
            [$data]
        );
        // dd(count($booking_data));
        if ($booking_data == null || !isset($data)) {
            return ['status' => false, 'message' => 'Shipment Data Not Found.', 'title' => 'Shipment Data'];
        }

        $submission_exists = FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $data)->exists();

        // create xml
        $booking_xml_data = $this->bookingXMLData($booking_data);

        // dd($booking_data, $booking_xml_data[1]);

        $xml = explode("\n", $booking_xml_data[1]); // xml file

        /**
         * if xml validation fails
         */
        if (!$booking_xml_data[0]) {
            $data = [
                "ReferenceNo" => $booking_data[0]->BookingNo,
                "FileRespondSend" => $booking_xml_data[1],
                "FileRespondReceived" => json_encode($booking_xml_data[2]),
                "AddChargeRespond" => 'XML Error',
                "DocumentRespond" => 'XML Error',
            ];

            if ($submission_exists) {
                $data["shipID"] = $booking_data[0]->ShipmentID;
                $this->updateStoreSubmissionDetails($data, 'update');
            } else {
                $data['Id'] = Str::uuid();
                $this->updateStoreSubmissionDetails($data, 'create');
            }
            return ['status' => false, 'message' => 'Shipment XML File Validation Error.', 'title' => 'Shipment Data Validation'];
        }

        // dd($booking_xml_data[1], $token['data']['actual']);

        /** @var
         * push xml to SCM
         */
        $curl = curl_init();
        curl_setopt_array(
            $curl,
            array(
                CURLOPT_URL => config('scm.booking_url'),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => $booking_xml_data[1],
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/xml; php=utf-8',
                    'Authorization: Bearer ' . $token['data']['actual'],
                    "Content-Length: " . strlen($booking_xml_data[1]),
                    "Connection: keep-alive",
                    "Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8"
                ),
            )
        );
        // dd($curl);
        $response = curl_exec($curl);
        // dd(nl2br(curl_getinfo($curl, CURLINFO_HEADER_OUT)));

        // dd($response);

        // Handle the cURL error
        if ($response === false) {
            $error = curl_error($curl);
            $errorCode = curl_errno($curl);
            // return ['status' => false, 'data' => ['actual' => $errorCode . ": " . $error, 'custom' => 'SCM Access Token Error.']];
            return ['status' => false, 'message' => $error, 'title' => $errorCode . ": Intergration Error"];
        }
        // Process the response
        curl_close($curl);

        $xml = simplexml_load_string($response, null, LIBXML_NOCDATA);
        $json = json_encode($xml);
        // Log::notice($json);
        $xml_array_response = json_decode($json, TRUE);
        // dd('count not here', $xml_array_response);
        //  handle scm response
        if ($xml_array_response == false) {
        }
        if (count($xml_array_response) == 1 && in_array('Message', array_keys($xml_array_response))) {

            Log::warning(json_encode($xml_array_response['Message']));

            $xml_resp = json_encode($xml_array_response['Message']);

            // return ['status' => false, 'data' => ['actual' => $xml_resp, 'custom' => 'SCM Intergration Error.']];
            return ['status' => false, 'message' => $xml_resp, 'title' => 'SCM Intergration Error.'];
        }

        // On Scm intergration Fail status and message is exists ? push charges & push documents
        if ($xml_array_response['Transaction']['Status'] == 'Fail') {
            // UNDONE: update db log on the fail response
            $erro = array();
            foreach ($xml_array_response['Transaction']['Errors']['Error'] as $key => $value) {
                if (is_numeric($key)) {
                    array_push($erro, $value['Description']);
                } else {
                    array_push($erro, $xml_array_response['Transaction']['Errors']['Error']['Description']);
                    break;
                }
            }

            $error_response = ['TransactionID' => $xml_array_response['Transaction']['ID'], 'Errors' => $erro];
            $error_string = json_encode($error_response);

            Log::error("XML Push Errors For: " . $xml_array_response['Transaction']['ID'] . " " . $error_string);

            $scm_exists = false;
            foreach ($erro as $item) {
                if (strpos($item, "already exists") !== false) {
                    $error = "Successfully Pushed";
                    $scm_exists = true;
                } else {
                    $error = $erro;
                }
            }

            if ($submission_exists) {
                $this->updateStoreSubmissionDetails([
                    "shipID" => $booking_data[0]->ShipmentID,
                    "FileRespondSend" => $booking_xml_data[1],
                    "FileRespondReceived" => json_encode($error),
                ], 'update');
            } else {
                $this->updateStoreSubmissionDetails([
                    "Id" => Str::uuid(),
                    "ExpressShipmentInfoID" => $booking_data[0]->ShipmentID,
                    "ReferenceNo" => $booking_data[0]->BookingNo,
                    "FileRespondSend" => $booking_xml_data[1],
                    "FileRespondReceived" => $error,
                ], 'create');
            }

            if ($scm_exists) {
                // if shipment exists push charges and docs
                $charges = $this->pushCharges($booking_data[0]->ShipmentID);

                if (!$charges[0]) {
                    return ['status' => false, 'message' => $charges[1], 'title' => 'Charges Intergration'];
                }

                $documents = $this->pushDocuments($booking_data[0]->ShipmentID);

                if (!$documents[0]) {
                    return ['status' => false, 'message' => $charges[1], 'title' => 'Documents Intergration'];
                }
            }
        } else {
            // save response from scm push into the db
            Log::notice('Shipment batch ' . date('Y-m-d H:i:s') . ' pushed Successful');

            //  update submission details / scm file upload
            if ($submission_exists) {
                $this->updateStoreSubmissionDetails([
                    "shipID" => $booking_data[0]->ShipmentID,
                    "ReferenceNo" => $booking_data[0]->BookingNo,
                    "FileRespondSend" => $booking_xml_data[1],
                    "FileRespondReceived" => $xml_array_response['Transaction']['Status'],
                ], 'update');
            } else {
                $this->updateStoreSubmissionDetails([
                    "Id" => Str::uuid(),
                    "ExpressShipmentInfoID" => $booking_data[0]->ShipmentID,
                    "ReferenceNo" => $booking_data[0]->BookingNo,
                    "FileRespondSend" => $booking_xml_data[1],
                    "FileRespondReceived" => $xml_array_response['Transaction']['Status'],
                ], 'create');
            }


            DB::table('FIT_ExpressShipmentInfo')->where('Id', $booking_data[0]->ShipmentID)->update([
                'SCMBookingNO' => $xml_array_response['Transaction']['ID'],
                'SCMBookingID' => $xml_array_response['Transaction']['TransactionId'],
            ]);

            //  push charges

            $charges = $this->pushCharges($booking_data[0]->ShipmentID);

            if (!$charges[0]) {
                return ['status' => false, 'message' => $charges[1], 'title' => 'Charges Intergration'];
            }
            // push documents
            $documents = $this->pushDocuments($booking_data[0]->ShipmentID);

            if (!$documents[0]) {
                return ['status' => false, 'message' => $charges[1], 'title' => 'Documents Intergration'];
            }
        }

        return ['status' => true, 'message' => 'All Intergration Was successful.', 'title' => 'Shipment Status'];
    }

    public function pushCharges($shipmentId)
    {

        $charge_results = DB::select(
            'SET NOCOUNT ON;
                    Declare
                    @ShipmentInfoID as Uniqueidentifier,
                        @Status as Varchar(30),
                        @Remark as Varchar(1000)
                        Exec [dbo].[Sp_AddFITExpressCharges]
                    @ShipmentInfoID = ?,
                    @status=@status OUTPUT,
                    @Remark =@Remark OUTPUT
                    Select @Status as Status, @Remark as Remark',
            [$shipmentId]
        );

        $response = false;

        if ($charge_results[0]->Status === 'Failed') {
            Log::notice($shipmentId . " Charges Not Pushed " . $charge_results[0]->Remark);
        } else {
            $response = true;
            Log::error($shipmentId . " Charges Pushed " . $charge_results[0]->Remark);
        }

        $this->updateStoreSubmissionDetails([
            "shipID" => $shipmentId,
            "AddChargeRespond" => $charge_results[0]->Remark,
        ], 'update');

        return [$response, $charge_results[0]->Remark];
    }

    public function pushDocuments($shipmentId)
    {

        $doc_results = DB::select(
            'SET NOCOUNT ON;
                    Declare
                    @ShipmentInfoID as Uniqueidentifier,
                    @Status as Varchar(30),
                    @Remark as Varchar(1000)
                        Exec [dbo].[Sp_AddDocumentRecord]
                    @ShipmentInfoID = ?,
                    @status=@status OUTPUT,
                    @Remark =@Remark OUTPUT
                    Select @Status as Status, @Remark as Remark',
            [$shipmentId]
        );
        $response = false;
        if ($doc_results[0]->Status === 'Failed') {
            $response = true;
            Log::notice($shipmentId . " Charges Not Pushed " . $doc_results[0]->Remark);
        } else {
            Log::error($shipmentId . " Charges Pushed " . $doc_results[0]->Remark);
        }

        $this->updateStoreSubmissionDetails([
            "shipID" => $shipmentId,
            "DocumentRespond" => $doc_results[0]->Remark,
        ], 'update');

        return [$response, $doc_results[0]->Remark];
    }
    public function updateStoreSubmissionDetails($data, $operation)
    {
        $data['LastModifiedOn'] = Carbon::now();
        $data['LastModifiedBy'] = Auth::user()->full_name;

        switch ($operation) {
            case 'create':

                $data["CreatedBy"] = Auth::user()->full_name;
                $data["CreatedOn"] = Carbon::now();

                FIT_ExpressSubmissionDetail::create($data);

                break;
            case 'update':

                $id = $data['shipID'];
                unset($data['shipID']);

                FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $id)
                    ->update($data);

                break;

            default:

                break;
        }
    }

    public function bookingXMLData($booking_data)
    {
        $message_date = \Carbon\Carbon::now()->format('Ymdhms');

        $row_xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
             <Message xmlns:ns2="urn:ean.ucc:deliver:2" xmlns:ns1="urn:ean.ucc:2" xmlns:ns0="http://www.unece.org/cefact/namespaces/SBDH">
                 <Header>
                     <MessageType>BOOKING</MessageType>
                     <MessageVersion>1</MessageVersion>
                     <MessageIdentifier>' . $booking_data[0]->ShipmentID . '</MessageIdentifier>
                     <MessageDateTime>' . $message_date . '</MessageDateTime>
                     <Partners>
                         <PartnerInformation>
                             <PartnerIdentifier>SCMProFit</PartnerIdentifier>
                             <PartnerName>SCMProFit</PartnerName>
                             <ContactInformation>
                                 <ContactName>Administrator</ContactName>
                                 <ContactNumber>1234569872</ContactNumber>
                                 <ContactEmail>admin@aurionpro.com</ContactEmail>
                             </ContactInformation>
                         </PartnerInformation>
                     </Partners>
                 </Header>
                 <Bookings>
                     <Booking>
                         <Action>Add</Action>
                         <BasicDetails>
                             <BookingType>Normal</BookingType>
                             <BookingNo>' . $booking_data[0]->BookingNo . '</BookingNo>
                             <BookingDate>' . $booking_data[0]->BookingDate . '</BookingDate>
                             <ServiceClass>
                                 <Code>' . $booking_data[0]->ServiceClass . '</Code>
                             </ServiceClass>
                             <Client>
                                 <Code>' . $booking_data[0]->Client . '</Code>
                             </Client>
                             <Shipper>
                                 <Code>' . $booking_data[0]->Shipper . '</Code>
                             </Shipper>
                             <Consignee>
                                 <Code>' . $booking_data[0]->Consignee . '</Code>
                             </Consignee>
                             <ConsigneeReferenceNo>' . $booking_data[0]->BookingNo . '</ConsigneeReferenceNo>
                             <AccountManagement>';
        if (isset($booking_data[0]->SalesPICCode) && !empty($booking_data[0]->SalesPICCode)) {
            $row_xml .= ' <SalesPIC>
                                                        <Code>' . $booking_data[0]->SalesPICCode . '</Code>
                                                    </SalesPIC>';
        } else {
            $row_xml .= ' <SalesPIC/>';
        }

        $row_xml .= ' <CustomerServicePIC/>
                             </AccountManagement>
                             <Movement>
                                 <PlaceOfReceipt>
                                     <Code>' . $booking_data[0]->PlaceOfReceipt . '</Code>
                                 </PlaceOfReceipt>
                                 <PlaceOfDelivery>
                                     <Code>' . $booking_data[0]->PlaceOfDelivery . '</Code>
                                 </PlaceOfDelivery>
                                 <TransportationMode>' . $booking_data[0]->TransportationMode . '</TransportationMode>
                                 <ShipmentType>' . $booking_data[0]->ShipmentType . '</ShipmentType>
                             </Movement>
                             <PackageSummary>
                                 <TotalPackages/>
                                 <Weight/>
                                 <NatureOfGoods>' . $booking_data[0]->NatureOfGoods . '</NatureOfGoods>
                             </PackageSummary>
                             <SystemInformation>
                                 <BookingOffice>
                                     <Code>' . $booking_data[0]->BookingOffice . '</Code>
                                     <Name/>
                                 </BookingOffice>
                                 <Source>' . $booking_data[0]->Source . '</Source>
                             </SystemInformation>
                             <ServiceTemplateName>' . $booking_data[0]->ServiceTemplateName . '</ServiceTemplateName>
                         </BasicDetails>
                         <Parties>';
        if (isset($booking_data[0]->NotiFyCode) && !empty($booking_data[0]->NotiFyCode)) {
            $row_xml .= '<Party>
                                        <PartyName>
                                            <Code>' . $booking_data[0]->NotiFyCode . '</Code>
                                        </PartyName>
                                        <PartyType>' . $booking_data[0]->NotiFyPartyType . '</PartyType>

                                        <AddressInformation/>
                                    </Party>';
        }

        if ($booking_data[0]->ForwarderCode) {
            $row_xml .= '<Party>
                                                <PartyName>
                                                    <Code>' . $booking_data[0]->ForwarderCode . '</Code>
                                                </PartyName>
                                                <PartyType>' . $booking_data[0]->ForwarderpartyType . '</PartyType>
                                                <AddressInformation/>
                                                </Party>';
        }

        $row_xml .= '<Party>
                                 <PartyName>
                                     <Code>' . $booking_data[0]->DebtorCode . '</Code>
                                 </PartyName>
                                 <PartyType>' . $booking_data[0]->DebtoPartyType . '</PartyType>
                                 <AddressInformation/>
                             </Party>
                             <Party>
                                 <PartyName>
                                     <Code>' . $booking_data[0]->VendorCode . '</Code>
                                 </PartyName>
                                 <PartyType>' . $booking_data[0]->VendorPartyType . '</PartyType>
                                 <AddressInformation/>
                             </Party>
                             <Party>
                                 <PartyName>
                                     <Code>' . $booking_data[0]->ShipToCode . '</Code>
                                     <Name>' . $booking_data[0]->ShipToName . '</Name>
                                 </PartyName>
                                 <PartyType>' . $booking_data[0]->ShipToPartyType . '</PartyType>
                                 <AddressInformation>
                                     <AddressLine1>' . $booking_data[0]->ShipToAddressLine1 . '</AddressLine1>
                                     <AddressLine2>' . $booking_data[0]->ShipToAddressLine2 . '</AddressLine2>
                                     <City>' . $booking_data[0]->ShipToCity . '</City>
                                     <StateProvince>' . $booking_data[0]->ShipToCountryCode . '</StateProvince>
                                     <ZipCode>' . $booking_data[0]->ShipToZipCode . '</ZipCode>
                                     <Country>
                                         <Code>' . $booking_data[0]->ShipToCountryCode . '</Code>
                                         <Name>' . $booking_data[0]->ShipToCountry . '</Name>
                                     </Country>
                                 </AddressInformation>
                             </Party>
                             <Party>
                                 <PartyName>
                                     <Code>' . $booking_data[0]->ShipFromCode . '</Code>
                                     <Name>' . $booking_data[0]->ShipFromName . '</Name>
                                 </PartyName>
                                 <PartyType>Shipper</PartyType>
                                 <AddressInformation>
                                     <AddressLine1>' . $booking_data[0]->ShipFromAddressLine1 . '</AddressLine1>
                                     <AddressLine2>' . $booking_data[0]->ShipFromAddressLine2 . '</AddressLine2>
                                     <City>' . $booking_data[0]->ShipFromCity . '</City>
                                     <ZipCode>' . $booking_data[0]->ShipFomZipCode . '</ZipCode>
                                     <Country>
                                         <Code>' . $booking_data[0]->ShipFromCountryCode . '</Code>
                                         <Name>' . $booking_data[0]->ShipFromCountry . '</Name>
                                     </Country>
                                 </AddressInformation>
                             </Party>
                         </Parties>
                         <CommercialInvoices>
                             <CommercialInvoice>
                                 <InvoiceNo>' . $booking_data[0]->InvoiceNo . '</InvoiceNo>
                                 <InvoiceDate>' . $booking_data[0]->InvoiceDate . '</InvoiceDate>
                                 <Amount>
                                     <Value>' . $booking_data[0]->InvoiceValue . '</Value>
                                     <Currency>' . $booking_data[0]->InvoiceCurr . '</Currency>
                                 </Amount>
                             </CommercialInvoice>
                         </CommercialInvoices><Products>';
        foreach ($booking_data as $key => $data) {
            $row_xml .= '<Product>
                                    <Action>' . $data->ProductAction . '</Action>
                                    <ProductCode>' . $data->ProductCode . '</ProductCode>
                                    <ProductDescription>' . $data->ProductDescription . '</ProductDescription>
                                    <Quantity>
                                        <Value>' . $data->Package . '</Value>
                                        <Uom>' . $data->PackageUOM . '</Uom>
                                    </Quantity>
                                    <UnitDimension>
                                        <Length>' . $data->Length . '</Length>
                                        <Width>' . $data->Width . '</Width>
                                        <Height>' . $data->Height . '</Height>
                                        <Uom>' . $data->DimensionUOM . '</Uom>
                                    </UnitDimension>
                                    <UnitVolume/>
                                    <UnitWeight>
                                        <NetWeight>' . $data->ProductNetWeight . '</NetWeight>
                                        <GrossWeight>' . $data->ProductGrossWeight . '</GrossWeight>
                                        <Uom>' . $data->WeightUOM . '</Uom>
                                    </UnitWeight>
                                    <UnitRate>
                                        <Value>' . $data->ProductUnitRate . '</Value>
                                        <Currency>' . $data->ProductUnitRateCurr . '</Currency>
                                    </UnitRate>
                                    <OrderDetails>
                                        <ExpiryDate/>
                                        <CountryOfManufacturing/>';
            $row_xml .= (count($booking_data) > 1) ? '<SKULineNo>' . $data->SKULineNo . '-0' . ++$key . '</SKULineNo>' : '<SKULineNo>' . $data->SKULineNo . '</SKULineNo>';
            $row_xml .= ' <BatchNo/>
                                    </OrderDetails>
                                </Product>';
        }
        $row_xml .= '</Products>
                        <Services>
                             <Service>
                                 <ServiceType>' . $booking_data[0]->ServiceType . '</ServiceType>
                                 <ProcessType>' . $booking_data[0]->ProcessType . '</ProcessType>
                                 <ServiceSequenceNo>' . $booking_data[0]->ServiceSequenceNo . '</ServiceSequenceNo>
                                 <PlaceOfReceipt>
                                     <Code>' . $booking_data[0]->PlaceOfReceipt . '</Code>
                                 </PlaceOfReceipt>
                                 <PlaceOfDelivery>
                                     <Code>' . $booking_data[0]->PlaceOfDelivery . '</Code>
                                 </PlaceOfDelivery>
                                 <PortOfLoading>
                                     <Code>' . $booking_data[0]->PortOfLoading . '</Code>
                                 </PortOfLoading>
                                 <PortOfDischarge>
                                     <Code>' . $booking_data[0]->PortOfDischarge . '</Code>
                                 </PortOfDischarge>
                                 <ETD>
                                     <Date>' . $booking_data[0]->ETDDate . '</Date>
                                     <Time>' . $booking_data[0]->ETDTime . '</Time>
                                     <TimeZone>' . $booking_data[0]->ETDTimeZone . '</TimeZone>
                                 </ETD>
                                 <ETA>
                                     <Date>' . $booking_data[0]->ETADate . '</Date>
                                     <Time>' . $booking_data[0]->ETATime . '</Time>
                                     <TimeZone>' . $booking_data[0]->ETATimeZone . '</TimeZone>
                                 </ETA>
                                 <ServiceClass/>
                                 <ManagedBy>' . $booking_data[0]->ManagedBy . '</ManagedBy>
                                 <OwnerOfficeorSite>
                                     <Code>' . $booking_data[0]->OwnerOfficeorSite . '</Code>
                                 </OwnerOfficeorSite>
                                 <ExecutingOfficeorSite>
                                     <Code>' . $booking_data[0]->ExecutingOfficeorSite . '</Code>
                                 </ExecutingOfficeorSite>
                                 <PrimaryService>' . $booking_data[0]->PrimaryService . '</PrimaryService>
                                 <HouseWayBillNo>' . $booking_data[0]->HouseWayBillNo . '</HouseWayBillNo>
                                 <HouseWayBillDate>' . $booking_data[0]->HouseWayBillDate . '</HouseWayBillDate>
                                 <Sea>
                                     <VoyageDate/>
                                 </Sea>
                                 <Air>
                                     <FlightDate/>
                                     <Freight>' . $booking_data[0]->Freight . '</Freight>
                                     <OtherCharges>' . $booking_data[0]->OtherCharges . '</OtherCharges>
                                 </Air>
                                 <Road>
                                     <PickupWindowFromDate/>
                                     <PickupWindowToDate/>
                                     <DeliveryWindowFromDate/>
                                     <DeliveryWindowToDate/>
                                 </Road>
                                 <Warehouse/>
                                 <Carrier/>
                                 <Action>Execute</Action>
                                 <CountryOfOrigin>
                                     <Code>' . $booking_data[0]->CountryOfOrigin . '</Code>
                                 </CountryOfOrigin>
                                 <CountryOfDestination>
                                     <Code>' . $booking_data[0]->CountryOfDestination . '</Code>
                                 </CountryOfDestination>
                                 <AccountingInformation>' . $booking_data[0]->AccountingInformation . '</AccountingInformation>
                             </Service>
                         </Services>
                     </Booking>
                 </Bookings>
             </Message>';



        $booking_xml = preg_replace('/&(?!#?[a-z0-9]+;)/', '&amp;', $row_xml);

        libxml_use_internal_errors(true); // clean up the xml errors: Disable libxml errors and allow user to fetch error information as needed

        $verify_xml = simplexml_load_string($booking_xml); //validate xml

        $errors = libxml_get_errors();
        Log::error($errors);
        libxml_clear_errors();


        return [$verify_xml, $booking_xml, $errors];
    }

    public function reTrigger()
    {
        // Artisan::call('SCM:PushXML');
        Artisan::call('SCM:Integration');
        Alert::warning('Success', 'Retriggering process started')->persistent(true, false);
        return redirect()->back();
    }

    // public function bill($ship_id)
    // {
    //     // dd($ship_id);
    //     $fitex = new FIT_ExpressShipmentInfo;
    //     // dd($fitex);
    //     $shipmentData = $this->shipmentData($ship_id);

    //     // dd($shipmentData);
    //     if (!$shipmentData[0]) {
    //         Alert::info('Shipment Information', 'Shipment Information Not Found')->persistent(true, true);
    //         return redirect()->back();
    //     }
    //     $data = [];
    //     $data['billcode'] = $shipmentData[0]->BillToPartyCode;
    //     $data['org_code'] = $shipmentData[1]->CountryCode;
    //     $data['dest_code'] = $shipmentData[2]->CountryCode;
    //     $data['doc_type'] = (str_starts_with($shipmentData[0]->ServiceType, 'Local')) ? 'ExpSaverO' : 'ExpSaver';
    //     $data['service_type'] = (str_starts_with($shipmentData[0]->ServiceType, 'Local')) ? 'Local' : $shipmentData[0]->ServiceType;
    //     $data['tot_chg'] = $shipmentData[0]->TotalChgWeight;
    //     // dd($shipmentData);
    //     $data['tot_decl_val'] = ($shipmentData[0]->IsInsured == 0) ? 0 : $shipmentData[0]->TotalDeclaredValue;

    //     $data['tot_decl_val_curr'] = $shipmentData[0]->TotalDeclaredValueCurr;
    //     $data['chg_type'] = 'Cost';
    //     $data['payment_terms'] = 'Prepaid';
    //     $data['office_id'] = Auth::user()->ID;
    //     $data['provider'] = $shipmentData[0]->ServiceProviderCode;
    //     //    dd($data);
    //     $cost = $fitex->GetRate($data);

    //     $cost_total = array_sum(array_map(function ($c) {
    //         return $c->BaseAmount;
    //     }, $cost));

    //     $data['chg_type'] = 'Revenue';

    //     $revenue = $fitex->GetRate($data);

    //     $revenue_total = array_sum(array_map(function ($c) {
    //         return $c->BaseAmount;
    //     }, $revenue));

    //     $bill_Data = [
    //         "SubmissionStatus" => 'Ready_For_Billing',
    //         "Revenue" => (float) number_format($revenue_total, 2),
    //         "Cost" => (float) number_format($cost_total, 2),
    //         "LastModifiedBy" => Auth::user()->full_name,
    //         "LastModifiedOn" => Carbon::now(),
    //     ];


    //     // if (empty($bill_Data['cost']) && empty($bill_Data['Revenue'])) {
    //     //     Alert::info('Be Informed !!', 'Both Cost and Revenue are not set for: ' . $shipmentData[0]->ServiceProviderCode);
    //     //     return redirect()->back();
    //     // }

    //     FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $ship_id)
    //         ->update($bill_Data);

    //     return view('scm.bill', compact(['shipmentData', 'cost', 'revenue', 'cost_total', 'revenue_total']));
    // }
    public function bill($ship_id)
{
    try {
        $fitex = new FIT_ExpressShipmentInfo;
        $shipmentData = $this->shipmentData($ship_id);

        if (!$shipmentData[0]) {
            Log::warning('Shipment not found:', ['ship_id' => $ship_id]);
            Alert::info('Shipment Information', 'Shipment Information Not Found')->persistent(true, true);
            return redirect()->back();
        }

        $data = [
            'billcode' => $shipmentData[0]->BillToPartyCode,
            'org_code' => $shipmentData[1]->CountryCode,
            'dest_code' => $shipmentData[2]->CountryCode,
            'doc_type' => (str_starts_with($shipmentData[0]->ServiceType, 'Local')) ? 'ExpSaverO' : 'ExpSaver',
            'service_type' => (str_starts_with($shipmentData[0]->ServiceType, 'Local')) ? 'Local' : $shipmentData[0]->ServiceType,
            'tot_chg' => $shipmentData[0]->TotalChgWeight,
            'tot_decl_val' => ($shipmentData[0]->IsInsured == 0) ? 0 : $shipmentData[0]->TotalDeclaredValue,
            'tot_decl_val_curr' => $shipmentData[0]->TotalDeclaredValueCurr,
            'chg_type' => 'Cost',
            'payment_terms' => 'Prepaid',
            'office_id' => Auth::user()->ID,
            'provider' => $shipmentData[0]->ServiceProviderCode,
        ];

        Log::info('GetRate Input Parameters (Cost):', ['data' => $data]);

        $cost = $fitex->GetRate($data);
        $cost_total = empty($cost) ? 0 : array_sum(array_map(function ($c) {
            return $c->BaseAmount;
        }, $cost));
        Log::info('GetRate Cost Output:', ['cost' => $cost, 'cost_total' => $cost_total]);

        $data['chg_type'] = 'Revenue';
        Log::info('GetRate Input Parameters (Revenue):', ['data' => $data]);

        $revenue = $fitex->GetRate($data);
        $revenue_total = empty($revenue) ? 0 : array_sum(array_map(function ($c) {
            return $c->BaseAmount;
        }, $revenue));
        Log::info('GetRate Revenue Output:', ['revenue' => $revenue, 'revenue_total' => $revenue_total]);

        if ($cost_total == 0 && $revenue_total == 0) {
            Log::warning('Both cost and revenue are 0 for shipment:', ['ship_id' => $ship_id, 'provider' => $data['provider']]);
            Alert::warning('Billing Issue', 'Both Cost and Revenue are not set for shipment: ' . $shipmentData[0]->UPSShipmentNo)->persistent(true, true);
        }

        $bill_Data = [
            'SubmissionStatus' => 'Ready_For_Billing',
            'Revenue' => (float) number_format($revenue_total, 2),
            'Cost' => (float) number_format($cost_total, 2),
            'LastModifiedBy' => Auth::user()->full_name,
            'LastModifiedOn' => Carbon::now(),
        ];

        FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $ship_id)
            ->update($bill_Data);

        return view('scm.bill', compact(['shipmentData', 'cost', 'revenue', 'cost_total', 'revenue_total']));
    } catch (\Exception $e) {
        Log::error('Error in bill method:', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString(), 'ship_id' => $ship_id]);
        return redirect()->back()->with('error', 'Failed to load bill: ' . $e->getMessage());
    }
}


    public function shipmentData($shipment)
    {

        $shipment_package = FIT_ExpressShipmentInfo::where('Id', $shipment)
            ->select(
                "Id",
                "UPSShipmentNo",
                "ServiceType",
                'BillTo',
                "BillToPartyCode",
                "TotalDeclaredValue",
                "TotalDeclaredValueCurr",
                "ServiceProviderCode",
                "PaymentTermsName",
                "ServiceLevel",
                "TotalGrossWeight",
                "TotalVolumeWeight",
                "TotalVolume",
                "TotalChgWeight",
                "IsInsured"
            )
            ->where('IsActive', 1)
            ->where('IsDeleted', 0)
            ->whereNull('DeletedOn')
            ->first();

        $ship_from_party_details = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $shipment);
        if (str_starts_with($shipment_package['ServiceType'], 'Local')) {
            $ship_from_party_details = $ship_from_party_details->select(
                "ProvinceCode as CountryCode",
                "Country",
                "City",
                "Province",
                "PinCode",
                "CompanyName",
                "UPSCode"
            )
                ->whereNull('DeletedOn')
                ->where('PartyType', 'shipFrom')
                ->first();
        } else {
            $ship_from_party_details = $ship_from_party_details->select(
                "CountryCode",
                "Country",
                "City",
                "Province",
                "PinCode",
                "CompanyName",
                "UPSCode"
            )
                ->whereNull('DeletedOn')
                ->where('PartyType', 'shipFrom')
                ->first();
        }

        $ship_to_party_details = FIT_ExpressPartyDetail::where('ExpressShipmentInfoID', $shipment);

        if (str_starts_with($shipment_package['ServiceType'], 'Local')) {
            $ship_to_party_details = $ship_to_party_details->select(
                "ProvinceCode as CountryCode",
                "Country",
                "City",
                "Province",
                "PinCode",
                "CompanyName",
                "UPSCode"
            )
                ->whereNull('DeletedOn')
                ->where('PartyType', 'shipTo')
                ->first();
        } else {
            $ship_to_party_details = $ship_to_party_details->select(
                "CountryCode",
                "Country",
                "City",
                "Province",
                "PinCode",
                "CompanyName",
                "UPSCode"
            )
                ->whereNull('DeletedOn')
                ->where('PartyType', 'shipTo')
                ->first();
        }

        $submissionDetails = FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $shipment)
            ->select([
                'Id',
                // "FileRespondSend",
                "FileRespondReceived",
                "AddChargeRespond",
                "DocumentRespond"
            ])
            ->whereNull('DeletedOn')
            ->first();

        return [
            $shipment_package,
            $ship_from_party_details,
            $ship_to_party_details,
            $submissionDetails,
            // $shipment_documents,
            // $product_details,
            // $payment_details
        ];
    }

    public function pushSCM(Request $request, string $shipment_id)
    {

        $costs = $request->cost;
        $revenues = $request->revenue;

        // save cost
        $ship_exists = FIT_ExpressChargeSheet::where('ExpressShipmentInfoID', $shipment_id)->exists();
        // dd($ship_exists,$costs,$revenues);

        if (!$ship_exists) {
            // create new cost records
            if (!empty($cost)) {
                foreach ($costs as $key => $cost) {
                    $cost['ExpressShipmentInfoID'] = $shipment_id;
                    $this->save_update_cost_revenue($cost, 'cost');
                }
            }

            // create new revenue records
            if (!empty($revenues)) {
                foreach ($revenues as $key => $revenue) {
                    $revenue['ExpressShipmentInfoID'] = $shipment_id;
                    $this->save_update_cost_revenue($revenue, 'revenue');
                }
            }
        }

        // update shipment to ready for billing
        FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $shipment_id)
            ->update([
                "SubmissionStatus" => 'Ready_For_Billing',
                "LastModifiedBy" => Auth::user()->full_name,
                "LastModifiedOn" => Carbon::now(),
            ]);


        try {

            $resp = $this->generateAndPushXML($shipment_id);

            return response()->json(['status' => $resp['status'], 'message' => $resp['message'], 'title' => $resp['title']]);
        } catch (Exception $e) {

            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    public function save_update_cost_revenue($data, $type)
    {

        $authUser = Auth::user();

        $data['CreatedBy'] = $authUser->full_name;
        $data['CreatedOn'] = Carbon::now();
        $data['LastModifiedBy'] = $authUser->full_name;
        $data['LastModifiedOn'] = Carbon::now();

        // SCMJobSheetID
        // OfficeId

        $data['IsRevenue'] = ($type === 'cost') ? 0 : 1;
        $data['Description'] = $data['ChargeName'];
        $data['ChargSeq'] = $data['ChargeSequence'];

        $data = Arr::except($data, ['ChargeName', 'ChargeSequence']);

        $data['Id'] = Str::uuid();
        $data['OfficeId'] = $authUser->OfficeID;
        $data['Status'] = 'Ready_For_Billing'; #'Pending_Submission';

        try {
            FIT_ExpressChargeSheet::create($data);
        } catch (Exception $e) {
            Log::warning($e->getMessage());
        }
    }


}
