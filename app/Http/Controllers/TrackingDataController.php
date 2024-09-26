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

    public function getResults(Request $request, $trackType, $trackNo)
    {
        $results = DB::select("
        SELECT *
        FROM [FITSCMUAT].[dbo].[fn_ShipmentTracking](?, ?)
        ORDER BY Seq ASC
    ", [$trackType, $trackNo]);

        return response()->json(['results' => $results]);
    }
}
