<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use PhpParser\Node\Stmt\TryCatch;

class SettingsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (!Auth::User()->userProfile->isAdmin()) {
            return redirect('/');
        }

        $userProfiles =  User::join('Cust_UserProfile', 'Cust_User.ID', '=', 'Cust_UserProfile.UserID')
                            ->whereNotNull('Cust_UserProfile.UserID')
                            ->orderBy('Cust_User.FirstName')
                            ->paginate(10);

        $users =
        //  Cache::remember('users', 720, function(){
                            
                            User::orderBy('FirstName', 'asc')->get();
        // });
        // Log::info($users);
        // $users = [];


        return view('settings.index',compact('userProfiles', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            "UserID" => 'required',
            "Upsaccountno" => 'required',
            "Upsloginid"   => 'required',
            "Upsapiid"   => 'required',
            "Upsshippingaccountno"   => 'required',
            "Upsloginpassword" => 'same:Confirm_Upsloginpassword',
            "Confirm_Upsloginpassword" => ''
        ]);

        UserProfile::create([
            "Id" => Str::uuid(),
            "UserID" => $validated['UserID'],
            "ClientCode" => $validated['Upsaccountno'],
            "AccountType" => 'Agent',
            "UPSLoginID" => Crypt::encryptString($validated['Upsloginid']),
            "UPSPassCode" => Crypt::encryptString($validated['Upsloginpassword']),
            "UPSAPIID" => Crypt::encryptString($validated['Upsapiid']),
            "ShippingAccount" => $validated['Upsshippingaccountno'],
            "IsAdmin" => 0,
            "Status" => "Active",
            "CreatedBy" =>  Auth::user()->full_name,
            "CreatedOn" => Carbon::now(),
            "LastModifiedOn" => Carbon::now(),
            "DeletedOn" => null,
        ]);

        return response()->json(['status' => true, 'message' => 'User Created']);

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $userProfile = User::where('Id', $id)->with('userProfile')->first()->toArray();
        try {
            $userProfile['user_profile']['UPSLoginID'] = Crypt::decryptString($userProfile['user_profile']['UPSLoginID']);
            $userProfile['user_profile']['UPSPassCode'] = Crypt::decryptString($userProfile['user_profile']['UPSPassCode']);
            $userProfile['user_profile']['UPSAPIID'] = Crypt::decryptString($userProfile['user_profile']['UPSAPIID']);
        } catch (\Throwable $th) {
            throw $th;
        }
        return $userProfile;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {


        $validated = $request->validate([
            'UPSAPIID' =>  'required',
            'UPSLoginID' => 'required',
            'UPSPassCode' => '',
            'UserIDVal' => 'required',
        ]);

        $validated['UserID'] = $validated['UserIDVal'];

        $validated = Arr::except($validated, array('UserIDVal'));

    

        if (!empty($validated['UPSPassCode'])) {
            $validated['UPSPassCode'] = Crypt::encryptString($validated['UPSPassCode']);
        } else {
            $validated = Arr::except($validated, array('UPSPassCode'));
        }

        $validated['UPSLoginID'] = Crypt::encryptString($validated['UPSLoginID']);
        $validated['UPSAPIID'] = Crypt::encryptString($validated['UPSAPIID']);

        UserProfile::where('UserID', $id)->update($validated);

        return response()->json(['success'=>true, 'message' => 'Profile Updated!!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
