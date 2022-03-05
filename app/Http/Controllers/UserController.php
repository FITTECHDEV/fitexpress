<?php

namespace App\Http\Controllers;

use App\Http\Controllers\ShipmentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
    protected $shipmentController;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(ShipmentController $shipmentController)
    {
        $this->shipmentController = $shipmentController;
        $this->middleware('auth');
    }

    public function profile()
    {
        $user = Auth::user();
//    get user UPS profile
        $upsProfile = $this->shipmentController->getShipper($user->userProfile->ClientCode);
       if(count($upsProfile) < 1){
        Alert::info('Your Profile is not set on SCM')->persistent(true, false);
        return redirect()->back();
       }
        return view('user.profile', compact('user','upsProfile'));
    }
}
