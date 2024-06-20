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

        $request_all = $request->all();
        $request_all['ClientCode'] = '9W376F';
        $request_all['WeightinKG'] = (float) $request_all['WeightinKG'];

        $shipinfo = new FIT_ExpressShipmentInfo();

        // Economy
        $resp_data = $shipinfo->Get_FITExpressRate($request_all);

        return response()->json($resp_data);
    }

}
