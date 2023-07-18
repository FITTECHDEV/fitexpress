<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserProfile;
use Exception;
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
use RealRashid\SweetAlert\Facades\Alert;

class SettingsController extends Controller
{
    function __construct()
    {
        $this->middleware(['IsActive', 'auth']);

    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('settings.dashboard');
    }

    public function usersSettings()
    {

        if (!Auth::User()->can('add-fit-express-user')) {
            Alert::warning('Unauthorised', 'You are not authorised to access this Page !!');
            return redirect()->route('home');
        }

        $userProfiles =  User::join('Cust_UserProfile', 'Cust_User.ID', '=', 'Cust_UserProfile.UserID')
        ->whereNotNull('Cust_UserProfile.UserID')
        ->orderBy('Cust_User.FirstName')
        ->paginate(200);

        $users =
            //  Cache::remember('users', 720, function(){

            User::orderBy('FirstName', 'asc')->get();
        // });
        // Log::info($users);
        // $users = [];

        return view('settings.index', compact('userProfiles', 'users'));


    }

    public function shipmentRates()
    {
        return view('settings.shipmentRates');
    }

    public function getFSCRates($filter = null, $variant = 1)
    {
        $rate = DB::select(
            'SET NOCOUNT ON;
                Declare @ContractType as VarChar(30),
                    @Status as bit = 1
                    Exec [dbo].[sp_FSCRateList]
                @ContractType = ?,
                @Status = ?',
            [$filter, $variant]
        );

        return response()->json([ 'data' => $rate]);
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
            "UserID" => 'required|unique:Cust_UserProfile',
            "Upsaccountno" => 'required',
            "Upsloginid"   => 'required',
            "Upsapiid"   => 'required',
            "Upsshippingaccountno"   => 'required',
            "Upsloginpassword" => 'same:Confirm_Upsloginpassword',
            "Confirm_Upsloginpassword" => '',
            "accountType" => '',
            "isAdmin" => '',
            "createShiment" => '',
            "isManager" => '',
            "cancelShipment" => '',
            ['UserID.unique' => 'User Already Exists']
        ]);

        $username = User::where('Id', $validated['UserID'])->first();

        if (!$username) {
            return response()->json(['status' => true, 'icon' => 'warning', 'title' => 'warning', 'message' => 'User Not Found !']);
        }

        UserProfile::create([
            "Id" => Str::uuid(),
            "UserID" => $validated['UserID'],
            "Username" => $username->full_name,
            "ClientCode" => $validated['Upsaccountno'],
            "AccountType" => $validated['accountType'],
            "UPSLoginID" => Crypt::encryptString($validated['Upsloginid']),
            "UPSPassCode" => Crypt::encryptString($validated['Upsloginpassword']),
            "UPSAPIID" => Crypt::encryptString($validated['Upsapiid']),
            "ShippingAccount" => $validated['Upsshippingaccountno'],
            "IsAdmin" => isset($validated['isAdmin']) ? 1 : 0,
            "CreateShipment" => isset($validated['createShipment']) ? 1 : 0,
            "IsManager" => isset($validated['isManager']) ? 1 : 0,
            "CancelShipment" => isset($validated['cancelShipment']) ? 1 : 0,
            "CreateLocalWaybillno" => isset($validated['createLocalWaybillno']) ? 1 : 0,
            "Status" => 1,
            "CreatedBy" =>  Auth::user()->full_name,
            "CreatedOn" => Carbon::now(),
            "LastModifiedOn" => Carbon::now(),
            "DeletedOn" => null,
        ]);

        return response()->json(['status' => true, 'icon' => 'success', 'title' => 'success', 'message' => 'User Created']);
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
        /**
         * get userprofile
         *
         */
        $fitexpressUser = UserProfile::where('UserID', $id)
            ->select(
                "Id",
                "UserID",
                "Username",
                "ClientCode",
                "AccountType",
                "UPSLoginID",
                "UPSAPIID",
                "ShippingAccount",
                "IsAdmin",
                "CreateShipment",
                "IsManager",
                "CancelShipment",
                "Status",
                "CreateLocalWaybillNo"
            )->first()->toArray();

        $fitexpressUser['UPSLoginID'] = Crypt::decryptString($fitexpressUser['UPSLoginID']);
        $fitexpressUser['UPSAPIID'] = Crypt::decryptString($fitexpressUser['UPSAPIID']);

        return ($fitexpressUser);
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
            "editUpsaccountno" => "required",
            "editUpsshippingaccountno" => "required",
            "editaccountType" => "required",
            "editUpsloginid" => "required",
            "editUpsapiid" => "required",
            "editUpsloginpassword" => "",
            "editConfirm_Upsloginpassword" => "same:editUpsloginpassword",
            "editisAdmin" => "",
            "editisManager" => "",
            "editcancelShipment" => "",
            "editcreateShiment" => "",
            "UpdateUserID" => "",
            "editLocalWaybillno" => "",
        ]);

        $updateData = [
            "ClientCode" => $validated['editUpsaccountno'],
            "AccountType" => $validated['editaccountType'],
            "ShippingAccount" => $validated['editUpsshippingaccountno'],
            "IsAdmin" => isset($validated['editisAdmin']) ? 1 : 0,
            "CreateShipment" => isset($validated['editcreateShiment']) ? 1 : 0,
            "IsManager" => isset($validated['editisManager']) ? 1 : 0,
            "CancelShipment" => isset($validated['editcancelShipment']) ? 1 : 0,
            "CreateLocalWaybillno" => isset($validated['editLocalWaybillno']) ? 1 : 0,
        ];
        // encrypt add ups login id and password
        $updateData['UPSLoginID'] = Crypt::encryptString($validated['editUpsloginid']);
        $updateData['UPSAPIID'] = Crypt::encryptString($validated['editUpsapiid']);

        // update password
        if (!empty($validated['editUpsloginpassword'])) {
            $updateData["UPSPassCode"] = Crypt::encryptString($validated['editUpsloginpassword']);
        }

        try {
            UserProfile::where('UserID', $id)->update($updateData);
        } catch (Exception $th) {

            return response()->json(['status' => false,'icon'=>'warning', 'title'=> 'Something Went Wrong. !!', 'message' => $th->getMessage()]);

        }

        return response()->json(['status' => true, 'icon'=>'success', 'title' => 'Success !!', 'message' => 'Profile Updated!!']);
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
