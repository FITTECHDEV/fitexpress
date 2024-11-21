<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['auth','IsActive']);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('shipment.index');
    }

    public function fetchOffices()
    {
        // $offices = DB::table('Cust_Office')->get();
        $offices = DB::table('Cust_Office')->select('ID', 'Name','Code')->get();

        return response()->json($offices);
    }
}
