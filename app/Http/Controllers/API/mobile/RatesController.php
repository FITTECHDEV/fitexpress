<?php

namespace App\Http\Controllers\API\Mobile;

use App\Http\Controllers\Controller;
use App\Models\FIT_ExpressShipmentInfo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class RatesController extends Controller
{


    public function getCharges(Request $request)
    {
        // Get info from App
        $request_all = $request->all();
        $request_all['ClientCode'] = '9W376F';

        $shipinfo = new FIT_ExpressShipmentInfo();

        // Pass Data to SP
        $resp_data = $shipinfo->Get_FITExpressRate($request_all);

        // $resp_data1 = $resp_data[1]->ServiceProviderCode;

        return response()->json($resp_data);
    }

}
