<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TrackingData;
use Illuminate\Support\Facades\DB;

class TrackingDataController extends Controller
{

    public function getDataByTrackingOrShipmentNo($trackingOrShipmentNo)
    {
        // return $trackingOrShipmentNo;

        $data = TrackingData::where('UPSTrackingNo', $trackingOrShipmentNo)
            ->orWhere('UPSShipmentNo', $trackingOrShipmentNo)
            ->select('Comments', 'ServiceProvider')
            ->get();


        return response()->json($data);
    }

    // public function getResults(Request $request)
    // {

    //     // return $request;
    //     $trackType = $request->input('track_type');
    //     $trackNo = $request->input('trackingNumber');


    //     // Call the table-valued function directly using DB::select
    //     $results = DB::select("
    //         SELECT *
    //         FROM [FITSCM].[dbo].[fn_ShipmentTracking](?, ?)
    //     ", [$trackType, $trackNo]);

    //     // return $results;

    //     return response()->json(['results' => $results]);
    // }

    public function getResults(Request $request, $trackType, $trackNo)
    {
        // Call the table-valued function directly using DB::select
        $results = DB::select("
            SELECT *
            FROM [FITSCM].[dbo].[fn_ShipmentTracking](?, ?)
        ", [$trackType, $trackNo]);

        return response()->json(['results' => $results])
            ->header('Access-Control-Allow-Origin', 'https://freightintime.com');
    }
}
