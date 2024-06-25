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
        // $ajax_response = [
        //     'Status' =>'true',
        //     'Remark' =>'Great',
        //     'Zone' =>'2343',
        //     'Freight' =>[0.89,45],
        //     'FSC' =>[225, 345],
        //     'INS' =>[45, 67],
        //     'VAT' =>[67, 56],
        //     // 'SurchargeBase' => $resp_data['SurchargeBase'] ?? 0.00,
        //     // 'SurchargeRequired' => $surcharge['surcharge'],
        //     // 'SurchargeType' => $surcharge['type'],
        //     // 'SurchargeRemarks' => $surcharge['remark'],

        // ];
        // return response()->json($ajax_response);
        $request_all = $request->all();

        $request_all['InsuranceRequired'] = $request_all['InsuranceRequired'] == 'false' ? 0 : 1;


        // $data = [
        //     'countryCode' => $request_all['DestCountryCode'],
        //     'zipCode' => $request_all['ZipCode'],
        //     'criteria' => ($request_all['Criteria'] == 'Zipcode') ? 'ZIpCode' : 'City'
        // ];

        // check surcharge if not local
        // $surcharge = [];
        // if ($request_all['ServiceType'] != 'Local') {
        //     $surcharge = $this->checkSurcharge($data);
        // } else {
        //     $surcharge = [
        //         'surcharge' => false,
        //         'type' => '',
        //         'remark' => 'Surcharge Not Applicable.',
        //     ];
        // }

        // remove zipcode and criteria from data
        // unset($request_all['ZipCode'], $request_all['Criteria']);
        $request_all['shipmentID'] = null;
        $request_all['ClientCode'] = '9W376F';
        $request_all['surchargeCheck'] =  0;
        $request_all['surchargeType'] = null;
        $request_all['WeightinKG'] = (float) $request_all['WeightinKG'];

        $shipinfo = new FIT_ExpressShipmentInfo();

        // Economy
        $resp_data = $shipinfo->Get_FITExpressRate($request_all);

        // priority
        $request_all['ServiceClass'] = 'ExpSaver'; // priority
        $resp_data2 = $shipinfo->Get_FITExpressRate($request_all);

        $ajax_response = [
            'Status' => $resp_data['Status'],
            'Remark' => $resp_data['Remark'],
            'Zone' => $resp_data['Zone'],
            'Freight' => [doubleval($resp_data2['Freight']) ?? 0.00, doubleval($resp_data['Freight']) ?? 0.00],
            'FSC' => [doubleval($resp_data2['FSC']) ?? 0.00, doubleval($resp_data['FSC']) ?? 0.00],
            'INS' => [doubleval($resp_data2['INS']) ?? 0.00, doubleval($resp_data['INS']) ?? 0.00],
            'VAT' => [doubleval($resp_data2['VAT']) ?? 0.00, doubleval($resp_data['VAT']) ?? 0.00],
            // 'SurchargeBase' => $resp_data['SurchargeBase'] ?? 0.00,
            // 'SurchargeRequired' => $surcharge['surcharge'],
            // 'SurchargeType' => $surcharge['type'],
            // 'SurchargeRemarks' => $surcharge['remark'],

        ];

        Log::notice(json_encode($ajax_response));
        Log::notice(json_encode($request_all));

        return response()->json($ajax_response);
    }

}
