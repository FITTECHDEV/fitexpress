<?php

namespace App\Http\Controllers;

use Aramex;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AramexController extends Controller
{

    public function validateShipmentAddress(Request $request)
    {
        $data = $request->all();
        // return response()->json(['status' => 1, 'message' => 'Valid Address'], 202); // accepted

        try {
 // dd($data);
            $response = Aramex::validateAddress($data);

            // dd($response);
            if (property_exists($response, 'error')) {

                return response()->json(['status' => 0, 'message' => $response->errors->Notification->Message], 200);

            } else {
                return response()->json(['status' => 1, 'message' => 'Valid Address'], 202); // accepted
            }


        } catch (Exception $ex) {
            Log::info($ex->getMessage());
            if(isset($response->HasErrors)){
                if (!$response->HasErrors) {
                    return response()->json(['status' => 1, 'message' => 'Valid Address'], 202); // accepted
                }
            }
            return response()->json(['status' => 0, 'message' => 'Please check your inputs and try again.'], 400);
        }
    }

    public function track(Request $request)
    {
        $shipments = [
            $request->ProcessedShipmentID
        ];
        try {

            $data = Aramex::trackShipments($shipments);
            if (!$data->error) {
                dd($data, 'With Error');
            } else {
                dd($data, 'No Error');
            }

        } catch (Exception $ex) {
            Log::warning($ex->getMessage());
        }
    }

    public function getCities($country_code = null)
    {
        if (\request()->ajax()) {
            $country_code = \request()->country_code;
        }

        // if request is empty
        $cities = Aramex::fetchCities($country_code);
        // dd($cities);
        if (isset($cities->error)) {
            return response()->json([str_replace('-',':',trim($cities->errors->Notification->Message))], 200);
        } else if (count($cities->Cities->string) > 0) {
            $response = $cities->Cities->string;
            return response()->json($response, 200);
        } else {
            return response()->json(['No Suggestions'], 200);
        }
    }
}
