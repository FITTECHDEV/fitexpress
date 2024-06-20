<?php

namespace App\Http\Controllers\API\Mobile\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class MobileAuthController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request)
    {
        Log::notice("Mobile Login Api hit");
        // return response()->json($request->all());
        $validated = $request->validate([
            'LoginID' => 'required',
            'Password' => ''
        ]);

        $response = ['Status' => FALSE, 'Message' => '', 'Token' => ''];

        $user = User::where('LoginID', $validated['LoginID'])->first();

        if($user && Hash::check($validated['Password'], $user->password)){
            // authenticate get token
            $response['Status'] = TRUE;
            $response['Message'] = 'Login Success !';
            $response['Token'] = $user->APIToken;
            $response['EmployeeCode'] = $user->EmployeeCode;
            $response['OfficeCode'] = $user->OfficeCode;
            $response['LastName'] = $user->LastName;
            $response['officeID'] = $user->OfficeID;

        }else if($user){
            $response['Status'] = FALSE;
            $response['Message'] = 'Incorrect Username or Password !';
        }else{
            $response['Status'] = FALSE;
            $response['Message'] = 'Kindly Contact IT Supoort !';
        }

        return response()->json($response);

    }

}
