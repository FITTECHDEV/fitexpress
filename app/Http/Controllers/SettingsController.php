<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;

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

        $userProfiles = User::join('Cust_UserProfile', 'Cust_User.ID', '=', 'Cust_UserProfile.UserID')
                        ->whereNotNull('Cust_UserProfile.UserID')
                        ->paginate(10);

                        // dd($userProfiles);

        return view('settings.index',compact('userProfiles'));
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
        //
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
            'UserID' => 'required',
        ]);

        if (!empty($validated['UPSPassCode'])) {
            $validated['UPSPassCode'] = Crypt::encryptString($validated['UPSPassCode']);
        } else {
            $validated = Arr::except($validated, array('UPSPassCode'));
        }

        $validated['UPSLoginID'] = Crypt::encryptString($validated['UPSLoginID']);
        $validated['UPSAPIID'] = Crypt::encryptString($validated['UPSAPIID']);

        UserProfile::where('UserID', $validated['UserID'])->update($validated);

        return response()->json(['ok'=>true]);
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
