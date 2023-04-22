<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\OfficeMapping;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Exception;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use RealRashid\SweetAlert\Facades\Alert;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }


    public function username()
    {
        return 'LoginID';
    }

    /**
     * The user has been authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function authenticated(Request $request, $user)
    {
        // dd($user->getPermissionNames());
        // Authorize
        try{
            if(!$user->hasPermissionTo('FIT-Express-Access')){
                Auth::logout();
                abort(401);
            }
        }catch(Exception $ex){
            app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
            Log::warning('Check Permission Error: ' . $ex->getMessage());
            Auth::logout();
        }


        Session::put('SysCountryCode', $user->OfficeCode);
        $UserofficeMappings = OfficeMapping::where('UserID', $user->ID)->get();
        Session::put('UserOfficeMappings', $UserofficeMappings);
    }

    // protected $username = 'LoginID';

    // protected function validateLogin(Request $request)
    // {
    //     $this->validate($request, [
    //         $this->username() => 'required|string',
    //     ]);
    // }

    // protected function credentials(Request $request)
    // {
    //     return array_merge($request->only($this->username()));
    // }

    // public function login(Request $request)
    // {

    //     $results = DB::select("
    //     Declare @Remark as Varchar(1000), @Status as Varchar(100), @OfficeCode as Varchar(50), @Role as Varchar(50), @UPSAccount as Varchar(50)
    //     EXEC dbo.SP_UserValidation
    //     @LoginID = ?,
    //     @Password = ?,
    //     @Status = @Status OUTPUT,
    //     @Remark = @Remark OUTPUT,
    //     @OfficeCode = @OfficeCode OUTPUT,
    //     @Role = @Role OUTPUT,
    //     @UPSAccount = @UPSAccount OUTPUT
    //     Select   @Status as Status, @Remark as Remark , @OfficeCode as OfficeCode, @Role as Role, @UPSAccount as UPSAccount",
    //         [
    //             $request->LoginID,
    //             $request->password,
    //         ]
    //     );
    //    // login user
    //     $user = User::where('LoginID',$request->LoginID)->first();
    //     // dd($user);
    //     // success status
    //     if ($results[0]->Status === "Sucess") {
    //         // dd(json_encode($results[0]));
    //         // set input session
    //         $request->session()->put('user_profile', $results[0]);
    //         // login user
    //         Auth::login($user);
    //         return redirect()->route('home');
    //     } else {
    //         // return redirect back with errors
    //         return redirect()->back()->withErrors(['LoginID' => $results[0]->Remark]);
    //     }
    // }


}
