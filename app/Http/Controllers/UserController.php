<?php

namespace App\Http\Controllers;

use App\Http\Controllers\ShipmentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
//        dd($upsProfile);
        return view('user.profile', compact('user','upsProfile'));
    }
}
