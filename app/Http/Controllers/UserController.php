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
        $this->middleware(['auth', 'IsActive']);
    }

    public function profile()
    {
        $user = Auth::user();
        return view('user.profile', compact('user'));
    }
}
