<?php

namespace App\Http\Controllers;

use App\Models\FIT_ExpressShipmentInfo;
use App\Models\FIT_ExpressSubmissionDetail;
use Illuminate\Http\Request;
use Datatables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;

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
            ->join('Cust_User AS CU', function ($custUserJoin) {
                $custUserJoin->on('FIT_ExpressShipmentInfo.CreatedBy', '=', 'CU.LoginID');
            })
            // Adding the OfficeCode filter
            ->where('CU.OfficeCode', '=', Auth::user()->OfficeCode)
            ->whereNull('FIT_ExpressShipmentInfo.DeletedOn')
            ->where('FIT_ExpressShipmentInfo.IsDeleted', 0)
            ->where('FIT_ExpressShipmentInfo.IsActive', 1)
            ->whereBetween('FIT_ExpressShipmentInfo.CreatedOn', [now()->subMonths(3), now()])
            ->select([
                'FIT_ExpressShipmentInfo.Id AS Id',
                'UPSTrackingNo as TrackingNo',
                'UPSShipmentNo as ShipmentNo',
                'Filename',
                'ShipmentStatus',
                'FIT_ExpressShipmentInfo.PackageType AS PackageType',
                'ShipmentStatus AS Status',
                'FIT_ExpressShipmentInfo.CreatedOn AS Created_On',
                'FIT_ExpressShipmentInfo.CreatedBy AS Created_By',
                'FIT_ExpressShipmentInfo.LastModifiedOn as LastModifiedOn',
                'SF.CompanyName as Shipper',
                'SF.ShipFromAttentionName as ShipperFromAttentionName',
                'SF.ContactPhoneNoCode as ShipperContactPhoneNoCode',
                'SF.ContactPhoneNo as ShipperContactPhoneNo',
                'SF.Country as From',
                'ST.CompanyName as Consignee',
                'ST.Country as To',
                'ST.ContactPhoneNoCode as ConsigneeContactPhoneNoCode',
                'ST.ContactPhoneNo as ConsigneeContactPhoneNo',
                'PD.ReceiptNo AS ReceiptNo',
                'PD.PaymentMode AS Mode_Of_Pay',
                'PD.RefNo AS Transaction_ID',
                'PD.AmtPaid AS Amount',
                'FIT_ExpressShipmentInfo.TotalChgWeight AS Chg_Weight',
                'FIT_ExpressShipmentInfo.ServiceType AS Service_Type',
                'FIT_ExpressShipmentInfo.ProcessingStatus AS ProcessingStatus',
                'FIT_ExpressShipmentInfo.LastModifiedBy AS LastModified_By',
                'CU.FirstName AS FirstName',
                'CU.LastName AS LastName',
            ]);



        if (!$user->can('view-all-shipment')) {
            $shipments = $shipments->where('FIT_ExpressShipmentInfo.CreatedBy', $user->LoginID);
        }

        return Datatables::of($shipments)
            // ->editColumn('Shipper', function ($row) {
            //     $html = ucwords(strtolower(trim($row->Shipper))) . '<br><small>' . $row->ShipperContactPhoneNoCode . '' . $row->ShipperContactPhoneNo . '</small>';
            //     return $html;
            // })
            ->editColumn('Chg_Weight', function ($row) {
                $html = number_format($row->Chg_Weight, 2);
                return $html;
            })
            ->editColumn('Amount', function ($row) {
                $html = number_format($row->Amount, 2);
                return $html;
            })
            // ->editColumn('Consignee', function ($row) {
            //     $html = ucwords(strtolower(trim($row->Consignee))) . '<br><small>' . $row->ConsigneeContactPhoneNoCode . '' . $row->ConsigneeContactPhoneNo . '</small>';
            //     return $html;
            // })
            ->editColumn('ShipmentNo', function ($row) use ($user) {

                $process = $user->can('process-shipment');
                $url = URL::signedRoute('shipment.show', ['id' => $row->Id, 'process' => $process]);

                $html = '';

                if (!$user->can('view-shipment')) {
                    $html .= $row->ShipmentNo ?? "";
                } else {
                    $html .= '<a href="' . $url . '"?shipmentType="' . $row->Service_Type . '" >' . $row->ShipmentNo ?? "" . '</a>  ';
                }

                if ($user->can('track-shipment') && $row->ProcessingStatus == 'Processed' && $row->Status == 'Submitted' || $row->Status == 'Delivered') {
                    $html .= ($row->Service_Type == 'Export') ? ' <a href="#" id="' . $row->Id . '" class="track ml-2" ><i class="fa fa-map-marker" title="Track" style="font-size:20px"
                aria-hidden="true"></i></a>' : '';
                }

                return $html;
            })
            ->editColumn('TrackingNo', function ($row) {
                $html = $row->TrackingNo;
                return $html;
            })
            ->editColumn('Status', function ($row) use ($user) {
                $html = '';
                $text_color = '';
                $icon = '';
                switch ($row->Status) {
                    case 'Submitted':
                        $text_color = 'success';
                        $icon = 'mdi mdi-check';
                        break;
                    case 'Delivered':
                        $text_color = 'success';
                        $icon = 'mdi mdi-check-circle-outline';
                        break;
                    case ('Pending'):
                        $text_color = 'warning';
                        $icon = 'mdi mdi-information-outline';
                        break;
                    case 'Cancelled':
                        $text_color = 'danger';
                        $icon = 'mdi mdi-information-outline';
                        break;
                    default:
                        $html = $row->Status;
                        break;
                }

                $text = $row->Status;


                if ($user->can('process-shipment') && $row->ProcessingStatus == 'PendingSubmission') {
                    $text_color = 'warning';
                    $text = $row->ProcessingStatus;
                    $icon = 'mdi mdi-information-outline';
                }

                $html = '<span class="text-' . $text_color . '"><i class="' . $icon . '"></i> ' . $text . '</span>';
                $html .= '<br><span class="small text-sm text-muted">' . $row->LastModifiedOn . '</span>';

                return $html;
            })
            ->editColumn('Service_Type', function ($row) {
                $class = '';
                switch ($row->Service_Type) {
                    case 'Export':
                        $class = 'mdi mdi-airplane-takeoff';
                        break;
                    case 'Local':
                        $class = 'mdi mdi-truck-delivery';
                        break;
                    default:
                        $class = '';
                        break;
                }
                return '<i class="' . $class . '"></i> ' . $row->Service_Type;
            })
            ->editColumn('Created_By', function ($row) {
                return $row->FirstName . ' ' . $row->LastName;
            })
            ->addColumn('Functions', function ($shipment) use ($user) {
                // show icon
                $process = $user->can('process-shipment');
                $html = '';

                if ($user->can('view-shipment')) {
                    $url = URL::signedRoute('shipment.show', ['id' => $shipment->Id, 'process' => $process]);
                    $html .= '<a href="' . $url . '" class="text-info h5"><span class="mdi mdi-information" title="View"></span></a>';
                }

                // copy
                if ($user->can('copy-shipment') && ($shipment->ShipmentStatus == 'Submitted' || $shipment->ShipmentStatus == 'Delivered') && ($shipment->ProcessingStatus == 'Submitted')) {
                    $url = URL::signedRoute('shipment.show', ['id' => $shipment->Id, 'process' => $process, 'copy' => true]);
                    $html .= '<a href="' . $url . '" class="text-primary h5" title="Copy" target="_blank"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="17" viewBox="0 0 24 24"><path fill="currentColor" d="M19 21H8V7h11m0-2H8a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2m-3-4H4a2 2 0 0 0-2 2v14h2V3h12V1Z"/></svg></a>';
                }

                // reciept
                if ($user->can('view-shipment-receipt') && ($shipment->ShipmentStatus === 'Submitted' || $shipment->ShipmentStatus === 'Delivered')) {
                    $html .= '<a href="/azure/Receipt/' . $shipment->ReceiptNo . '-Receipt.pdf" class="text-primary h5" target="_blank">
                            <span class="mdi mdi-receipt" title="Receipt"></span></a>';
                }

                // waybill
                if ($user->can('view-sp-waybill') && ($shipment->ShipmentStatus === 'Submitted' || $shipment->ShipmentStatus === 'Delivered') && $shipment->ProcessingStatus == 'Submitted') {
                    $html .= '<a href="/azure/AWB/' . $shipment->TrackingNo . '?&multiple=true" title="SP AWB" target="_blank">
                        <span class="' . (($shipment->ServiceType == "Local") ? "mdi mdi-truck-delivery" : "mdi mdi-airplane-takeoff") . '"></span>
                        </a>';
                }

                return $html;
            })
            ->rawColumns(['Chg_Weight', 'Shipper', 'Consignee', 'ShipmentNo', 'TrackingNo', 'Service_Type', 'Status', 'Functions'])
            ->make(true);
    }

    public function scmData()
    {

        $subDetails = FIT_ExpressSubmissionDetail::select([
            "Id",
            "ExpressShipmentInfoID",
            "FileRespondSend",
            "FileRespondReceived",
            "AddChargeRespond",
            "DocumentRespond",
            "CreatedBy",
            "CreatedOn",
            "LastModifiedBy",
            "LastModifiedOn as TriggeredOn",
            "ReferenceNo",
        ]);
        // ->orderBy('LastModifiedOn', 'desc');
        // @forelse ($subDetails as $subDetail)
        //     <tr>
        //         <td>
        //         <td>
        //             <a target="_blank" href="{{ URL::signedRoute('download-xml', [$subDetail->Id]) }}"
        //                 class="text-sm">XML File <i class="mdi mdi-download"></i>
        //             </a>
        //         </td>
        //         <td>
        //             @if (!str_contains($subDetail->FileRespondReceived, 'Success'))
        //             <span><a href="#" id="errors" code="{{ $subDetail->Id }}" criteria="FileRespondReceived"
        //                     data-toggle="tooltip" title="View">
        //                     <span class="text-danger">Fail</span>
        //                     <i class="mdi mdi-eye"></i>
        //                 </a></span> &nbsp;
        //             <small><a href="/scmIntergration/{{ $subDetail->ExpressShipmentInfoID }}"><i class="fa fa-refresh"
        //                         aria-hidden="true" data-toggle="tooltip" title="Re-Trigger"></i></a></small>
        //             @else
        //             Success
        //             @endif
        //         </td>
        //         <td>
        //             @if (!str_contains($subDetail->AddChargeRespond, 'Revenue & Cost Charges Added
        //             Sucessfully...........') || !str_contains($subDetail->AddChargeRespond, 'Success'))
        //             <a href="#" id="errors" code="{{ $subDetail->Id }}" criteria="AddChargeRespond"
        //                 data-toggle="tooltip" title="View">
        //                 <span class="text-danger">Fail</span>
        //                 <i class="mdi mdi-eye"></i>
        //             </a>
        //             <small><a href='{{ URL::signedRoute('push-charges', [$subDetail->ExpressShipmentInfoID]) }}'><i
        //                         class="fa fa-refresh" aria-hidden="true" data-toggle="tooltip"
        //                         title="Re-Trigger"></i></a></small>
        //             @else
        //             Success
        //             @endif
        //         </td>
        //         <td>
        //             @if (!str_contains($subDetail->DocumentRespond, 'Sucessfully Uploaded') ||
        //             !str_contains($subDetail->DocumentRespond, 'All Documents Sucessfully Uploaded into
        //             SCM...........'))
        //             <a href="#" id="errors" code="{{ $subDetail->Id }}" criteria="DocumentRespond" data-toggle="tooltip"
        //                 title="View">
        //                 <span class="text-danger">Fail</span>
        //                 <i class="mdi mdi-eye"></i>
        //             </a>
        //             <small><a href='{{ URL::signedRoute('push-documents', [$subDetail->ExpressShipmentInfoID]) }}'><i
        //                         class="fa fa-refresh" aria-hidden="true" data-toggle="tooltip"
        //                         title="Re-Trigger"></i></a></small>
        //             @else
        //             Success
        //             @endif
        //         </td>
        //         <td>{{ $subDetail->CreatedOn }}</td>
        //         <td>{{ $subDetail->CreatedBy }}</td>
        //         <td>{{ $subDetail->LastModifiedOn }}</td>
        //     </tr>
        //     @empty
        //     <tr>
        //         <td colspan="5" class="text-center">No Submission Details</td>
        //     </tr>
        //     @endforelse
        return Datatables::of($subDetails)
            ->editColumn('ReferenceNo', function ($row) {
                $html = '<a target="__blank" href="/shipment/' . $row->ExpressShipmentInfoID . '">' . $row->ReferenceNo . '</a>';
                return $html;
            })
            ->addColumn('Functions', function ($row) {

            })
            ->rawColumns(['ReferenceNo', 'Functions'])
            ->make(true);


    }
}
