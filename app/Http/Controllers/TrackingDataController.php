<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TrackingData;

class TrackingDataController extends Controller
{

    public function getDataByTrackingOrShipmentNo($trackingOrShipmentNo)
    {

        $data = TrackingData::where('UPSTrackingNo', $trackingOrShipmentNo)
            ->orWhere('UPSShipmentNo', $trackingOrShipmentNo)
            ->select('Comments', 'ServiceProvider')
            ->get();


        return response()->json($data);
    }
}
