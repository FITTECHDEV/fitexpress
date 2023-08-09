<?php

namespace App\Http\Controllers\API\Mobile;

use App\Http\Controllers\Controller;
use App\Models\FIT_ExpressShipmentInfo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AppConfigController extends Controller
{


    public function getConfigs()
    {
        // TODO: Application Authentication

        $app_debug = config('app.debug');

        if ($app_debug) {
            return response()->json([
                "BASE_URL" => "https://fitexpress.freightintime.com/api/mobile",
            ]);
        } else {
            return response()->json([
                "BASE_URL" => "https://fitexpressuat.freightintime.com/api/mobile",
            ]);

        }
    }
}
