<?php

namespace App\Http\Controllers;

use App\Models\FIT_ExpressShipmentInfo;
use Illuminate\Http\Request;
use Datatables;
use Illuminate\Support\Facades\Auth;

class DataTablesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function shipmentData()
    {
        $user = Auth::user();

        $shipments = FIT_ExpressShipmentInfo::join('FIT_ExpressPartyDetails AS SF', function ($shipFromJoin) {
            $shipFromJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'SF.ExpressShipmentInfoID');
            $shipFromJoin->where('SF.PartyType', '=', 'shipFrom');
        })
        ->join('FIT_ExpressPartyDetails AS ST', function ($shipToJoin) {
            $shipToJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'ST.ExpressShipmentInfoID');
            $shipToJoin->where('ST.PartyType', '=', 'shipTo');
        })
        ->join('FIT_ExpressPaymentDetails AS PD', function ($paymentDetailsJoin) {
            $paymentDetailsJoin->on('FIT_ExpressShipmentInfo.Id', '=', 'PD.ExpressShipmentInfoID');
        })
        ->whereNull('FIT_ExpressShipmentInfo.DeletedOn')
        ->where('FIT_ExpressShipmentInfo.IsDeleted', 0)
        ->where('FIT_ExpressShipmentInfo.IsActive', 1)
        ->select([
            'FIT_ExpressShipmentInfo.Id AS Id',
            'UPSTrackingNo',
            'UPSShipmentNo',
            'Filename',
            'ShipmentStatus',
            'FIT_ExpressShipmentInfo.PackageType AS PackageType',
            // 'ShipmentStatus',
            'FIT_ExpressShipmentInfo.CreatedOn AS CreatedOn',
            'FIT_ExpressShipmentInfo.CreatedBy AS CreatedBy',
            'FIT_ExpressShipmentInfo.LastModifiedOn as LastModifiedOn',
            'SF.CompanyName as ShipFromCompanyName',
            'SF.ShipFromAttentionName as ShipperFromAttentionName',
            'SF.ContactPhoneNo as ShipperContactPhoneNo',
            'ST.CompanyName as ShipToCompanyName',
            'ST.Country as ShipToCountry',
            'PD.ReceiptNo AS ReceiptNo',
            'PD.PaymentMode AS PaymentMode',
            'PD.RefNo AS RefNo',
            'PD.AmtPaid AS AmtPaid',
            'FIT_ExpressShipmentInfo.TotalChgWeight AS ChgWeight',
            'FIT_ExpressShipmentInfo.ServiceType'
        ]);

    if (!$user->userProfile->IsAdmin || !$user->userProfile->IsManager) {
        $shipments = $shipments->where('FIT_ExpressShipmentInfo.CreatedBy', $user->userProfile->Username);
    }

    $shipments = $shipments->orderBy('FIT_ExpressShipmentInfo.CreatedOn', 'desc')->get();

        return Datatables::of($shipments)
        ->addColumn('functions', function($shipment){
            return '<a href="#edit-'.$shipment->id.'" class="btn btn-xs btn-primary"><i class="glyphicon glyphicon-edit"></i> Edit</a>';
        })->make(true);
    }
}
