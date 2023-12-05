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
            $response['Token'] = $user->APIToken;

        }else if($user){
            $response['Status'] = FALSE;
            $response['Message'] = 'Incorrect Username or Password !';
        }else{
            $response['Status'] = FALSE;
            $response['Message'] = 'Kindly Contact IT Supoort !';
        }

        return response()->json($response);

    }


    public function register(Request $request){
        $this->validate($request,[
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);
        $row = User::create([
           'name'=>$request->name,
           'phone' => $request->password,
           'email'=>$request->email,
           'password'=>bcrypt($request->password)
        ]);
        $success['token'] = $row->createToken('MyApp')-> accessToken;
        return response()->json(['success'=>$success],200);
    }

}
