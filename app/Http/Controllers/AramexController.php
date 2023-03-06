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
        try {

            $response = Aramex::validateAddress($data);


            if (property_exists($response, 'error')) {

                return response()->json(['status' => 0, 'message' => $response->errors->Notification->Message], 200);

            } else {
                return response()->json(['status' => 1, 'message' => 'Valid Address'], 202); // accepted
            }


        } catch (Exception $ex) {
            Log::info($ex->getMessage());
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
            if (!$data->error){
                dd($data, 'With Error');
            }else {
                dd($data, 'No Error');
            }

        } catch (Exception $ex) {
            Log::warning($ex->getMessage());
        }
    }
}
