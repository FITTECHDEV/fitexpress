<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function profile()
    {
        $user = Auth::user();

        // addresses from the account no
        $shipperDetails = app('App\Http\Controllers\ShipmentController')->getShipper($user->userProfile->AccountCode);
        
        return view('user.profile', compact('user'));
    }
}
