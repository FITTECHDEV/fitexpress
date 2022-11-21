<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MpesaController extends Controller
{
    public $lipa_na_mpesa_shortcode;
    public $lipa_na_mpesa_passkey;
    public $lipa_na_mpesa_consumer_key;
    public $lipa_na_mpesa_consumer_secret;
    public $lnmocallback;
    public $base_url;

    public function __construct()
    {
        // $this->lipa_na_mpesa = config('mpesa.lipa_na_mpesa'); //Lipa Na Mpesa online checkout
        $this->lipa_na_mpesa_shortcode = 174379;

        $this->lipa_na_mpesa_passkey = "bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919";

        $this->lipa_na_mpesa_consumer_key = "OtvSGKqvWrAfnK757eMcqgIybzfjLCE0";
        $this->lipa_na_mpesa_consumer_secret = "aGc68kqSzrHbo0rr";

        //$this->lnmocallback = config('mpesa.lnmocallback');
        $this->lnmocallback = 'https://fitexpressuat.freightintime.com/validate';

        //$this->base_url = (config('mpesa.mpesa_env') == 'sandbox') ? config('mpesa.sandbox_base_url') : config('mpesa.production_base_url');
        $this->base_url = 'https://sandbox.safaricom.co.ke';
    }


    /**generate bearer token*/
    private function generateBearerToken()
    {
        //  $string = config('mpesa.consumer_key') .':'.config('mpesa.consumer_secret');
        $string = $this->lipa_na_mpesa_consumer_key . ":" . $this->lipa_na_mpesa_consumer_secret;
        return base64_encode($string);
    }

    /** generate access token */
    private function getAccessToken()
    {
        $bearer_token = $this->generateBearerToken();

        $ch = curl_init($this->base_url . '/oauth/v1/generate?grant_type=client_credentials');

        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Basic ' . $bearer_token]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        $response = curl_exec($ch);
        $info = curl_getinfo($ch);

        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            Log::warning(json_encode($error_msg));
        }

        curl_close($ch);

        $response = json_decode($response);

        if ($info["http_code"] == 200) {
            return $response->access_token;
        } else {
            Log::warning('Problem Generating Access Token');
            return false;
        }
    }

    public function processPayment(Request $request)
    {

        $validated = $request->validate([
            'amount' => '',
            'phone' => '',
        ]);

        $timestamp = (new \DateTime())->format("YmdHis");


        $passwd = base64_encode($this->lipa_na_mpesa_shortcode . $this->lipa_na_mpesa_passkey . $timestamp);

        $data = array(
            'BusinessShortCode' => $this->lipa_na_mpesa_shortcode,
            'Password' => $passwd,
            'Timestamp' => $timestamp,
            'TransactionType' => 'CustomerPayBillOnline',
            //'Amount' => (int)$validated['amount'],
            'Amount' => 1,
            'PartyA' => intval($validated['phone']),
            'PartyB' => $this->lipa_na_mpesa_shortcode,
            'PhoneNumber' => intval($validated['phone']),
            'CallBackURL' => $this->lnmocallback.'?access=erewwerw',
            'AccountReference' => "FreightInTime",
            'TransactionDesc' => "Letter",
        );

        $data = json_encode($data);

        $url = $this->base_url . '/mpesa/stkpush/v1/processrequest';

        $response = $this->submit_request($url, $data);

        return $response;

        // $result = json_decode($response);

        // if (isset($result) && isset($result->CheckoutRequestID)) {

        //     $c_id = $result->CheckoutRequestID;

        //     $lnmQueryResponse = $this->lnmoQuery($c_id);

        //     // if($lnmQueryResponse->ResultCode == 1037){
        //         return response()->json(['stutus' => true, 'message' => $lnmQueryResponse]);
        //     // }

        //     return response()->json(['stutus' => false, 'message' => $lnmQueryResponse]);

        // } else {

        //     return $result;

        // }

        // return response()->json(['status' => false, 'message' => 'Something Went Wrong !!']);
    }

    private function submit_request($url, $data)
    {


        $access_token = $this->getAccessToken();

        if ($access_token != '' || $access_token !== false) {
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_HTTPHEADER, array('Authorization: Bearer ' . $access_token, 'Content-Type: application/json'));

            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

            $response = curl_exec($curl);
            if (curl_errno($curl)) {
                $error_msg = curl_error($curl);
                Log::warning(json_encode($error_msg));
            }
            curl_close($curl);
            return $response;
        } else {
            return false;
        }
    }

    public function lnmoQuery($checkoutRequestID = null)
    {
        $timestamp = date('YmdHis');
        $passwd = base64_encode($this->lipa_na_mpesa_shortcode . $this->lipa_na_mpesa_passkey . $timestamp);

        if ($checkoutRequestID == null || $checkoutRequestID == '') {
            return false;
        }

        $data = array(
            'BusinessShortCode' => $this->lipa_na_mpesa_shortcode,
            'Password' => $passwd,
            'Timestamp' => $timestamp,
            'CheckoutRequestID' => $checkoutRequestID
        );

        $data = json_encode($data);
        $url = $this->base_url . '/mpesa/stkpushquery/v1/query';

        $response = $this->submit_request($url, $data);

        return $response;
    }
}
