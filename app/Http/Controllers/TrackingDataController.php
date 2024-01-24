<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TrackingData;

class TrackingDataController extends Controller
{
    // public function getDataByTrackingOrShipmentNo(Request $request)
    // {
    //     $trackingNo = $request->input('UPSTrackingNo');
    //     $shipmentNo = $request->input('UPSShipmentNo');

    //     $data = TrackingData::when($trackingNo, function ($query) use ($trackingNo) {
    //         return $query->where('UPSTrackingNo', $trackingNo);
    //     })
    //         ->when($shipmentNo, function ($query) use ($shipmentNo) {
    //             return $query->where('UPSShipmentNo', $shipmentNo);
    //         })
    //         ->get();

    //     return response()->json($data);
    // }

    public function getDataByTrackingOrShipmentNo($trackingOrShipmentNo)
    {
        $data = TrackingData::where('UPSTrackingNo', $trackingOrShipmentNo)
            ->orWhere('UPSShipmentNo', $trackingOrShipmentNo)
            ->get(['Comments']);

        return response()->json($data);
    }
}
