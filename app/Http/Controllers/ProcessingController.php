<?php

namespace App\Http\Controllers;

use App\Models\FIT_ExpressShipmentInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RealRashid\SweetAlert\Facades\Alert;

class ProcessingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
         $user = Auth::user();

        if ($user->userProfile() == '') {
            Log::info('Unauthorised Access ', [$user->full_name, $user->EmployeeCode]);
            Alert::warning('Alert', 'UNAUTHORISED !!')->persistent(true, false);
            Auth::logout();
            return redirect('/login');
        }

        $total = FIT_ExpressShipmentInfo::whereNull('DeletedOn')
            ->where('isActive', 1)
            ->where('isDeleted', 0);

        // totals for admins
        if (!$user->userProfile->IsAdmin || !$user->userProfile->IsManager) {
            $total = $total->where('CreatedBy', $user->full_name);
        }

        // $shipments = FIT_ExpressShipmentInfo::where('isActive', 1)
        //     ->where('isDeleted', 0)
        //     ->select('ShipmentStatus', DB::raw('COUNT(ShipmentStatus) AS StatusCount'))
        //     ->groupBy('ShipmentStatus');

        $shipments = FIT_ExpressShipmentInfo::where('isActive', 1)
            ->where('isDeleted', 0)
            ->select('ProcessingStatus', DB::raw('COUNT(ShipmentStatus) AS StatusCount'))
            ->groupBy('ProcessingStatus');


        if (!$user->userProfile->IsAdmin || !$user->userProfile->IsManager) {
            $shipments = $shipments->where('FIT_ExpressShipmentInfo.CreatedBy', $user->full_name);
        }

        $shipments = $shipments->get();
        // dd($shipments);
        $ship = new FIT_ExpressShipmentInfo();
        $shipments = $ship->cleanStats($shipments);

        return view('processing.index', ['total' => $total->count(), 'shipments' => $shipments, 'user' => $user]);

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
        //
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
        //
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
