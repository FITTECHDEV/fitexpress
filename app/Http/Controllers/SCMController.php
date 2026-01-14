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
use Illuminate\Support\Facades\URL;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Validator;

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
        $startDate = now()->subMonths(3); //changed from now()->subMonths(3) to two weeks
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


    public function getMilestone($shipmentNo)
    {
        // Log the function call with shipment number
        Log::info('getMilestone called', ['shipmentNo' => $shipmentNo]);

        // Validate the shipment number
        if (empty($shipmentNo)) {
            return response()->json(['status' => 'Failed', 'remark' => 'Shipment number is required'], 400);
        }

        // Generate the token
        $tokenResponse = $this->generateToken();
        Log::info('Token response', ['tokenResponse' => $tokenResponse]);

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

            // Log the stored procedure output
            Log::info('Stored procedure output', ['output' => $output]);

            // Check if output is empty or invalid
            if (empty($output)) {
                Log::error('Stored procedure returned no output', ['shipmentNo' => $shipmentNo]);
                return response()->json(['status' => 'Failed', 'remark' => 'No data returned from the stored procedure'], 500);
            }

            // Extract the JsonQuery value from the output
            $milestoneDetails = $output[0]->JsonQuery;

            // Log the milestone details
            Log::info('Milestone details', ['milestoneDetails' => $milestoneDetails]);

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

    // public function getMilestone($shipmentNo)
    // {
    //     // Validate the shipment number
    //     if (empty($shipmentNo)) {
    //         return response()->json(['status' => 'Failed', 'remark' => 'Shipment number is required'], 400);
    //     }

    //     // Generate the token
    //     $tokenResponse = $this->generateToken();

    //     if (!$tokenResponse['status']) {
    //         Log::error('Token generation failed', ['response' => $tokenResponse]);
    //         return response()->json($tokenResponse['data'], 500);
    //     }

    //     try {
    //         // Execute the stored procedure
    //         $output = DB::select('
    //         DECLARE @Status VARCHAR(10),
    //                 @Remark VARCHAR(100),
    //                 @JsonQuery NVARCHAR(MAX);

    //         EXEC [FITSCM].dbo.sp_Milestone :shipmentNo, @Status = @Status OUTPUT, @Remark = @Remark OUTPUT, @JsonQuery = @JsonQuery OUTPUT;

    //         SELECT @Status AS Status, @Remark AS Remark, @JsonQuery AS JsonQuery;
    //     ', [
    //             'shipmentNo' => $shipmentNo
    //         ]);

    //         // Check if output is empty or invalid
    //         if (empty($output)) {
    //             Log::error('Stored procedure returned no output', ['shipmentNo' => $shipmentNo]);
    //             return response()->json(['status' => 'Failed', 'remark' => 'No data returned from the stored procedure'], 500);
    //         }

    //         // Extract the JsonQuery value from the output
    //         $milestoneDetails = $output[0]->JsonQuery;

    //         // Handle null or empty JsonQuery
    //         if (is_null($milestoneDetails) || empty($milestoneDetails)) {
    //             Log::warning('Milestone details are null or empty', ['shipmentNo' => $shipmentNo]);
    //             return response()->json(['status' => 'Failed', 'remark' => 'No milestone details found for the given shipment number'], 404);
    //         }

    //         // Validate the JSON format
    //         $decodedJson = json_decode($milestoneDetails, true);
    //         if (json_last_error() !== JSON_ERROR_NONE) {
    //             Log::error('Invalid JSON format returned from stored procedure', ['shipmentNo' => $shipmentNo, 'json' => $milestoneDetails]);
    //             return response()->json(['status' => 'Failed', 'remark' => 'Invalid JSON format'], 500);
    //         }

    //         // Return the milestoneDetails as JSON directly
    //         return response()->json($decodedJson);
    //     } catch (\Exception $e) {
    //         Log::error('Error fetching milestone details', ['shipmentNo' => $shipmentNo, 'error' => $e->getMessage()]);
    //         return response()->json(['status' => 'Failed', 'remark' => $e->getMessage()], 500);
    //     }
    // }

    // public function generateAndPushXML($data = null)
    // {
    //     // generate token
    //     $token = $this->generateToken();
    //     // dd($token);
    //     if (!$token['status']) {
    //         return ['status' => $token['status'], 'message' => $token['data']['custom'], 'title' => 'Intergration Token'];
    //     }
    //     // Get data from the DB.
    //     $booking_data = DB::select(
    //         'SET NOCOUNT ON;
    //                     Declare @ShipmentID as Uniqueidentifier
    //                         Exec [dbo].[sp_SCMBookingIntegration]
    //                     @ShipmentID = ?',
    //         [$data]
    //     );
    //     // dd(count($booking_data));
    //     if ($booking_data == null || !isset($data)) {
    //         return ['status' => false, 'message' => 'Shipment Data Not Found.', 'title' => 'Shipment Data'];
    //     }

    //     $submission_exists = FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $data)->exists();

    //     // create xml
    //     $booking_xml_data = $this->bookingXMLData($booking_data);

    //     // dd($booking_data, $booking_xml_data[1]);

    //     $xml = explode("\n", $booking_xml_data[1]); // xml file

    //     /**
    //      * if xml validation fails
    //      */
    //     if (!$booking_xml_data[0]) {
    //         $data = [
    //             "ReferenceNo" => $booking_data[0]->BookingNo,
    //             "FileRespondSend" => $booking_xml_data[1],
    //             "FileRespondReceived" => json_encode($booking_xml_data[2]),
    //             "AddChargeRespond" => 'XML Error',
    //             "DocumentRespond" => 'XML Error',
    //         ];

    //         if ($submission_exists) {
    //             $data["shipID"] = $booking_data[0]->ShipmentID;
    //             $this->updateStoreSubmissionDetails($data, 'update');
    //         } else {
    //             $data['Id'] = Str::uuid();
    //             $this->updateStoreSubmissionDetails($data, 'create');
    //         }
    //         return ['status' => false, 'message' => 'Shipment XML File Validation Error.', 'title' => 'Shipment Data Validation'];
    //     }

    //     // dd($booking_xml_data[1], $token['data']['actual']);

    //     /** @var
    //      * push xml to SCM
    //      */
    //     $curl = curl_init();
    //     curl_setopt_array(
    //         $curl,
    //         array(
    //             CURLOPT_URL => config('scm.booking_url'),
    //             CURLOPT_RETURNTRANSFER => true,
    //             CURLOPT_ENCODING => '',
    //             CURLOPT_MAXREDIRS => 10,
    //             CURLOPT_TIMEOUT => 0,
    //             CURLOPT_FOLLOWLOCATION => true,
    //             CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //             CURLOPT_CUSTOMREQUEST => 'POST',
    //             CURLOPT_POSTFIELDS => $booking_xml_data[1],
    //             CURLOPT_HTTPHEADER => array(
    //                 'Content-Type: application/xml; php=utf-8',
    //                 'Authorization: Bearer ' . $token['data']['actual'],
    //                 "Content-Length: " . strlen($booking_xml_data[1]),
    //                 "Connection: keep-alive",
    //                 "Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8"
    //             ),
    //         )
    //     );
    //     // dd($curl);
    //     $response = curl_exec($curl);
    //     // dd(nl2br(curl_getinfo($curl, CURLINFO_HEADER_OUT)));

    //     // dd($response);

    //     // Handle the cURL error
    //     if ($response === false) {
    //         $error = curl_error($curl);
    //         $errorCode = curl_errno($curl);
    //         // return ['status' => false, 'data' => ['actual' => $errorCode . ": " . $error, 'custom' => 'SCM Access Token Error.']];
    //         return ['status' => false, 'message' => $error, 'title' => $errorCode . ": Intergration Error"];
    //     }
    //     // Process the response
    //     curl_close($curl);

    //     $xml = simplexml_load_string($response, null, LIBXML_NOCDATA);
    //     $json = json_encode($xml);
    //     // Log::notice($json);
    //     $xml_array_response = json_decode($json, TRUE);
    //     // dd('count not here', $xml_array_response);
    //     //  handle scm response
    //     if ($xml_array_response == false) {
    //     }
    //     if (count($xml_array_response) == 1 && in_array('Message', array_keys($xml_array_response))) {

    //         Log::warning(json_encode($xml_array_response['Message']));

    //         $xml_resp = json_encode($xml_array_response['Message']);

    //         // return ['status' => false, 'data' => ['actual' => $xml_resp, 'custom' => 'SCM Intergration Error.']];
    //         return ['status' => false, 'message' => $xml_resp, 'title' => 'SCM Intergration Error.'];
    //     }

    //     // On Scm intergration Fail status and message is exists ? push charges & push documents
    //     if ($xml_array_response['Transaction']['Status'] == 'Fail') {
    //         // UNDONE: update db log on the fail response
    //         $erro = array();
    //         foreach ($xml_array_response['Transaction']['Errors']['Error'] as $key => $value) {
    //             if (is_numeric($key)) {
    //                 array_push($erro, $value['Description']);
    //             } else {
    //                 array_push($erro, $xml_array_response['Transaction']['Errors']['Error']['Description']);
    //                 break;
    //             }
    //         }

    //         $error_response = ['TransactionID' => $xml_array_response['Transaction']['ID'], 'Errors' => $erro];
    //         $error_string = json_encode($error_response);

    //         Log::error("XML Push Errors For321: " . $xml_array_response['Transaction']['ID'] . " " . $error_string);

    //         $scm_exists = false;
    //         foreach ($erro as $item) {
    //             if (strpos($item, "already exists") !== false) {
    //                 $error = "Successfully Pushed";
    //                 $scm_exists = true;
    //             } else {
    //                 $error = $erro;
    //             }
    //         }

    //         if ($submission_exists) {
    //             $this->updateStoreSubmissionDetails([
    //                 "shipID" => $booking_data[0]->ShipmentID,
    //                 "FileRespondSend" => $booking_xml_data[1],
    //                 "FileRespondReceived" => json_encode($error),
    //             ], 'update');
    //         } else {
    //             $this->updateStoreSubmissionDetails([
    //                 "Id" => Str::uuid(),
    //                 "ExpressShipmentInfoID" => $booking_data[0]->ShipmentID,
    //                 "ReferenceNo" => $booking_data[0]->BookingNo,
    //                 "FileRespondSend" => $booking_xml_data[1],
    //                 "FileRespondReceived" => $error,
    //             ], 'create');
    //         }

    //         if ($scm_exists) {
    //             // if shipment exists push charges and docs
    //             $charges = $this->pushCharges($booking_data[0]->ShipmentID);

    //             if (!$charges[0]) {
    //                 return ['status' => false, 'message' => $charges[1], 'title' => 'Charges Intergration'];
    //             }

    //             $documents = $this->pushDocuments($booking_data[0]->ShipmentID);

    //             if (!$documents[0]) {
    //                 return ['status' => false, 'message' => $charges[1], 'title' => 'Documents Intergration'];
    //             }
    //         }
    //     } else {
    //         // save response from scm push into the db
    //         Log::notice('Shipment batch321 ' . date('Y-m-d H:i:s') . ' pushed Successful');

    //         //  update submission details / scm file upload
    //         if ($submission_exists) {
    //             $this->updateStoreSubmissionDetails([
    //                 "shipID" => $booking_data[0]->ShipmentID,
    //                 "ReferenceNo" => $booking_data[0]->BookingNo,
    //                 "FileRespondSend" => $booking_xml_data[1],
    //                 "FileRespondReceived" => $xml_array_response['Transaction']['Status'],
    //             ], 'update');
    //         } else {
    //             $this->updateStoreSubmissionDetails([
    //                 "Id" => Str::uuid(),
    //                 "ExpressShipmentInfoID" => $booking_data[0]->ShipmentID,
    //                 "ReferenceNo" => $booking_data[0]->BookingNo,
    //                 "FileRespondSend" => $booking_xml_data[1],
    //                 "FileRespondReceived" => $xml_array_response['Transaction']['Status'],
    //             ], 'create');
    //         }


    //         DB::table('FIT_ExpressShipmentInfo')->where('Id', $booking_data[0]->ShipmentID)->update([
    //             'SCMBookingNO' => $xml_array_response['Transaction']['ID'],
    //             'SCMBookingID' => $xml_array_response['Transaction']['TransactionId'],
    //         ]);

    //         //  push charges

    //         $charges = $this->pushCharges($booking_data[0]->ShipmentID);

    //         if (!$charges[0]) {
    //             return ['status' => false, 'message' => $charges[1], 'title' => 'Charges Intergration'];
    //         }
    //         // push documents
    //         $documents = $this->pushDocuments($booking_data[0]->ShipmentID);

    //         if (!$documents[0]) {
    //             return ['status' => false, 'message' => $charges[1], 'title' => 'Documents Intergration'];
    //         }
    //     }

    //     return ['status' => true, 'message' => 'All Intergration Was successful.', 'title' => 'Shipment Status'];
    // }

    public function handleSubmit(Request $request, $shipment_id)
    {
        Log::info('handleSubmit called', ['shipment_id' => $shipment_id]);

        try {
            $exitCode = Artisan::call('SCM:Integration', ['shipment_id' => $shipment_id]);
            $output = Artisan::output();
            Log::info('SCM:Integration command executed', [
                'shipment_id' => $shipment_id,
                'exit_code' => $exitCode,
                'output' => $output,
            ]);

            if ($exitCode !== 0) {
                Log::error('SCM:Integration command failed', [
                    'shipment_id' => $shipment_id,
                    'exit_code' => $exitCode,
                    'output' => $output,
                ]);
                throw new \Exception('SCM Integration failed: ' . $output);
            }
            $submission = FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $shipment_id)->first();
            $message = $submission ? $submission->FileRespondReceived : 'No response received for shipment ' . $shipment_id;
            $icon = $submission && stripos($submission->FileRespondReceived, 'Success') !== false ? 'success' : 'info';

            return [
                'status' => true,
                'message' => $message,
                'title' => 'SCM Integration',
                'icon' => $icon
            ];
        } catch (\Exception $e) {
            Log::error('Error in handleSubmit', [
                'shipment_id' => $shipment_id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw new \Exception('Failed to trigger SCM Integration: ' . $e->getMessage());
        }
    }



    public function reTrigger()
    {
        // Artisan::call('SCM:PushXML');
        Artisan::call('SCM:Integration');
        Alert::warning('Success', 'Retriggering process started')->persistent(true, false);
        return redirect()->back();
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

    // public function bill($ship_id)
    // {
    //     try {
    //         Log::info('bill function called:', ['ship_id' => $ship_id]);

    //         // Retrieve shipment data
    //         $shipmentData = $this->shipmentData($ship_id);

    //         if (!$shipmentData[0]) {
    //             Log::warning('Shipment not found:', ['ship_id' => $ship_id]);
    //             Alert::info('Shipment Information', 'Shipment Information Not Found')->persistent(true, true);
    //             return redirect()->to(URL::signedRoute('scm_dashboard'))->with('error', 'Shipment Information Not Found');
    //         }

    //         // Initialize arrays
    //         $cost = [];
    //         $revenue = [];
    //         $cost_total = 0;
    //         $revenue_total = 0;
    //         $manual_charges = [];
    //         $useManualChargesList = false;

    //         // First, try to get charges from sp_FITExpressChargeList (all charges including modifications)
    //         Log::info('Calling sp_FITExpressChargeList first to check for existing charges:', ['ship_id' => $ship_id]);
    //         try {
    //             $all_charges = DB::select('SET NOCOUNT ON; EXEC [dbo].[sp_FITExpressChargeList] ?', [$ship_id]);
    //             Log::info('sp_FITExpressChargeList raw result:', ['ship_id' => $ship_id, 'result_count' => count($all_charges)]);
    //         } catch (\Illuminate\Database\QueryException $e) {
    //             Log::warning('sp_FITExpressChargeList failed (empty result or error):', [
    //                 'ship_id' => $ship_id,
    //                 'error' => $e->getMessage()
    //             ]);
    //             $all_charges = [];
    //         }

    //         // Check if we have valid charges from sp_FITExpressChargeList
    //         if (!empty($all_charges)) {
    //             // Check for error messages
    //             if (isset($all_charges[0]) && property_exists($all_charges[0], 'ErrorMessage')) {
    //                 Log::info('sp_FITExpressChargeList returned error message:', [
    //                     'ship_id' => $ship_id,
    //                     'error_message' => $all_charges[0]->ErrorMessage
    //                 ]);

    //                 if ($all_charges[0]->ErrorMessage === 'No Charges Present for the Shipment ID shared.............') {
    //                     Log::info('No charges found in sp_FITExpressChargeList, will use sp_FITExpressRateCharge:', ['ship_id' => $ship_id]);
    //                     $all_charges = [];
    //                 } elseif ($all_charges[0]->ErrorMessage === 'The Shipment ID shared does not exists..................') {
    //                     Log::warning('Invalid Shipment ID in sp_FITExpressChargeList:', ['ship_id' => $ship_id]);
    //                     Alert::warning('Billing Issue', 'Invalid Shipment ID')->persistent(true, true);
    //                     $all_charges = [];
    //                 } else {
    //                     Log::warning('Unexpected error in sp_FITExpressChargeList:', [
    //                         'ship_id' => $ship_id,
    //                         'error' => $all_charges[0]->ErrorMessage
    //                     ]);
    //                     $all_charges = [];
    //                 }
    //             } else {
    //                 // Valid charges found, check if they have required fields
    //                 $validCharges = array_filter($all_charges, function ($charge) {
    //                     return property_exists($charge, 'ChargeID') &&
    //                         property_exists($charge, 'Description') &&
    //                         !empty($charge->ChargeID);
    //                 });

    //                 if (!empty($validCharges)) {
    //                     $useManualChargesList = true;
    //                     Log::info('Using sp_FITExpressChargeList data (charges exist):', [
    //                         'ship_id' => $ship_id,
    //                         'total_charges' => count($all_charges),
    //                         'valid_charges' => count($validCharges)
    //                     ]);
    //                 } else {
    //                     Log::info('sp_FITExpressChargeList returned data but no valid charges found:', ['ship_id' => $ship_id]);
    //                     $all_charges = [];
    //                 }
    //             }
    //         }

    //         if ($useManualChargesList && !empty($all_charges)) {
    //             // Use sp_FITExpressChargeList data - process all charges
    //             $manual_charges = $all_charges;

    //             // UOMId → readable UOM mapping (for auto charges or unmapped manual)
    //             $uomIdMapping = [
    //                 '7A9DBCDB-E905-4099-A883-F8B49917CD01' => 'BAG',
    //                 'B137F30A-BF2C-43B9-8C4E-D05AC225B374' => 'BARREL',
    //                 '6BEE7D65-7C6C-41ED-834C-E506764BACB2' => 'BUNDLE',
    //                 '037E18C8-31F2-460F-9469-23DA9CFFD116' => 'BALE',
    //                 '4320E550-04E2-4E25-95A6-B5A73CE36178' => 'BOX',
    //                 'D3CC3993-D03F-4030-B873-EEF3016F9FF5' => 'CELSIUS',
    //                 'B8EA4A74-95ED-4599-8FC7-CDAFB757EC4A' => 'CAN',
    //                 'E09CBE56-234A-42ED-9848-52955655C0F8' => 'CC',
    //                 'E83B62F1-3CDF-442C-B525-6ECB99363C71' => 'CFT',
    //                 '3A1757F3-9459-4DC5-8FAD-0B29E0D9674D' => 'CIN',
    //                 '245E3A87-AED2-4ADE-9D57-AC54D83191AD' => 'CBM',
    //                 'A17B5E1D-147A-4CAB-907D-A5545F3BF2C3' => 'CUBIC_YARD',
    //                 'A1D0F785-4C55-4A31-AC54-63A8BB3FD2FC' => 'CM',
    //                 'B105E39A-1A37-4CBB-924C-137D75AE5D5D' => 'COIL',
    //                 'A2F77BDE-ACDB-4AD0-811F-86C296FA7E45' => 'CONE',
    //                 '35DD366E-4B75-40A9-A340-B940BC7C4AAA' => 'CRATE',
    //                 '41335D8E-CBCC-4FF1-8270-47BF70DF1759' => 'CARTON',
    //                 '79043F28-D32C-47BC-B385-A9509FBB476B' => 'CARAT',
    //                 '015C0FCA-FF56-4F55-9C0D-5D805C4C305D' => 'CYLINDER',
    //                 '24925A9D-8AF1-486A-BF7A-5B3C0031A48E' => 'DAY',
    //                 '41198517-C502-4033-8FC6-B6AE6FECE737' => 'DOZEN',
    //                 '7F25DF12-BD71-4DC9-8D50-701BC4EC1DE8' => 'DRUM',
    //                 'A1D0F780-4C55-4A31-AC54-63A8BB3FD2FC' => 'FAHRENHEIT',
    //                 'BE7AB1CB-819F-482A-B455-11CF07ECD42B' => 'FIREDRUM',
    //                 '3AFAE74D-ACFF-4D56-BB7D-D133F75535C1' => 'FLEXI_TANK',
    //                 '6B4196AC-0C3C-48B1-9B81-E2D33F8A76CF' => 'FEET',
    //                 '56E989EF-6BA0-4AEF-B927-4A9AE9981050' => 'GALLON',
    //                 'D3CC3993-D03F-4030-B872-EEF3016F9FF5' => 'GRAMs',
    //                 '9D17B71B-5961-47FC-801B-99BFC8E24ADF' => 'HOUR',
    //                 '37BFD06C-323F-42C4-B69F-0F92945BA32D' => 'INCH',
    //                 'A0760724-FB80-44D8-B63D-7F7E07399CB7' => 'KELVIN',
    //                 'EF5BE790-4F82-4F73-8044-963AF5E3F895' => 'KG',
    //                 '4BA521FD-47AA-4506-AC63-52B2CB7B399F' => 'KM_PER_GALLON',
    //                 '04D050B9-1058-4F15-96AE-424524381F18' => 'KM_PER_HOUR',
    //                 'DF5F926D-E69C-4371-BBD4-3AC9D326E16D' => 'KM_PER_KG',
    //                 '8CB41FAB-8DD9-4B4D-AD75-D558B4B26D70' => 'KM_PER_LITRE',
    //                 '0D076E88-360A-46C7-AEFC-5FD6038A3C2B' => 'KM_PER_SECOND',
    //                 '570DBFD9-D797-4DB2-B6FD-4C805F5ECE79' => 'KM',
    //                 'AD2E685B-269D-41E7-9271-BC21AC7B97F8' => 'KNOT',
    //                 '92BBD7E0-B2D6-4900-8FF6-BCB1FA214553' => 'POUND',
    //                 '1A5EC807-9BC4-44C0-BE54-0BD8D9D54668' => 'LITRE',
    //                 '5D015C26-B086-462A-87F3-0E2AE9B9AC26' => 'MINUTE',
    //                 'F72292FB-39A0-4A87-B0C0-5F3CBA059A14' => 'MILE',
    //                 '5959D052-1B5A-4891-A9B9-048C7C157E71' => 'MILE_PER_GALLON',
    //                 'AEB63586-32EA-463D-A523-C1810020FE58' => 'MILE_PER_HOUR',
    //                 '842EB17D-41AA-46B9-8ED2-1E2A3EE048DF' => 'MILE_PER_KG',
    //                 '5AF9284B-076A-4649-A921-AFB3F879214D' => 'MILE_PER_LITRE',
    //                 '98A0A093-FD49-408D-A104-1B761AEC1597' => 'MILE_PER_MINUTE',
    //                 'E82A3E5A-C7C9-4A04-95A5-3C0142526D72' => 'MILE_PER_SECOND',
    //                 'F37B9D3B-41BA-4C76-8091-56E2299BF4D0' => 'ML',
    //                 'ADDEBEBF-811E-46B0-8775-B4C815C826A2' => 'METER_PER_HOUR',
    //                 'B20CA25C-6576-4F7B-80D1-D79C63BF3240' => 'METER_PER_MINUTE',
    //                 '950008AC-A4E4-4B9C-93B9-6430DB214E95' => 'METER_PER_SECOND',
    //                 'D3CC3994-D03F-4030-B873-EEF3016F9FF5' => 'METER',
    //                 '470BA662-616B-4390-987A-BC5B6837316C' => 'OUNCE',
    //                 'A864F274-FD36-45FA-9B6F-44802107088F' => 'PAIL',
    //                 '87201001-40FC-41EB-A61B-A0F1A41F0079' => 'PAIR',
    //                 '9D0ED076-A501-4AC2-B2CF-1AC07CA5DF55' => 'PIECE',
    //                 'BDBC6A5B-333F-4179-9E35-6B888CD5D26C' => 'PACKAGE',
    //                 '116B8BFE-FD80-438C-87D5-75713046FC64' => 'PALLET',
    //                 'A6F6A952-9A76-42CD-BCC4-2C521FE6924C' => 'POUCH',
    //                 '91087D4B-8A7A-4E02-8331-B84188855CB3' => 'RACK',
    //                 'E80D94F3-E840-48F8-9FF8-8DE8CAA884B3' => 'ROLL',
    //                 '79098F2A-CFED-4493-846B-CEA7EC6EAC1D' => 'SET',
    //                 '7EE18261-872F-4C0F-8781-733D11ED29E6' => 'SHEET',
    //                 '2E4BA940-22A7-47F4-8B6F-A52AA731853F' => 'SPOOL',
    //                 '2E4FDFD0-F689-47E6-854A-D0ECCBE8D3A6' => 'SQ_CM',
    //                 '0483CBDF-C419-4541-88C5-585237CE61CB' => 'SQ_FT',
    //                 '8BCD8D43-B78A-4AFD-86D5-3826634DD8BC' => 'SQ_INCH',
    //                 '38AE8265-425B-4884-84B4-2EA28DE6ED2D' => 'SQ_METER',
    //                 '895AAE5B-A0C9-4AC8-BD4D-29A1DC01D2CD' => 'SQ_YARD',
    //                 'A4F55D9F-5E17-4709-A6B0-5B1B979EDA87' => 'SECOND',
    //                 '45C168B5-C660-4257-AC8D-2EE312EDE78E' => 'STRIP',
    //                 '1C449588-A9C9-440A-8FF1-38E2BBDA77FD' => 'TIN',
    //                 'A1D0F780-4C55-4A31-AC50-63A8BB3FD2FC' => 'TON',
    //                 'FA0E27BD-F8D8-454D-809B-BB702CC6812D' => 'TOTE',
    //                 'A0C15EA3-9F97-46EB-9FC9-E338C812C3B7' => 'TRAY',
    //                 'B6E832A1-6843-4AF4-AD7C-48674295A8EE' => 'UNIT',
    //                 'DED81893-7367-4EE4-A4AC-2A319028EE11' => 'WOODEN_CASE',
    //                 'BD7867D2-1A11-4B64-BFDA-506ECBE529E6' => 'YARD',
    //             ];

    //             foreach ($all_charges as $charge) {
    //                 // Skip if charge lacks required properties
    //                 if (!property_exists($charge, 'ChargeID') || !property_exists($charge, 'Description')) {
    //                     Log::warning('Skipping invalid charge entry from sp_FITExpressChargeList:', [
    //                         'ship_id' => $ship_id,
    //                         'charge_properties' => array_keys((array)$charge)
    //                     ]);
    //                     continue;
    //                 }

    //                 // Determine if charge is manual
    //                 $isManual = (bool) ($charge->IsManual ?? ($charge->ChargeType === 'Manual' ? true : false));

    //                 // Map fields to match expected structure
    //                 $mapped_charge = (object) [
    //                     'Id' => $charge->ChargeID,
    //                     'ChargeCodeId' => $charge->ChargeCodeId ?? null,
    //                     'ChargeName' => $charge->Description,
    //                     'Quantity' => (float) ($charge->Quantity ?? 0),
    //                     'BasedOnId' => $charge->BasedOnId ?? null,
    //                     'EstChargeRate' => (float) ($charge->EstChargeRate ?? 0),
    //                     'EstChargeCurrencyId' => $charge->EstChargeCurrencyId ?? null,
    //                     'EstChargeAmount' => (float) ($charge->EstChargeAmount ?? 0),
    //                     'EstChargeDiscountPerc' => (float) ($charge->EstChargeDiscountPerc ?? 0),
    //                     'EstDiscountAmount' => (float) ($charge->EstDiscountAmount ?? 0),
    //                     'BaseExchRate' => (float) ($charge->BaseExchRate ?? 1),
    //                     'BaseAmount' => (float) ($charge->BaseAmount ?? 0),
    //                     'Remarks' => $charge->Remarks ?? null,
    //                     'PartyName' => $charge->Debtor ?? null,
    //                     'PartyCode' => $charge->DebtorCode ?? null,
    //                     'IsManual' => $isManual,
    //                     'ChgCurr' => $charge->EstCurrencyCode ?? null,
    //                     'BasedOnCode' => $charge->Code ?? 'Unknown',
    //                     'BasedOnUOM' => $isManual && in_array($charge->Code ?? '', ['Shipment', 'Fixed']) ? null : (isset($charge->UOMId) ? ($uomIdMapping[$charge->UOMId] ?? ($charge->UOM ?? '')) : ($charge->UOM ?? '')),
    //                     'IsReimbursed' => (bool) ($charge->IsReimbursed ?? false),
    //                     'IsAccrued' => (bool) ($charge->IsAccrued ?? false),
    //                     'ChargeType' => $charge->ChargeType ?? 'Contract',
    //                 ];

    //                 // Log mapped charge for debugging
    //                 Log::info('Mapped charge from sp_FITExpressChargeList:', [
    //                     'ship_id' => $ship_id,
    //                     'charge_id' => $mapped_charge->Id,
    //                     'charge_name' => $mapped_charge->ChargeName,
    //                     'base_amount' => $mapped_charge->BaseAmount,
    //                     'is_revenue' => $charge->IsRevenue ?? 'not_set',
    //                     'is_manual' => $mapped_charge->IsManual,
    //                     'charge_type' => $mapped_charge->ChargeType,
    //                     'based_on_uom' => $mapped_charge->BasedOnUOM,
    //                     'based_on_code' => $mapped_charge->BasedOnCode,
    //                     'uom_id' => $charge->UOMId ?? 'missing',
    //                     'uom_raw' => $charge->UOM ?? 'missing',
    //                 ]);

    //                 // Map to revenue or cost based on IsRevenue
    //                 if (isset($charge->IsRevenue) && $charge->IsRevenue == 1) {
    //                     $revenue[] = $mapped_charge;
    //                     $revenue_total += $mapped_charge->BaseAmount;
    //                 } else {
    //                     $cost[] = $mapped_charge;
    //                     $cost_total += $mapped_charge->BaseAmount;
    //                 }
    //             }

    //             Log::info('Using sp_FITExpressChargeList - Final totals:', [
    //                 'ship_id' => $ship_id,
    //                 'cost_total' => $cost_total,
    //                 'revenue_total' => $revenue_total,
    //                 'cost_charges' => count($cost),
    //                 'revenue_charges' => count($revenue)
    //             ]);
    //         } else {
    //             // No charges found in sp_FITExpressChargeList, use sp_FITExpressRateCharge (fresh generation)
    //             Log::info('No existing charges found, generating fresh charges using sp_FITExpressRateCharge:', ['ship_id' => $ship_id]);

    //             // Call stored procedure for Cost
    //             Log::info('Calling sp_FITExpressRateCharge for Cost:', ['ship_id' => $ship_id]);
    //             try {
    //                 $cost = DB::select('SET NOCOUNT ON; EXEC [dbo].[sp_FITExpressRateCharge] ?, ?', [
    //                     $ship_id, // @RequestID
    //                     'Cost'    // @RevenueCost
    //                 ]);
    //                 Log::info('sp_FITExpressRateCharge Cost raw result:', ['ship_id' => $ship_id, 'result_count' => count($cost)]);
    //             } catch (\Illuminate\Database\QueryException $e) {
    //                 Log::warning('sp_FITExpressRateCharge failed for Cost (empty result or error):', [
    //                     'ship_id' => $ship_id,
    //                     'error' => $e->getMessage()
    //                 ]);
    //                 // Alert::warning('Billing Issue', 'No cost data available for shipment: ' . $shipmentData[0]->UPSShipmentNo)->persistent(true, true);
    //                 $cost = [];
    //             }

    //             // Check for errors in the result
    //             if (!empty($cost) && isset($cost[0]->Remarks) && str_contains($cost[0]->Remarks, 'Failed')) {
    //                 Log::warning('sp_FITExpressRateCharge failed for Cost:', ['ship_id' => $ship_id, 'remarks' => $cost[0]->Remarks]);
    //                 Alert::warning('Billing Issue', $cost[0]->Remarks)->persistent(true, true);
    //                 $cost = [];
    //             }

    //             // Calculate total cost
    //             $cost_total = empty($cost) ? 0 : array_sum(array_map(function ($c) {
    //                 return (float)($c->BaseAmount ?? 0);
    //             }, $cost));

    //             Log::info('sp_FITExpressRateCharge Cost Output:', ['cost_count' => count($cost), 'cost_total' => $cost_total]);

    //             // Call stored procedure for Revenue
    //             Log::info('Calling sp_FITExpressRateCharge for Revenue:', ['ship_id' => $ship_id]);
    //             try {
    //                 $revenue = DB::select('SET NOCOUNT ON; EXEC [dbo].[sp_FITExpressRateCharge] ?, ?', [
    //                     $ship_id, // @RequestID
    //                     'Revenue' // @RevenueCost
    //                 ]);
    //                 Log::info('sp_FITExpressRateCharge Revenue raw result:', ['ship_id' => $ship_id, 'result_count' => count($revenue)]);
    //             } catch (\Illuminate\Database\QueryException $e) {
    //                 Log::warning('sp_FITExpressRateCharge failed for Revenue (empty result or error):', [
    //                     'ship_id' => $ship_id,
    //                     'error' => $e->getMessage()
    //                 ]);
    //                 // Alert::warning('Billing Issue', 'No revenue data available for shipment: ' . $shipmentData[0]->UPSShipmentNo)->persistent(true, true);
    //                 $revenue = [];
    //             }

    //             // Check for errors in the result
    //             if (!empty($revenue) && isset($revenue[0]->Remarks) && str_contains($revenue[0]->Remarks, 'Failed')) {
    //                 Log::warning('sp_FITExpressRateCharge failed for Revenue:', ['ship_id' => $ship_id, 'remarks' => $revenue[0]->Remarks]);
    //                 Alert::warning('Billing Issue', $revenue[0]->Remarks)->persistent(true, true);
    //                 $revenue = [];
    //             }

    //             // Calculate total revenue
    //             $revenue_total = empty($revenue) ? 0 : array_sum(array_map(function ($c) {
    //                 return (float)($c->BaseAmount ?? 0);
    //             }, $revenue));

    //             Log::info('sp_FITExpressRateCharge Revenue Output:', ['revenue_count' => count($revenue), 'revenue_total' => $revenue_total]);

    //             // Process contract charges from sp_FITExpressRateCharge
    //             if (!empty($cost)) {
    //                 foreach ($cost as &$charge) {
    //                     if (!property_exists($charge, 'Description')) {
    //                         Log::warning('Skipping invalid contract cost charge entry:', [
    //                             'ship_id' => $ship_id,
    //                             'charge_properties' => array_keys((array)$charge)
    //                         ]);
    //                         continue;
    //                     }

    //                     // Convert to object with consistent structure
    //                     $originalCharge = $charge;
    //                     $charge = (object) [
    //                         'Id' => $originalCharge->ChargeID ?? null,
    //                         'ChargeCodeId' => $originalCharge->ChargeCodeId ?? null,
    //                         'ChargeName' => $originalCharge->Description,
    //                         'Quantity' => (float) ($originalCharge->Quantity ?? 0),
    //                         'BasedOnId' => $originalCharge->BasedOnId ?? null,
    //                         'EstChargeRate' => (float) ($originalCharge->EstChargeRate ?? 0),
    //                         'EstChargeCurrencyId' => $originalCharge->EstChargeCurrencyId ?? null,
    //                         'EstChargeAmount' => (float) ($originalCharge->EstChargeAmount ?? 0),
    //                         'EstChargeDiscountPerc' => (float) ($originalCharge->EstChargeDiscountPerc ?? 0),
    //                         'EstDiscountAmount' => (float) ($originalCharge->EstDiscountAmount ?? 0),
    //                         'BaseExchRate' => (float) ($originalCharge->BaseExchRate ?? 1),
    //                         'BaseAmount' => (float) ($originalCharge->BaseAmount ?? 0),
    //                         'Remarks' => $originalCharge->Remarks ?? null,
    //                         'PartyName' => $originalCharge->Debtor ?? null,
    //                         'PartyCode' => $originalCharge->DebtorCode ?? null,
    //                         'IsManual' => false,
    //                         'ChgCurr' => $originalCharge->EstCurrencyCode ?? null,
    //                         'BasedOnCode' => $originalCharge->Code ?? 'Unknown',
    //                         'BasedOnUOM' => in_array($originalCharge->Code ?? '', ['Shipment', 'Fixed']) ? null : ($originalCharge->UOMType ?? ''),
    //                         'IsReimbursed' => false,
    //                         'IsAccrued' => false,
    //                         'ChargeType' => $originalCharge->ChargeType ?? 'Contract',
    //                     ];
    //                 }
    //             }

    //             if (!empty($revenue)) {
    //                 foreach ($revenue as &$charge) {
    //                     if (!property_exists($charge, 'Description')) {
    //                         Log::warning('Skipping invalid contract revenue charge entry:', [
    //                             'ship_id' => $ship_id,
    //                             'charge_properties' => array_keys((array)$charge)
    //                         ]);
    //                         continue;
    //                     }

    //                     // Convert to object with consistent structure
    //                     $originalCharge = $charge;
    //                     $charge = (object) [
    //                         'Id' => $originalCharge->ChargeID ?? null,
    //                         'ChargeCodeId' => $originalCharge->ChargeCodeId ?? null,
    //                         'ChargeName' => $originalCharge->Description,
    //                         'Quantity' => (float) ($originalCharge->Quantity ?? 0),
    //                         'BasedOnId' => $originalCharge->BasedOnId ?? null,
    //                         'EstChargeRate' => (float) ($originalCharge->EstChargeRate ?? 0),
    //                         'EstChargeCurrencyId' => $originalCharge->EstChargeCurrencyId ?? null,
    //                         'EstChargeAmount' => (float) ($originalCharge->EstChargeAmount ?? 0),
    //                         'EstChargeDiscountPerc' => (float) ($originalCharge->EstChargeDiscountPerc ?? 0),
    //                         'EstDiscountAmount' => (float) ($originalCharge->EstDiscountAmount ?? 0),
    //                         'BaseExchRate' => (float) ($originalCharge->BaseExchRate ?? 1),
    //                         'BaseAmount' => (float) ($originalCharge->BaseAmount ?? 0),
    //                         'Remarks' => $originalCharge->Remarks ?? null,
    //                         'PartyName' => $originalCharge->Debtor ?? null,
    //                         'PartyCode' => $originalCharge->DebtorCode ?? null,
    //                         'IsManual' => false,
    //                         'ChgCurr' => $originalCharge->EstCurrencyCode ?? null,
    //                         'BasedOnCode' => $originalCharge->Code ?? 'Unknown',
    //                         'BasedOnUOM' => in_array($originalCharge->Code ?? '', ['Shipment', 'Fixed']) ? null : ($originalCharge->UOMType ?? ''),
    //                         'IsReimbursed' => false,
    //                         'IsAccrued' => false,
    //                         'ChargeType' => $originalCharge->ChargeType ?? 'Contract',
    //                     ];
    //                 }
    //             }
    //         }

    //         // Final validation log
    //         Log::info('Final billing data before view:', [
    //             'ship_id' => $ship_id,
    //             'cost_total' => $cost_total,
    //             'revenue_total' => $revenue_total,
    //             'cost_charges' => count($cost),
    //             'revenue_charges' => count($revenue),
    //             'used_manual_charges_list' => $useManualChargesList
    //         ]);

    //         // Check for zero cost and revenue
    //         if ($cost_total == 0 && $revenue_total == 0) {
    //             Log::warning('Both cost and revenue are 0 for shipment:', ['ship_id' => $ship_id, 'provider' => $shipmentData[0]->ServiceProviderCode ?? 'unknown']);
    //             // Alert::warning('Billing Issue', 'Both Cost and Revenue are not set for shipment: ' . $shipmentData[0]->UPSShipmentNo)->persistent(true, true);
    //         }

    //         // Update the database
    //         $bill_Data = [
    //             'SubmissionStatus' => 'Ready_For_Billing',
    //             'Revenue' => (float) number_format($revenue_total, 2, '.', ''),
    //             'Cost' => (float) number_format($cost_total, 2, '.', ''),
    //             'LastModifiedBy' => Auth::user()->full_name,
    //             'LastModifiedOn' => Carbon::now(),
    //         ];

    //         FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $ship_id)
    //             ->update($bill_Data);

    //         // Return the bill view
    //         return view('scm.bill', compact([
    //             'shipmentData',
    //             'cost',
    //             'revenue',
    //             'cost_total',
    //             'revenue_total',
    //             'manual_charges'
    //         ]));
    //     } catch (\Exception $e) {
    //         Log::error('Error in bill method:', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString(), 'ship_id' => $ship_id]);
    //         return redirect()->to(URL::signedRoute('scm_dashboard'))->with('error', 'Failed to load bill: ' . $e->getMessage());
    //     }
    // }

public function bill($ship_id)
{
    try {
        Log::info('bill function called:', ['ship_id' => $ship_id]);

        // Retrieve shipment data
        $shipmentData = $this->shipmentData($ship_id);

        if (!$shipmentData[0]) {
            Log::warning('Shipment not found:', ['ship_id' => $ship_id]);
            Alert::info('Shipment Information', 'Shipment Information Not Found')->persistent(true, true);
            return redirect()->to(URL::signedRoute('scm_dashboard'))->with('error', 'Shipment Information Not Found');
        }

        // Log shipment details for debugging
        Log::info('Shipment details retrieved:', [
            'ship_id' => $ship_id,
            'shipment_no' => $shipmentData[0]->UPSShipmentNo ?? 'N/A',
            'service_provider' => $shipmentData[0]->ServiceProviderCode ?? 'N/A',
            'service_type' => $shipmentData[0]->ServiceType ?? 'N/A',
            'office_code' => $shipmentData[0]->OfficeCode ?? 'N/A',
        ]);

        // Initialize arrays
        $cost = [];
        $revenue = [];
        $cost_total = 0;
        $revenue_total = 0;
        $manual_charges = [];
        $useManualChargesList = false;

        // First, try to get charges from sp_FITExpressChargeList (all charges including modifications)
        Log::info('Calling sp_FITExpressChargeList first to check for existing charges:', ['ship_id' => $ship_id]);
        try {
            $all_charges = DB::select('SET NOCOUNT ON; EXEC [dbo].[sp_FITExpressChargeList] ?', [$ship_id]);
            Log::info('sp_FITExpressChargeList raw result:', [
                'ship_id' => $ship_id,
                'result_count' => count($all_charges),
                'first_result_keys' => !empty($all_charges) ? array_keys((array)$all_charges[0]) : []
            ]);

            // Check for error objects with empty property name
            if (!empty($all_charges) && is_object($all_charges[0])) {
                // Check all property names for error indicators
                $properties = get_object_vars($all_charges[0]);
                foreach ($properties as $key => $value) {
                    if (empty($key) || $key === '' || strpos($value, 'Error Message') !== false) {
                        Log::error('sp_FITExpressChargeList returned error object:', [
                            'ship_id' => $ship_id,
                            'shipment_no' => $shipmentData[0]->UPSShipmentNo ?? 'N/A',
                            'service_provider' => $shipmentData[0]->ServiceProviderCode ?? 'N/A',
                            'service_type' => $shipmentData[0]->ServiceType ?? 'N/A',
                            'error_property_name' => $key,
                            'error_message' => $value,
                            'all_properties' => $properties
                        ]);

                        $all_charges = [];
                        break;
                    }
                }
            }
        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('sp_FITExpressChargeList query exception:', [
                'ship_id' => $ship_id,
                'shipment_no' => $shipmentData[0]->UPSShipmentNo ?? 'N/A',
                'error_message' => $e->getMessage(),
                'error_code' => $e->getCode(),
            ]);
            $all_charges = [];
        }

        // Check if we have valid charges from sp_FITExpressChargeList
        if (!empty($all_charges)) {
            // Check for error messages
            if (isset($all_charges[0]) && property_exists($all_charges[0], 'ErrorMessage')) {
                Log::info('sp_FITExpressChargeList returned error message:', [
                    'ship_id' => $ship_id,
                    'error_message' => $all_charges[0]->ErrorMessage
                ]);

                if ($all_charges[0]->ErrorMessage === 'No Charges Present for the Shipment ID shared.............') {
                    Log::info('No charges found in sp_FITExpressChargeList, will use sp_FITExpressRateCharge:', ['ship_id' => $ship_id]);
                    $all_charges = [];
                } elseif ($all_charges[0]->ErrorMessage === 'The Shipment ID shared does not exists..................') {
                    Log::warning('Invalid Shipment ID in sp_FITExpressChargeList:', ['ship_id' => $ship_id]);
                    Alert::warning('Billing Issue', 'Invalid Shipment ID')->persistent(true, true);
                    $all_charges = [];
                } else {
                    Log::warning('Unexpected error in sp_FITExpressChargeList:', [
                        'ship_id' => $ship_id,
                        'error' => $all_charges[0]->ErrorMessage
                    ]);
                    $all_charges = [];
                }
            } else {
                // Valid charges found, check if they have required fields
                $validCharges = array_filter($all_charges, function ($charge) {
                    return property_exists($charge, 'ChargeID') &&
                        property_exists($charge, 'Description') &&
                        !empty($charge->ChargeID);
                });

                if (!empty($validCharges)) {
                    $useManualChargesList = true;
                    Log::info('Using sp_FITExpressChargeList data (charges exist):', [
                        'ship_id' => $ship_id,
                        'total_charges' => count($all_charges),
                        'valid_charges' => count($validCharges)
                    ]);
                } else {
                    Log::info('sp_FITExpressChargeList returned data but no valid charges found:', ['ship_id' => $ship_id]);
                    $all_charges = [];
                }
            }
        }

        if ($useManualChargesList && !empty($all_charges)) {
            // Use sp_FITExpressChargeList data - process all charges
            $manual_charges = $all_charges;

            // UOMId → readable UOM mapping (for auto charges or unmapped manual)
            $uomIdMapping = [
                '7A9DBCDB-E905-4099-A883-F8B49917CD01' => 'BAG',
                'B137F30A-BF2C-43B9-8C4E-D05AC225B374' => 'BARREL',
                '6BEE7D65-7C6C-41ED-834C-E506764BACB2' => 'BUNDLE',
                '037E18C8-31F2-460F-9469-23DA9CFFD116' => 'BALE',
                '4320E550-04E2-4E25-95A6-B5A73CE36178' => 'BOX',
                'D3CC3993-D03F-4030-B873-EEF3016F9FF5' => 'CELSIUS',
                'B8EA4A74-95ED-4599-8FC7-CDAFB757EC4A' => 'CAN',
                'E09CBE56-234A-42ED-9848-52955655C0F8' => 'CC',
                'E83B62F1-3CDF-442C-B525-6ECB99363C71' => 'CFT',
                '3A1757F3-9459-4DC5-8FAD-0B29E0D9674D' => 'CIN',
                '245E3A87-AED2-4ADE-9D57-AC54D83191AD' => 'CBM',
                'A17B5E1D-147A-4CAB-907D-A5545F3BF2C3' => 'CUBIC_YARD',
                'A1D0F785-4C55-4A31-AC54-63A8BB3FD2FC' => 'CM',
                'B105E39A-1A37-4CBB-924C-137D75AE5D5D' => 'COIL',
                'A2F77BDE-ACDB-4AD0-811F-86C296FA7E45' => 'CONE',
                '35DD366E-4B75-40A9-A340-B940BC7C4AAA' => 'CRATE',
                '41335D8E-CBCC-4FF1-8270-47BF70DF1759' => 'CARTON',
                '79043F28-D32C-47BC-B385-A9509FBB476B' => 'CARAT',
                '015C0FCA-FF56-4F55-9C0D-5D805C4C305D' => 'CYLINDER',
                '24925A9D-8AF1-486A-BF7A-5B3C0031A48E' => 'DAY',
                '41198517-C502-4033-8FC6-B6AE6FECE737' => 'DOZEN',
                '7F25DF12-BD71-4DC9-8D50-701BC4EC1DE8' => 'DRUM',
                'A1D0F780-4C55-4A31-AC54-63A8BB3FD2FC' => 'FAHRENHEIT',
                'BE7AB1CB-819F-482A-B455-11CF07ECD42B' => 'FIREDRUM',
                '3AFAE74D-ACFF-4D56-BB7D-D133F75535C1' => 'FLEXI_TANK',
                '6B4196AC-0C3C-48B1-9B81-E2D33F8A76CF' => 'FEET',
                '56E989EF-6BA0-4AEF-B927-4A9AE9981050' => 'GALLON',
                'D3CC3993-D03F-4030-B872-EEF3016F9FF5' => 'GRAMs',
                '9D17B71B-5961-47FC-801B-99BFC8E24ADF' => 'HOUR',
                '37BFD06C-323F-42C4-B69F-0F92945BA32D' => 'INCH',
                'A0760724-FB80-44D8-B63D-7F7E07399CB7' => 'KELVIN',
                'EF5BE790-4F82-4F73-8044-963AF5E3F895' => 'KG',
                '4BA521FD-47AA-4506-AC63-52B2CB7B399F' => 'KM_PER_GALLON',
                '04D050B9-1058-4F15-96AE-424524381F18' => 'KM_PER_HOUR',
                'DF5F926D-E69C-4371-BBD4-3AC9D326E16D' => 'KM_PER_KG',
                '8CB41FAB-8DD9-4B4D-AD75-D558B4B26D70' => 'KM_PER_LITRE',
                '0D076E88-360A-46C7-AEFC-5FD6038A3C2B' => 'KM_PER_SECOND',
                '570DBFD9-D797-4DB2-B6FD-4C805F5ECE79' => 'KM',
                'AD2E685B-269D-41E7-9271-BC21AC7B97F8' => 'KNOT',
                '92BBD7E0-B2D6-4900-8FF6-BCB1FA214553' => 'POUND',
                '1A5EC807-9BC4-44C0-BE54-0BD8D9D54668' => 'LITRE',
                '5D015C26-B086-462A-87F3-0E2AE9B9AC26' => 'MINUTE',
                'F72292FB-39A0-4A87-B0C0-5F3CBA059A14' => 'MILE',
                '5959D052-1B5A-4891-A9B9-048C7C157E71' => 'MILE_PER_GALLON',
                'AEB63586-32EA-463D-A523-C1810020FE58' => 'MILE_PER_HOUR',
                '842EB17D-41AA-46B9-8ED2-1E2A3EE048DF' => 'MILE_PER_KG',
                '5AF9284B-076A-4649-A921-AFB3F879214D' => 'MILE_PER_LITRE',
                '98A0A093-FD49-408D-A104-1B761AEC1597' => 'MILE_PER_MINUTE',
                'E82A3E5A-C7C9-4A04-95A5-3C0142526D72' => 'MILE_PER_SECOND',
                'F37B9D3B-41BA-4C76-8091-56E2299BF4D0' => 'ML',
                'ADDEBEBF-811E-46B0-8775-B4C815C826A2' => 'METER_PER_HOUR',
                'B20CA25C-6576-4F7B-80D1-D79C63BF3240' => 'METER_PER_MINUTE',
                '950008AC-A4E4-4B9C-93B9-6430DB214E95' => 'METER_PER_SECOND',
                'D3CC3994-D03F-4030-B873-EEF3016F9FF5' => 'METER',
                '470BA662-616B-4390-987A-BC5B6837316C' => 'OUNCE',
                'A864F274-FD36-45FA-9B6F-44802107088F' => 'PAIL',
                '87201001-40FC-41EB-A61B-A0F1A41F0079' => 'PAIR',
                '9D0ED076-A501-4AC2-B2CF-1AC07CA5DF55' => 'PIECE',
                'BDBC6A5B-333F-4179-9E35-6B888CD5D26C' => 'PACKAGE',
                '116B8BFE-FD80-438C-87D5-75713046FC64' => 'PALLET',
                'A6F6A952-9A76-42CD-BCC4-2C521FE6924C' => 'POUCH',
                '91087D4B-8A7A-4E02-8331-B84188855CB3' => 'RACK',
                'E80D94F3-E840-48F8-9FF8-8DE8CAA884B3' => 'ROLL',
                '79098F2A-CFED-4493-846B-CEA7EC6EAC1D' => 'SET',
                '7EE18261-872F-4C0F-8781-733D11ED29E6' => 'SHEET',
                '2E4BA940-22A7-47F4-8B6F-A52AA731853F' => 'SPOOL',
                '2E4FDFD0-F689-47E6-854A-D0ECCBE8D3A6' => 'SQ_CM',
                '0483CBDF-C419-4541-88C5-585237CE61CB' => 'SQ_FT',
                '8BCD8D43-B78A-4AFD-86D5-3826634DD8BC' => 'SQ_INCH',
                '38AE8265-425B-4884-84B4-2EA28DE6ED2D' => 'SQ_METER',
                '895AAE5B-A0C9-4AC8-BD4D-29A1DC01D2CD' => 'SQ_YARD',
                'A4F55D9F-5E17-4709-A6B0-5B1B979EDA87' => 'SECOND',
                '45C168B5-C660-4257-AC8D-2EE312EDE78E' => 'STRIP',
                '1C449588-A9C9-440A-8FF1-38E2BBDA77FD' => 'TIN',
                'A1D0F780-4C55-4A31-AC50-63A8BB3FD2FC' => 'TON',
                'FA0E27BD-F8D8-454D-809B-BB702CC6812D' => 'TOTE',
                'A0C15EA3-9F97-46EB-9FC9-E338C812C3B7' => 'TRAY',
                'B6E832A1-6843-4AF4-AD7C-48674295A8EE' => 'UNIT',
                'DED81893-7367-4EE4-A4AC-2A319028EE11' => 'WOODEN_CASE',
                'BD7867D2-1A11-4B64-BFDA-506ECBE529E6' => 'YARD',
            ];

            foreach ($all_charges as $charge) {
                // Skip if charge lacks required properties
                if (!property_exists($charge, 'ChargeID') || !property_exists($charge, 'Description')) {
                    Log::warning('Skipping invalid charge entry from sp_FITExpressChargeList:', [
                        'ship_id' => $ship_id,
                        'charge_properties' => array_keys((array)$charge)
                    ]);
                    continue;
                }

                // Determine if charge is manual
                $isManual = (bool) ($charge->IsManual ?? ($charge->ChargeType === 'Manual' ? true : false));

                // Map fields to match expected structure
                $mapped_charge = (object) [
                    'Id' => $charge->ChargeID,
                    'ChargeCodeId' => $charge->ChargeCodeId ?? null,
                    'ChargeName' => $charge->Description,
                    'Quantity' => (float) ($charge->Quantity ?? 0),
                    'BasedOnId' => $charge->BasedOnId ?? null,
                    'EstChargeRate' => (float) ($charge->EstChargeRate ?? 0),
                    'EstChargeCurrencyId' => $charge->EstChargeCurrencyId ?? null,
                    'EstChargeAmount' => (float) ($charge->EstChargeAmount ?? 0),
                    'EstChargeDiscountPerc' => (float) ($charge->EstChargeDiscountPerc ?? 0),
                    'EstDiscountAmount' => (float) ($charge->EstDiscountAmount ?? 0),
                    'BaseExchRate' => (float) ($charge->BaseExchRate ?? 1),
                    'BaseAmount' => (float) ($charge->BaseAmount ?? 0),
                    'Remarks' => $charge->Remarks ?? null,
                    'PartyName' => $charge->Debtor ?? null,
                    'PartyCode' => $charge->DebtorCode ?? null,
                    'IsManual' => $isManual,
                    'ChgCurr' => $charge->EstCurrencyCode ?? null,
                    'BasedOnCode' => $charge->Code ?? 'Unknown',
                    'BasedOnUOM' => $isManual && in_array($charge->Code ?? '', ['Shipment', 'Fixed']) ? null : (isset($charge->UOMId) ? ($uomIdMapping[$charge->UOMId] ?? ($charge->UOM ?? '')) : ($charge->UOM ?? '')),
                    'IsReimbursed' => (bool) ($charge->IsReimbursed ?? false),
                    'IsAccrued' => (bool) ($charge->IsAccrued ?? false),
                    'ChargeType' => $charge->ChargeType ?? 'Contract',
                ];

                // Log mapped charge for debugging
                Log::info('Mapped charge from sp_FITExpressChargeList:', [
                    'ship_id' => $ship_id,
                    'charge_id' => $mapped_charge->Id,
                    'charge_name' => $mapped_charge->ChargeName,
                    'base_amount' => $mapped_charge->BaseAmount,
                    'is_revenue' => $charge->IsRevenue ?? 'not_set',
                    'is_manual' => $mapped_charge->IsManual,
                    'charge_type' => $mapped_charge->ChargeType,
                    'based_on_uom' => $mapped_charge->BasedOnUOM,
                    'based_on_code' => $mapped_charge->BasedOnCode,
                    'uom_id' => $charge->UOMId ?? 'missing',
                    'uom_raw' => $charge->UOM ?? 'missing',
                ]);

                // Map to revenue or cost based on IsRevenue
                if (isset($charge->IsRevenue) && $charge->IsRevenue == 1) {
                    $revenue[] = $mapped_charge;
                    $revenue_total += $mapped_charge->BaseAmount;
                } else {
                    $cost[] = $mapped_charge;
                    $cost_total += $mapped_charge->BaseAmount;
                }
            }

            Log::info('Using sp_FITExpressChargeList - Final totals:', [
                'ship_id' => $ship_id,
                'cost_total' => $cost_total,
                'revenue_total' => $revenue_total,
                'cost_charges' => count($cost),
                'revenue_charges' => count($revenue)
            ]);
        } else {
            // No charges found in sp_FITExpressChargeList, use sp_FITExpressRateCharge (fresh generation)
            Log::info('No existing charges found, generating fresh charges using sp_FITExpressRateCharge:', ['ship_id' => $ship_id]);

            // Log context before calling rate charge SP
            Log::info('Context before calling sp_FITExpressRateCharge:', [
                'ship_id' => $ship_id,
                'shipment_no' => $shipmentData[0]->UPSShipmentNo ?? 'N/A',
                'service_provider_code' => $shipmentData[0]->ServiceProviderCode ?? 'N/A',
                'service_type' => $shipmentData[0]->ServiceType ?? 'N/A',
                'origin_country' => $shipmentData[1]->Country ?? 'N/A',
                'dest_country' => $shipmentData[2]->Country ?? 'N/A',
                'weight_kg' => $shipmentData[0]->TotalChgWeight ?? 0,
                'bill_to_party' => $shipmentData[0]->BillToPartyCode ?? 'N/A',
            ]);

            // Call stored procedure for Cost
            Log::info('Calling sp_FITExpressRateCharge for Cost:', ['ship_id' => $ship_id]);
            try {
                $cost = DB::select('SET NOCOUNT ON; EXEC [dbo].[sp_FITExpressRateCharge] ?, ?', [
                    $ship_id, // @RequestID
                    'Cost'    // @RevenueCost
                ]);
                Log::info('sp_FITExpressRateCharge Cost raw result:', [
                    'ship_id' => $ship_id,
                    'result_count' => count($cost),
                    'first_result_keys' => !empty($cost) ? array_keys((array)$cost[0]) : [],
                    'first_result_sample' => !empty($cost) ? (array)$cost[0] : null
                ]);

                // Check for error objects with empty property name
                if (!empty($cost) && is_object($cost[0])) {
                    $properties = get_object_vars($cost[0]);
                    foreach ($properties as $key => $value) {
                        if (empty($key) || $key === '' || strpos($value, 'Error Message') !== false) {
                            Log::error('sp_FITExpressRateCharge returned error object for Cost:', [
                                'ship_id' => $ship_id,
                                'shipment_no' => $shipmentData[0]->UPSShipmentNo ?? 'N/A',
                                'service_provider' => $shipmentData[0]->ServiceProviderCode ?? 'N/A',
                                'service_type' => $shipmentData[0]->ServiceType ?? 'N/A',
                                'origin_country' => $shipmentData[1]->Country ?? 'N/A',
                                'dest_country' => $shipmentData[2]->Country ?? 'N/A',
                                'error_property_name' => $key,
                                'error_message' => $value,
                                'all_properties' => $properties,
                                'probable_cause' => 'Region mapping missing for service provider or domestic route configuration issue'
                            ]);

                            $cost = [];
                            break;
                        }
                    }
                }
            } catch (\Illuminate\Database\QueryException $e) {
                Log::error('sp_FITExpressRateCharge query exception for Cost:', [
                    'ship_id' => $ship_id,
                    'shipment_no' => $shipmentData[0]->UPSShipmentNo ?? 'N/A',
                    'error_message' => $e->getMessage(),
                    'error_code' => $e->getCode(),
                    'context' => [
                        'service_provider' => $shipmentData[0]->ServiceProviderCode ?? 'N/A',
                        'service_type' => $shipmentData[0]->ServiceType ?? 'N/A',
                        'origin' => $shipmentData[1]->Country ?? 'N/A',
                        'destination' => $shipmentData[2]->Country ?? 'N/A',
                    ]
                ]);
                $cost = [];
            }

            // Check for errors in the result
            if (!empty($cost) && isset($cost[0]->Remarks) && str_contains($cost[0]->Remarks, 'Failed')) {
                Log::error('sp_FITExpressRateCharge failed for Cost (Remarks):', [
                    'ship_id' => $ship_id,
                    'remarks' => $cost[0]->Remarks,
                    'shipment_context' => [
                        'shipment_no' => $shipmentData[0]->UPSShipmentNo ?? 'N/A',
                        'service_provider' => $shipmentData[0]->ServiceProviderCode ?? 'N/A',
                        'service_type' => $shipmentData[0]->ServiceType ?? 'N/A',
                    ]
                ]);
                Alert::warning('Billing Issue', $cost[0]->Remarks)->persistent(true, true);
                $cost = [];
            }

            // Calculate total cost
            $cost_total = empty($cost) ? 0 : array_sum(array_map(function ($c) {
                return (float)($c->BaseAmount ?? 0);
            }, $cost));

            Log::info('sp_FITExpressRateCharge Cost Output:', ['cost_count' => count($cost), 'cost_total' => $cost_total]);

            // Call stored procedure for Revenue
            Log::info('Calling sp_FITExpressRateCharge for Revenue:', ['ship_id' => $ship_id]);
            try {
                $revenue = DB::select('SET NOCOUNT ON; EXEC [dbo].[sp_FITExpressRateCharge] ?, ?', [
                    $ship_id, // @RequestID
                    'Revenue' // @RevenueCost
                ]);
                Log::info('sp_FITExpressRateCharge Revenue raw result:', [
                    'ship_id' => $ship_id,
                    'result_count' => count($revenue),
                    'first_result_keys' => !empty($revenue) ? array_keys((array)$revenue[0]) : [],
                    'first_result_sample' => !empty($revenue) ? (array)$revenue[0] : null
                ]);

                // Check for error objects with empty property name
                if (!empty($revenue) && is_object($revenue[0])) {
                    $properties = get_object_vars($revenue[0]);
                    foreach ($properties as $key => $value) {
                        if (empty($key) || $key === '' || strpos($value, 'Error Message') !== false) {
                            Log::error('sp_FITExpressRateCharge returned error object for Revenue:', [
                                'ship_id' => $ship_id,
                                'shipment_no' => $shipmentData[0]->UPSShipmentNo ?? 'N/A',
                                'service_provider' => $shipmentData[0]->ServiceProviderCode ?? 'N/A',
                                'service_type' => $shipmentData[0]->ServiceType ?? 'N/A',
                                'origin_country' => $shipmentData[1]->Country ?? 'N/A',
                                'dest_country' => $shipmentData[2]->Country ?? 'N/A',
                                'error_property_name' => $key,
                                'error_message' => $value,
                                'all_properties' => $properties,
                                'probable_cause' => 'Region mapping missing for service provider or domestic route configuration issue'
                            ]);

                            $revenue = [];
                            break;
                        }
                    }
                }
            } catch (\Illuminate\Database\QueryException $e) {
                Log::error('sp_FITExpressRateCharge query exception for Revenue:', [
                    'ship_id' => $ship_id,
                    'shipment_no' => $shipmentData[0]->UPSShipmentNo ?? 'N/A',
                    'error_message' => $e->getMessage(),
                    'error_code' => $e->getCode(),
                    'context' => [
                        'service_provider' => $shipmentData[0]->ServiceProviderCode ?? 'N/A',
                        'service_type' => $shipmentData[0]->ServiceType ?? 'N/A',
                        'origin' => $shipmentData[1]->Country ?? 'N/A',
                        'destination' => $shipmentData[2]->Country ?? 'N/A',
                    ]
                ]);
                $revenue = [];
            }

            // Check for errors in the result
            if (!empty($revenue) && isset($revenue[0]->Remarks) && str_contains($revenue[0]->Remarks, 'Failed')) {
                Log::error('sp_FITExpressRateCharge failed for Revenue (Remarks):', [
                    'ship_id' => $ship_id,
                    'remarks' => $revenue[0]->Remarks,
                    'shipment_context' => [
                        'shipment_no' => $shipmentData[0]->UPSShipmentNo ?? 'N/A',
                        'service_provider' => $shipmentData[0]->ServiceProviderCode ?? 'N/A',
                        'service_type' => $shipmentData[0]->ServiceType ?? 'N/A',
                    ]
                ]);
                Alert::warning('Billing Issue', $revenue[0]->Remarks)->persistent(true, true);
                $revenue = [];
            }

            // Calculate total revenue
            $revenue_total = empty($revenue) ? 0 : array_sum(array_map(function ($c) {
                return (float)($c->BaseAmount ?? 0);
            }, $revenue));

            Log::info('sp_FITExpressRateCharge Revenue Output:', ['revenue_count' => count($revenue), 'revenue_total' => $revenue_total]);

            // Process contract charges from sp_FITExpressRateCharge
            if (!empty($cost)) {
                foreach ($cost as &$charge) {
                    if (!property_exists($charge, 'Description')) {
                        Log::warning('Skipping invalid contract cost charge entry:', [
                            'ship_id' => $ship_id,
                            'charge_properties' => array_keys((array)$charge)
                        ]);
                        continue;
                    }

                    // Convert to object with consistent structure
                    $originalCharge = $charge;
                    $charge = (object) [
                        'Id' => $originalCharge->ChargeID ?? null,
                        'ChargeCodeId' => $originalCharge->ChargeCodeId ?? null,
                        'ChargeName' => $originalCharge->Description,
                        'Quantity' => (float) ($originalCharge->Quantity ?? 0),
                        'BasedOnId' => $originalCharge->BasedOnId ?? null,
                        'EstChargeRate' => (float) ($originalCharge->EstChargeRate ?? 0),
                        'EstChargeCurrencyId' => $originalCharge->EstChargeCurrencyId ?? null,
                        'EstChargeAmount' => (float) ($originalCharge->EstChargeAmount ?? 0),
                        'EstChargeDiscountPerc' => (float) ($originalCharge->EstChargeDiscountPerc ?? 0),
                        'EstDiscountAmount' => (float) ($originalCharge->EstDiscountAmount ?? 0),
                        'BaseExchRate' => (float) ($originalCharge->BaseExchRate ?? 1),
                        'BaseAmount' => (float) ($originalCharge->BaseAmount ?? 0),
                        'Remarks' => $originalCharge->Remarks ?? null,
                        'PartyName' => $originalCharge->Debtor ?? null,
                        'PartyCode' => $originalCharge->DebtorCode ?? null,
                        'IsManual' => false,
                        'ChgCurr' => $originalCharge->EstCurrencyCode ?? null,
                        'BasedOnCode' => $originalCharge->Code ?? 'Unknown',
                        'BasedOnUOM' => in_array($originalCharge->Code ?? '', ['Shipment', 'Fixed']) ? null : ($originalCharge->UOMType ?? ''),
                        'IsReimbursed' => false,
                        'IsAccrued' => false,
                        'ChargeType' => $originalCharge->ChargeType ?? 'Contract',
                    ];
                }
            }

            if (!empty($revenue)) {
                foreach ($revenue as &$charge) {
                    if (!property_exists($charge, 'Description')) {
                        Log::warning('Skipping invalid contract revenue charge entry:', [
                            'ship_id' => $ship_id,
                            'charge_properties' => array_keys((array)$charge)
                        ]);
                        continue;
                    }

                    // Convert to object with consistent structure
                    $originalCharge = $charge;
                    $charge = (object) [
                        'Id' => $originalCharge->ChargeID ?? null,
                        'ChargeCodeId' => $originalCharge->ChargeCodeId ?? null,
                        'ChargeName' => $originalCharge->Description,
                        'Quantity' => (float) ($originalCharge->Quantity ?? 0),
                        'BasedOnId' => $originalCharge->BasedOnId ?? null,
                        'EstChargeRate' => (float) ($originalCharge->EstChargeRate ?? 0),
                        'EstChargeCurrencyId' => $originalCharge->EstChargeCurrencyId ?? null,
                        'EstChargeAmount' => (float) ($originalCharge->EstChargeAmount ?? 0),
                        'EstChargeDiscountPerc' => (float) ($originalCharge->EstChargeDiscountPerc ?? 0),
                        'EstDiscountAmount' => (float) ($originalCharge->EstDiscountAmount ?? 0),
                        'BaseExchRate' => (float) ($originalCharge->BaseExchRate ?? 1),
                        'BaseAmount' => (float) ($originalCharge->BaseAmount ?? 0),
                        'Remarks' => $originalCharge->Remarks ?? null,
                        'PartyName' => $originalCharge->Debtor ?? null,
                        'PartyCode' => $originalCharge->DebtorCode ?? null,
                        'IsManual' => false,
                        'ChgCurr' => $originalCharge->EstCurrencyCode ?? null,
                        'BasedOnCode' => $originalCharge->Code ?? 'Unknown',
                        'BasedOnUOM' => in_array($originalCharge->Code ?? '', ['Shipment', 'Fixed']) ? null : ($originalCharge->UOMType ?? ''),
                        'IsReimbursed' => false,
                        'IsAccrued' => false,
                        'ChargeType' => $originalCharge->ChargeType ?? 'Contract',
                    ];
                }
            }
        }

        // Final validation log
        Log::info('Final billing data before view:', [
            'ship_id' => $ship_id,
            'cost_total' => $cost_total,
            'revenue_total' => $revenue_total,
            'cost_charges' => count($cost),
            'revenue_charges' => count($revenue),
            'used_manual_charges_list' => $useManualChargesList
        ]);

        // Check for zero cost and revenue
        if ($cost_total == 0 && $revenue_total == 0) {
            Log::warning('Both cost and revenue are 0 for shipment:', [
                'ship_id' => $ship_id,
                'provider' => $shipmentData[0]->ServiceProviderCode ?? 'unknown',
                'service_type' => $shipmentData[0]->ServiceType ?? 'N/A'
            ]);
        }

        // Update the database
        $bill_Data = [
            'SubmissionStatus' => 'Ready_For_Billing',
            'Revenue' => (float) number_format($revenue_total, 2, '.', ''),
            'Cost' => (float) number_format($cost_total, 2, '.', ''),
            'LastModifiedBy' => Auth::user()->full_name,
            'LastModifiedOn' => Carbon::now(),
        ];

        FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $ship_id)
            ->update($bill_Data);

        // Return the bill view
        return view('scm.bill', compact([
            'shipmentData',
            'cost',
            'revenue',
            'cost_total',
            'revenue_total',
            'manual_charges'
        ]));
    } catch (\Exception $e) {
        Log::error('Error in bill method:', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'ship_id' => $ship_id,
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]);
        return redirect()->to(URL::signedRoute('scm_dashboard'))->with('error', 'Failed to load bill: ' . $e->getMessage());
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
        Log::info('pushSCM called', ['shipment_id' => $shipment_id]);

        $costs = $request->input('cost', []);
        $revenues = $request->input('revenue', []);

        try {
            // Save cost
            $ship_exists = FIT_ExpressChargeSheet::where('ExpressShipmentInfoID', $shipment_id)->exists();
            Log::info('Checked shipment existence', ['shipment_id' => $shipment_id, 'exists' => $ship_exists]);

            if (!$ship_exists) {
                if (!empty($costs)) {
                    foreach ($costs as $key => $cost) {
                        $cost['ExpressShipmentInfoID'] = $shipment_id;
                        $this->save_update_cost_revenue($cost, 'cost');
                        Log::info('Saved cost', ['shipment_id' => $shipment_id, 'cost' => $cost]);
                    }
                }

                if (!empty($revenues)) {
                    foreach ($revenues as $key => $revenue) {
                        $revenue['ExpressShipmentInfoID'] = $shipment_id;
                        $this->save_update_cost_revenue($revenue, 'revenue');
                        Log::info('Saved revenue', ['shipment_id' => $shipment_id, 'revenue' => $revenue]);
                    }
                }
            }

            // Update shipment to ready for billing
            FIT_ExpressSubmissionDetail::where('ExpressShipmentInfoID', $shipment_id)
                ->update([
                    'SubmissionStatus' => 'Ready_For_Billing',
                    'LastModifiedBy' => Auth::user() ? Auth::user()->full_name : 'System',
                    'LastModifiedOn' => Carbon::now(),
                ]);
            Log::info('Updated shipment status to Ready_For_Billing', ['shipment_id' => $shipment_id]);

            $resp = $this->handleSubmit($request, $shipment_id);
            Log::info('handleSubmit response', ['shipment_id' => $shipment_id, 'response' => $resp]);

            return response()->json([
                'status' => $resp['status'],
                'message' => $resp['message'],
                'title' => $resp['title']
            ]);
        } catch (Exception $e) {
            Log::error('Error in pushSCM', [
                'shipment_id' => $shipment_id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'status' => false,
                'message' => 'SCM Integration failed for shipment ' . $shipment_id . ': ' . $e->getMessage(),
                'title' => 'SCM Integration Error'
            ], 500);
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


    public function getChargeCodes(Request $request)
    {
        try {
            $officeCode = $request->query('officeCode', 'UPS');
            $chargeType = $request->query('chargeType');
            $filter = $request->query('filter', '');

            // Validate inputs
            if (empty($officeCode)) {
                return response()->json(['error' => 'Failed - Office Code cannot be blank.'], 400);
            }

            if (empty($chargeType) || !in_array($chargeType, ['Revenue', 'Cost'])) {
                return response()->json(['error' => 'Failed - Charge Type must be Revenue or Cost.'], 400);
            }

            // Execute stored procedure with SET NOCOUNT ON
            $results = DB::connection('sqlsrv')->select('SET NOCOUNT ON; EXEC sp_ChargeCode ?, ?, ?', [
                $officeCode,
                $chargeType,
                $filter
            ]);

            if (empty($results)) {
                return response()->json([]); // 200 OK, but empty array
            }

            $firstRow = (array) $results[0];
            $firstKey = array_key_first($firstRow);

            if (stripos($firstKey, 'Failed') !== false) {
                return response()->json(['error' => $firstRow[$firstKey]], 400);
            }

            $chargeCodes = array_map(function ($item) {
                return [
                    'Id' => $item->Id ?? '',
                    'Code' => $item->Code ?? '',
                    'Name' => $item->Name ?? '',
                    'Curr' => $item->Curr ?? '',
                    'VAT' => $item->VAT ?? ''
                ];
            }, $results);

            return response()->json($chargeCodes);
        } catch (\Exception $e) {
            Log::error('ChargeCode Fetch Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'stack' => $e->getTraceAsString(),
                'sql' => $e->getPrevious() ? $e->getPrevious()->getMessage() : 'No SQL error',
                'query' => "EXEC sp_ChargeCode '$officeCode', '$chargeType', '$filter'"
            ]);

            return response()->json([
                'error' => 'Failed - Error Message = ' . $e->getMessage()
            ], 500);
        }
    }

    public function getLegalEntities(Request $request)
    {
        try {
            $officeCode = $request->query('officeCode', 'KE');
            $chargeType = $request->query('chargeType', '');
            $filter = $request->query('filter', '');

            // Validate inputs
            if (empty($officeCode)) {
                return response()->json(['error' => 'Failed - Office Code cannot be blank.'], 400);
            }

            if (empty($chargeType) || !in_array($chargeType, ['Revenue', 'Cost'])) {
                return response()->json(['error' => 'Failed - Charge Type must be Revenue or Cost.'], 400);
            }

            // Execute stored procedure with SET NOCOUNT ON
            $results = DB::connection('sqlsrv')->select('SET NOCOUNT ON; EXEC [dbo].[sp_LegalEntityList] ?, ?, ?', [
                $officeCode,
                $chargeType,
                $filter
            ]);

            // Log raw results for debugging
            Log::info('sp_LegalEntityList Raw Results:', ['results' => $results]);

            if (empty($results)) {
                return response()->json(['error' => 'No legal entities found.'], 400);
            }

            $firstRow = (array) $results[0];
            $firstKey = array_key_first($firstRow);

            // Check for error message
            if (stripos($firstKey, 'Failed') !== false) {
                return response()->json(['error' => $firstRow[$firstKey]], 400);
            }

            // Structure the successful response
            $entities = array_map(function ($item) {
                return [
                    'Id' => $item->Id ?? '',
                    'Code' => $item->Code ?? '',
                    'Name' => $item->Name ?? ''
                ];
            }, $results);

            return response()->json($entities);
        } catch (\Exception $e) {
            Log::error('LegalEntity Fetch Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'stack' => $e->getTraceAsString(),
                'sql' => $e->getPrevious() ? $e->getPrevious()->getMessage() : 'No SQL error',
                'query' => "EXEC [dbo].[sp_LegalEntityList] '$officeCode', '$chargeType', '$filter'"
            ]);

            return response()->json([
                'error' => 'Failed - Error Message = ' . $e->getMessage()
            ], 500);
        }
    }

    public function getChargecodeBasedOn(Request $request)
    {
        try {
            $officeCode = $request->query('officeCode', 'KE'); // Consistent with other endpoints

            // Validate inputs
            if (empty($officeCode)) {
                return response()->json(['error' => 'Failed - Office Code cannot be blank.'], 400);
            }

            // Query the Cust_ChargecodeBasedOn table
            $results = DB::connection('sqlsrv')->select('
            SELECT Id, Code, Name
            FROM Cust_ChargecodeBasedOn WITH (NOLOCK)
            WHERE IsActive = 1
            ORDER BY Name
        ');

            // Log raw results for debugging
            Log::info('Cust_ChargecodeBasedOn Raw Results:', ['results' => $results]);

            if (empty($results)) {
                return response()->json(['error' => 'No based on options found.'], 400);
            }

            // Structure the response
            $basedOnOptions = array_map(function ($item) {
                return [
                    'Id' => $item->Id ?? '',
                    'Code' => $item->Code ?? '',
                    'Name' => $item->Name ?? ''
                ];
            }, $results);

            return response()->json($basedOnOptions);
        } catch (\Exception $e) {
            Log::error('ChargecodeBasedOn Fetch Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'stack' => $e->getTraceAsString(),
                'sql' => $e->getPrevious() ? $e->getPrevious()->getMessage() : 'No SQL error',
                'query' => 'SELECT Id, Code, Name FROM Cust_ChargecodeBasedOn WHERE IsActive = 1'
            ]);

            return response()->json([
                'error' => 'Failed - Error Message = ' . $e->getMessage()
            ], 500);
        }
    }


    public function getUOMOptions(Request $request)
    {
        Log::info('getUOMOptions called with basedOn: ' . $request->input('basedOn'));

        $request->validate([
            'basedOn' => 'required|string|in:Chargeable,GrossWt,NetWt,VolumeWt,Volume,PerPackage,Quantity,Shipment,ProductCount,CommercialInvoice,AssessableValue,Fixed'
        ]);

        $basedOn = $request->input('basedOn');

        try {
            $results = DB::select("SET NOCOUNT ON; EXEC [dbo].[sp_ChargeBasedOnUOM] @BasedON = ?", [$basedOn]);
            Log::info('sp_ChargeBasedOnUOM results: ', (array) $results);

            // Check for stored procedure error message
            if (!empty($results) && isset($results[0]) && str_contains($results[0]->{'Failed - Error Message = '} ?? '', 'Failed')) {
                Log::error('sp_ChargeBasedOnUOM failed: ' . $results[0]->{'Failed - Error Message = '});
                return response()->json(['error' => $results[0]->{'Failed - Error Message = '}], 400);
            }

            // Map results to desired format, or return empty array if no results
            $uomOptions = empty($results) ? [] : array_map(function ($item) {
                return [
                    'id' => $item->Id,
                    'code' => $item->Code,
                    'name' => $item->Name
                ];
            }, $results);

            return response()->json($uomOptions);
        } catch (\Exception $e) {
            Log::warning('sp_ChargeBasedOnUOM returned no fields for basedOn: ' . $basedOn . '. Returning empty array.');
            // Handle cases where the stored procedure returns no fields (e.g., empty result set)
            return response()->json([]);
        }
    }


    public function getCurrencies(Request $request)
    {
        try {
            $officeId = $request->query('officeId');
            $filter = $request->query('filter', '');

            if (empty($officeId)) {
                return response()->json(['error' => 'Office ID is required'], 400);
            }

            // Validate that officeId is a valid UUID
            if (!preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $officeId)) {
                return response()->json(['error' => 'Invalid Office ID format'], 400);
            }

            // Execute stored procedure with SET NOCOUNT ON
            $query = 'SET NOCOUNT ON; EXEC sp_CurrencyList @OfficeID = ?, @Filter = ?';
            $currencies = DB::connection('sqlsrv')->select($query, [$officeId, $filter]);

            // Log raw results for debugging
            Log::info('sp_CurrencyList Raw Results', [
                'officeId' => $officeId,
                'filter' => $filter,
                'results' => $currencies
            ]);

            // Check for empty result or error message
            if (empty($currencies)) {
                Log::warning('sp_CurrencyList returned no results', [
                    'officeId' => $officeId,
                    'filter' => $filter
                ]);
                return response()->json([], 200); // Return empty array for JavaScript to handle
            }

            // Check for error message in the result
            if (isset($currencies[0]->Err_Message)) {
                Log::error('sp_CurrencyList error', [
                    'officeId' => $officeId,
                    'filter' => $filter,
                    'error' => $currencies[0]->Err_Message
                ]);
                return response()->json(['error' => $currencies[0]->Err_Message], 400);
            }

            // Ensure the result has expected fields
            if (!isset($currencies[0]->CurrencyID) || !isset($currencies[0]->CurrencyCode)) {
                Log::warning('sp_CurrencyList returned unexpected result structure', [
                    'officeId' => $officeId,
                    'filter' => $filter,
                    'results' => $currencies
                ]);
                return response()->json([], 200); // Return empty array for JavaScript to handle
            }

            // Map results to ensure consistent structure
            $formattedCurrencies = array_map(function ($item) {
                return [
                    'CurrencyID' => $item->CurrencyID,
                    'CurrencyCode' => $item->CurrencyCode
                ];
            }, $currencies);

            return response()->json($formattedCurrencies);
        } catch (\Exception $e) {
            Log::error('Currency Fetch Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'stack' => $e->getTraceAsString(),
                'sql' => $e->getPrevious() ? $e->getPrevious()->getMessage() : 'No SQL error',
                'query' => "EXEC .dbo.sp_CurrencyList @OfficeID = '$officeId', @Filter = '$filter'"
            ]);

            return response()->json(['error' => 'Failed to fetch currencies: ' . $e->getMessage()], 500);
        }
    }

    public function getExchangeRate(Request $request)
    {
        try {
            $officeCode = trim(strtoupper($request->query('officeCode')));
            $fromCurrency = trim(strtoupper($request->query('fromCurrency')));

            if (empty($officeCode)) {
                return response()->json(['error' => 'Office Code is required'], 400);
            }

            if (empty($fromCurrency)) {
                return response()->json(['error' => 'From Currency is required'], 400);
            }

            // Log inputs and database for debugging
            Log::info('Calling sp_GetCurrentExchangeRateUsingCode', [
                'officeCode' => $officeCode,
                'fromCurrency' => $fromCurrency,
                'database' => DB::connection('sqlsrv')->getDatabaseName()
            ]);

            // Execute stored procedure with SET NOCOUNT ON
            $query = 'SET NOCOUNT ON; DECLARE @Status VARCHAR(50), @Remark VARCHAR(100), @ExRate DECIMAL(18,5); ' .
                'EXEC dbo.sp_GetCurrentExchangeRateUsingCode ' .
                '@OfficeCode = ?, @FromCurrency = ?, @Status = @Status OUTPUT, @Remark = @Remark OUTPUT, @ExRate = @ExRate OUTPUT; ' .
                'SELECT @Status AS Status, @Remark AS Remark, @ExRate AS ExRate;';

            $result = DB::connection('sqlsrv')->select($query, [
                $officeCode,
                $fromCurrency
            ]);

            // Extract output parameters
            $status = $result[0]->Status ?? null;
            $remark = $result[0]->Remark ?? null;
            $exRate = $result[0]->ExRate ?? null;

            // Log results
            Log::info('sp_GetCurrentExchangeRateUsingCode Results', [
                'officeCode' => $officeCode,
                'fromCurrency' => $fromCurrency,
                'status' => $status,
                'remark' => $remark,
                'exRate' => $exRate,
                'database' => DB::connection('sqlsrv')->getDatabaseName()
            ]);

            if ($exRate === null) {
                Log::warning('No valid exchange rate returned', [
                    'officeCode' => $officeCode,
                    'fromCurrency' => $fromCurrency,
                    'status' => $status,
                    'remark' => $remark
                ]);
                return response()->json([
                    'error' => $remark ?? 'No valid exchange rate found for ' . $fromCurrency
                ], 400);
            }

            return response()->json([
                'status' => $status,
                'remark' => $remark,
                'exRate' => (float) $exRate
            ], 200);
        } catch (\Exception $e) {
            Log::error('Exchange Rate Fetch Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'stack' => $e->getTraceAsString(),
                'sql' => $e->getPrevious() ? $e->getPrevious()->getMessage() : 'No SQL error',
                'query' => "EXEC dbo.sp_GetCurrentExchangeRateUsingCode @OfficeCode = '$officeCode', @FromCurrency = '$fromCurrency'"
            ]);

            return response()->json(['error' => 'Failed to fetch exchange rate: ' . $e->getMessage()], 500);
        }
    }

    // public function addManualCharge(Request $request)
    // {
    //     try {
    //         // Retrieve parameters from the request
    //         $params = $request->only([
    //             'Action',
    //             'ChargeID',
    //             'FitShipmentID',
    //             'PartyCode',
    //             'RevenueOrCost',
    //             'ChargeType', // Add ChargeType to the request parameters
    //             'ChargeCode',
    //             'Quantity',
    //             'Rate',
    //             'AmtInChgCurr',
    //             'AmtInBaseCurr',
    //             'ExChangeRate',
    //             'ChgCurr',
    //             'BasedOnCode',
    //             'BasedOnUOM',
    //             'ChargeRemark',
    //             'UserID'
    //         ]);

    //         // Define validation rules
    //         $rules = [
    //             'Action' => 'required|string|in:Add,Edit,Delete',
    //             'FitShipmentID' => 'required|uuid',
    //             'UserID' => 'required|string|max:500'
    //         ];

    //         if ($params['Action'] === 'Delete') {
    //             $rules['ChargeID'] = 'required|uuid';
    //         } else {
    //             $rules = array_merge($rules, [
    //                 'ChargeID' => 'nullable|uuid',
    //                 'PartyCode' => 'nullable|string|max:50',
    //                 'RevenueOrCost' => 'required|string|in:Revenue,Cost',
    //                 'ChargeType' => 'required|string|in:Contract,Manual', // Add validation for ChargeType
    //                 'ChargeCode' => 'required|string|max:25',
    //                 'Quantity' => 'required|numeric|min:0',
    //                 'Rate' => 'required|numeric|min:0',
    //                 'AmtInChgCurr' => 'required|numeric|min:0',
    //                 'AmtInBaseCurr' => 'required|numeric|min:0',
    //                 'ExChangeRate' => 'required|numeric|min:0',
    //                 'ChgCurr' => 'required|string|max:3',
    //                 'BasedOnCode' => 'required|string|max:50',
    //                 'BasedOnUOM' => 'nullable|string|max:50',
    //                 'ChargeRemark' => 'nullable|string|max:1000'
    //             ]);
    //         }

    //         $validator = Validator::make($params, $rules);

    //         if ($validator->fails()) {
    //             Log::warning('Validation failed for addManualCharge', [
    //                 'errors' => $validator->errors()->toArray(),
    //                 'params' => $params
    //             ]);
    //             return response()->json([
    //                 'Status' => 'Failed',
    //                 'Remark' => $validator->errors()->first()
    //             ], 400);
    //         }

    //         // Fetch OfficeID for logging and validation
    //         $officeId = DB::connection('sqlsrv')
    //             ->selectOne('SELECT OfficeID FROM FIT_ExpressShipmentInfo WHERE Id = ?', [$params['FitShipmentID']])
    //             ?->OfficeID;

    //         if (!$officeId) {
    //             Log::warning('OfficeID not found for FitShipmentID', [
    //                 'FitShipmentID' => $params['FitShipmentID']
    //             ]);
    //             return response()->json([
    //                 'Status' => 'Failed',
    //                 'Remark' => 'Invalid Shipment ID: Office not found.'
    //             ], 400);
    //         }

    //         // Log input parameters
    //         Log::info('sp_FITExpressChargesAddorEdit Input', [
    //             'Action' => $params['Action'],
    //             'ChargeID' => $params['ChargeID'],
    //             'FitShipmentID' => $params['FitShipmentID'],
    //             'OfficeID' => $officeId,
    //             'PartyCode' => $params['PartyCode'] ?? null,
    //             'ChargeType' => $params['ChargeType'] ?? null // Log ChargeType
    //         ]);

    //         // Execute stored procedure
    //         $query = 'SET NOCOUNT ON; DECLARE @Status VARCHAR(10), @Remark VARCHAR(100), @OutChargeID UNIQUEIDENTIFIER; ' .
    //             'EXEC dbo.sp_FITExpressChargesAddorEdit ' .
    //             '@Action = ?, @ChargeID = ?, @FitShipmentID = ?, @PartyCode = ?, @RevenueOrCost = ?, @ChargeType = ?, ' .
    //             '@ChargeCode = ?, @Quantity = ?, @Rate = ?, @AmtInChgCurr = ?, @AmtInBaseCurr = ?, ' .
    //             '@ExChangeRate = ?, @ChgCurr = ?, @BasedOnCode = ?, @BasedOnUOM = ?, ' .
    //             '@ChargeRemark = ?, @UserID = ?, @Status = @Status OUTPUT, @Remark = @Remark OUTPUT, @OutChargeID = @OutChargeID OUTPUT; ' .
    //             'SELECT @Status AS Status, @Remark AS Remark, @OutChargeID AS OutChargeID;';

    //         $result = DB::connection('sqlsrv')->select($query, [
    //             $params['Action'],
    //             $params['ChargeID'] ?? null,
    //             $params['FitShipmentID'],
    //             $params['PartyCode'] ?? null,
    //             $params['RevenueOrCost'] ?? null,
    //             $params['ChargeType'] ?? 'Manual', // Default to 'Manual' if not provided
    //             $params['ChargeCode'] ?? null,
    //             $params['Quantity'] ?? 0,
    //             $params['Rate'] ?? 0,
    //             $params['AmtInChgCurr'] ?? 0,
    //             $params['AmtInBaseCurr'] ?? 0,
    //             $params['ExChangeRate'] ?? 0,
    //             $params['ChgCurr'] ?? null,
    //             $params['BasedOnCode'] ?? null,
    //             $params['BasedOnUOM'] ?? null,
    //             $params['ChargeRemark'] ?? null,
    //             $params['UserID']
    //         ]);

    //         // Extract output parameters
    //         $response = $result[0] ?? (object) ['Status' => 'Failed', 'Remark' => 'No response from stored procedure', 'OutChargeID' => null];

    //         // Log results
    //         Log::info('sp_FITExpressChargesAddorEdit Results', [
    //             'params' => $params,
    //             'status' => $response->Status,
    //             'remark' => $response->Remark,
    //             'outChargeId' => $response->OutChargeID,
    //             'office_id' => $officeId
    //         ]);

    //         return response()->json([
    //             'Status' => $response->Status,
    //             'Remark' => $response->Remark,
    //             'OutChargeID' => $response->OutChargeID,
    //             'OfficeID' => $officeId
    //         ]);
    //     } catch (Exception $e) {
    //         Log::error('sp_FITExpressChargesAddorEdit Error', [
    //             'message' => $e->getMessage(),
    //             'file' => $e->getFile(),
    //             'line' => $e->getLine(),
    //             'stack' => $e->getTraceAsString(),
    //             'sql' => $e->getPrevious() ? $e->getPrevious()->getMessage() : 'No SQL error',
    //             'params' => $params ?? [],
    //             'office_id' => $officeId ?? 'Not found'
    //         ]);

    //         return response()->json([
    //             'Status' => 'Failed',
    //             'Remark' => 'Error executing stored procedure: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    public function addManualCharge(Request $request)
    {
        try {
            // Retrieve parameters from the request
            $params = $request->only([
                'Action',
                'FITExpressChargeID',
                'FitShipmentID',
                'PartyCode',
                'RevenueOrCost',
                'ChargeType',
                'ChargeCode',
                'Quantity',
                'Rate',
                'AmtInChgCurr',
                'AmtInBaseCurr',
                'ExChangeRate',
                'ChgCurr',
                'BasedOnCode',
                'BasedOnUOM',
                'ChargeRemark',
                'UserID'
            ]);

            // Define validation rules
            $rules = [
                'Action' => 'required|string|in:Add,Edit,Delete',
                'FitShipmentID' => 'required|uuid',
                'UserID' => 'required|string|max:500'
            ];

            if ($params['Action'] === 'Edit' || $params['Action'] === 'Delete') {
                $rules['FITExpressChargeID'] = 'required|uuid';
            } elseif ($params['Action'] === 'Add') {
                $params['FITExpressChargeID'] = null; // Force FITExpressChargeID to null for Add
            }

            if ($params['Action'] !== 'Delete') {
                $rules = array_merge($rules, [
                    'PartyCode' => 'nullable|string|max:50',
                    'RevenueOrCost' => 'required|string|in:Revenue,Cost',
                    'ChargeType' => 'required|string|in:Contract,Manual',
                    'ChargeCode' => 'required|string|max:25',
                    'Quantity' => 'required|numeric|min:0',
                    'Rate' => 'required|numeric|min:0',
                    'AmtInChgCurr' => 'required|numeric|min:0',
                    'AmtInBaseCurr' => 'required|numeric|min:0',
                    'ExChangeRate' => 'required|numeric|min:0',
                    'ChgCurr' => 'required|string|max:3',
                    'BasedOnCode' => 'required|string|max:50',
                    'BasedOnUOM' => 'nullable|string|max:50',
                    'ChargeRemark' => 'nullable|string|max:1000'
                ]);
            }

            $validator = Validator::make($params, $rules);

            if ($validator->fails()) {
                Log::warning('Validation failed for addManualCharge', [
                    'errors' => $validator->errors()->toArray(),
                    'params' => $params
                ]);
                return response()->json([
                    'Status' => 'Failed',
                    'Remark' => $validator->errors()->first()
                ], 400);
            }

            // Fetch OfficeID for logging and validation
            $officeId = DB::connection('sqlsrv')
                ->selectOne('SELECT OfficeID FROM FIT_ExpressShipmentInfo WHERE Id = ?', [$params['FitShipmentID']])
                ?->OfficeID;

            if (!$officeId) {
                Log::warning('OfficeID not found for FitShipmentID', [
                    'FitShipmentID' => $params['FitShipmentID']
                ]);
                return response()->json([
                    'Status' => 'Failed',
                    'Remark' => 'Invalid Shipment ID: Office not found.'
                ], 400);
            }

            // Log input parameters
            Log::info('sp_FITExpressChargesAddorEdit Input', [
                'Action' => $params['Action'],
                'FITExpressChargeID' => $params['FITExpressChargeID'],
                'FitShipmentID' => $params['FitShipmentID'],
                'OfficeID' => $officeId,
                'PartyCode' => $params['PartyCode'] ?? null,
                'ChargeType' => $params['ChargeType'] ?? null
            ]);

            // Execute stored procedure
            $query = 'SET NOCOUNT ON; DECLARE @Status VARCHAR(10), @Remark VARCHAR(100), @OutChargeID UNIQUEIDENTIFIER; ' .
                'EXEC dbo.sp_FITExpressChargesAddorEdit ' .
                '@Action = ?, @FITExpressChargeID = ?, @FitShipmentID = ?, @PartyCode = ?, @RevenueOrCost = ?, @ChargeType = ?, ' .
                '@ChargeCode = ?, @Quantity = ?, @Rate = ?, @AmtInChgCurr = ?, @AmtInBaseCurr = ?, ' .
                '@ExChangeRate = ?, @ChgCurr = ?, @BasedOnCode = ?, @BasedOnUOM = ?, ' .
                '@ChargeRemark = ?, @UserID = ?, @Status = @Status OUTPUT, @Remark = @Remark OUTPUT, @OutChargeID = @OutChargeID OUTPUT; ' .
                'SELECT @Status AS Status, @Remark AS Remark, @OutChargeID AS OutChargeID;';

            $result = DB::connection('sqlsrv')->select($query, [
                $params['Action'],
                $params['Action'] === 'Add' ? null : $params['FITExpressChargeID'], // Null for Add, provided value for Edit/Delete
                $params['FitShipmentID'],
                $params['PartyCode'] ?? null,
                $params['RevenueOrCost'] ?? null,
                $params['ChargeType'] ?? 'Manual',
                $params['ChargeCode'] ?? null,
                $params['Quantity'] ?? 0,
                $params['Rate'] ?? 0,
                $params['AmtInChgCurr'] ?? 0,
                $params['AmtInBaseCurr'] ?? 0,
                $params['ExChangeRate'] ?? 0,
                $params['ChgCurr'] ?? null,
                $params['BasedOnCode'] ?? null,
                $params['BasedOnUOM'] ?? null,
                $params['ChargeRemark'] ?? null,
                $params['UserID']
            ]);

            // Extract output parameters
            $response = $result[0] ?? (object) ['Status' => 'Failed', 'Remark' => 'No response from stored procedure', 'OutChargeID' => null];

            // Log results
            Log::info('sp_FITExpressChargesAddorEdit Results', [
                'params' => $params,
                'status' => $response->Status,
                'remark' => $response->Remark,
                'outChargeId' => $response->OutChargeID,
                'office_id' => $officeId
            ]);

            return response()->json([
                'Status' => $response->Status,
                'Remark' => $response->Remark,
                'OutChargeID' => $response->OutChargeID,
                'OfficeID' => $officeId
            ]);
        } catch (Exception $e) {
            Log::error('sp_FITExpressChargesAddorEdit Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'stack' => $e->getTraceAsString(),
                'sql' => $e->getPrevious() ? $e->getPrevious()->getMessage() : 'No SQL error',
                'params' => $params ?? [],
                'office_id' => $officeId ?? 'Not found'
            ]);

            return response()->json([
                'Status' => 'Failed',
                'Remark' => 'Error executing stored procedure: ' . $e->getMessage()
            ], 500);
        }
    }


    public function saveShipmentInfo(Request $request)
    {
        Log::info('saveShipmentInfo Request Data:', $request->all());

        // Define maximum lengths based on database schema
        $maxLengths = [
            'billParty' => 50, // BillTo: VARCHAR(10)
            'billPartyCode' => 20, // BillToPartyCode: VARCHAR(10)
            'officeCode' => 50, // OfficeCode: VARCHAR(50)
        ];

        $validator = Validator::make($request->all(), [
            'billParty' => 'required|string|max:' . $maxLengths['billParty'],
            'billPartyCode' => 'required|string|max:' . $maxLengths['billPartyCode'],
            'officeCode' => 'required|string|max:' . $maxLengths['officeCode'],
            'shipmentId' => 'required|uuid',
            'userId' => 'required|uuid',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'Error',
                'error' => [
                    'code' => 'INVALID_INPUT',
                    'message' => $validator->errors()->first(),
                ]
            ], 400);
        }

        try {
            // Truncate input data to match column lengths
            $billTo = Str::limit($request->billParty, $maxLengths['billParty'], '');
            $billToPartyCode = Str::limit($request->billPartyCode, $maxLengths['billPartyCode'], '');
            $officeCode = Str::limit($request->officeCode, $maxLengths['officeCode'], '');

            // Log warning if truncation occurred
            if (strlen($request->billParty) > $maxLengths['billParty']) {
                Log::warning('BillTo truncated', [
                    'original' => $request->billParty,
                    'truncated' => $billTo,
                    'shipmentId' => $request->shipmentId
                ]);
            }
            if (strlen($request->billPartyCode) > $maxLengths['billPartyCode']) {
                Log::warning('BillToPartyCode truncated', [
                    'original' => $request->billPartyCode,
                    'truncated' => $billToPartyCode,
                    'shipmentId' => $request->shipmentId
                ]);
            }

            $existingRecord = DB::table('FIT_ExpressShipmentInfo')
                ->where('Id', $request->shipmentId)
                ->first();

            if ($existingRecord) {
                DB::table('FIT_ExpressShipmentInfo')
                    ->where('Id', $request->shipmentId)
                    ->update([
                        'BillTo' => $billTo,
                        'BillToPartyCode' => $billToPartyCode,
                        'OfficeCode' => $officeCode,
                        'LastModifiedBy' => Auth::user()->full_name ?? 'System',
                        'LastModifiedOn' => now(),
                    ]);

                $message = 'Billing information updated successfully';
                $statusCode = 200;
            } else {
                DB::table('FIT_ExpressShipmentInfo')->insert([
                    'Id' => $request->shipmentId,
                    'BillTo' => $billTo,
                    'BillToPartyCode' => $billToPartyCode,
                    'OfficeCode' => $officeCode,
                    'CreatedBy' => Auth::user()->full_name ?? 'System',
                    'CreatedOn' => now(),
                    'LastModifiedBy' => Auth::user()->full_name ?? 'System',
                    'LastModifiedOn' => now(),
                ]);

                $message = 'Billing information saved successfully';
                $statusCode = 201;
            }

            return response()->json([
                'status' => 'Success',
                'message' => $message,
                'data' => [
                    'shipmentId' => $request->shipmentId,
                    'billParty' => $billTo,
                    'billPartyCode' => $billToPartyCode,
                    'officeCode' => $officeCode,
                    'userId' => $request->userId,
                ]
            ], $statusCode);
        } catch (\Exception $e) {
            Log::error('Failed to save shipment info: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'status' => 'Error',
                'error' => [
                    'code' => 'DATABASE_ERROR',
                    'message' => 'Failed to save billing information: ' . $e->getMessage(),
                ]
            ], 500);
        }
    }

    public function updateContractCharge(Request $request)
    {
        Log::info('updateContractCharge Request Data:', $request->all());

        // Define maximum lengths based on database schema
        $maxLengths = [
            'partyCode' => 20, // PartyCode: VARCHAR(20)
            'partyName' => 50, // Assuming PartyName or related field has a similar limit
        ];

        $validator = Validator::make($request->all(), [
            'shipmentId' => 'required|uuid',
            'chargeCodeId' => 'required|string', // ChargeCodeId or unique identifier
            'partyCode' => 'required|string|max:' . $maxLengths['partyCode'],
            'partyName' => 'required|string|max:' . $maxLengths['partyName'],
            'userId' => 'required|uuid',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'Error',
                'error' => [
                    'code' => 'INVALID_INPUT',
                    'message' => $validator->errors()->first(),
                ]
            ], 400);
        }

        try {
            // Truncate input data to match column lengths
            $partyCode = Str::limit($request->partyCode, $maxLengths['partyCode'], '');
            $partyName = Str::limit($request->partyName, $maxLengths['partyName'], '');

            // Log warning if truncation occurred
            if (strlen($request->partyCode) > $maxLengths['partyCode']) {
                Log::warning('PartyCode truncated', [
                    'original' => $request->partyCode,
                    'truncated' => $partyCode,
                    'shipmentId' => $request->shipmentId,
                    'chargeCodeId' => $request->chargeCodeId,
                ]);
            }
            if (strlen($request->partyName) > $maxLengths['partyName']) {
                Log::warning('PartyName truncated', [
                    'original' => $request->partyName,
                    'truncated' => $partyName,
                    'shipmentId' => $request->shipmentId,
                    'chargeCodeId' => $request->chargeCodeId,
                ]);
            }

            // Update the specific contract cost charge
            $updatedRows = DB::table('FIT_ExpressCharges')
                ->where('FitShipmentID', $request->shipmentId)
                ->where('ChargeCodeId', $request->chargeCodeId)
                ->where('RevenueOrCost', 'Cost')
                ->where('ChargeType', 'Contract')
                ->update([
                    'PartyCode' => $partyCode,
                    'PartyName' => $partyName, // Update PartyName if stored in the table
                    'LastModifiedBy' => Auth::user()->full_name ?? 'System',
                    'LastModifiedOn' => now(),
                ]);

            if ($updatedRows > 0) {
                return response()->json([
                    'status' => 'Success',
                    'message' => 'Contract cost charge updated successfully',
                    'data' => [
                        'shipmentId' => $request->shipmentId,
                        'chargeCodeId' => $request->chargeCodeId,
                        'partyCode' => $partyCode,
                        'partyName' => $partyName,
                        'userId' => $request->userId,
                    ]
                ], 200);
            } else {
                return response()->json([
                    'status' => 'Error',
                    'error' => [
                        'code' => 'CHARGE_NOT_FOUND',
                        'message' => 'No matching contract cost charge found to update',
                    ]
                ], 404);
            }
        } catch (\Exception $e) {
            Log::error('Failed to update contract charge: ' . $e->getMessage(), [
                'exception' => $e,
                'shipmentId' => $request->shipmentId,
                'chargeCodeId' => $request->chargeCodeId,
            ]);
            return response()->json([
                'status' => 'Error',
                'error' => [
                    'code' => 'DATABASE_ERROR',
                    'message' => 'Failed to update contract charge: ' . $e->getMessage(),
                ]
            ], 500);
        }
    }
}
