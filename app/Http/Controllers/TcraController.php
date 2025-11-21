<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\FIT_ExpressSubmissionDetail;
use Illuminate\Support\Facades\Log;

class TcraController extends Controller
{
   public function index(Request $request)
{
    try {
        // Get filter parameters
        $statusFilter = $request->input('status', 'all'); // all, pending, submitted, failed
        $shipmentType = $request->input('shipment_type', 'all'); // all, import, export
        $search = $request->input('search', '');
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        // Base query for Tanzania shipments (OfficeCode = 'AR')
        $query = FIT_ExpressSubmissionDetail::query()
            ->join('FIT_ExpressShipmentInfo', 'FIT_ExpressShipmentInfo.Id', '=', 'FIT_ExpressSubmissionDetails.ExpressShipmentInfoID')
            ->select([
                'FIT_ExpressSubmissionDetails.Id',
                'FIT_ExpressSubmissionDetails.ReferenceNo',
                'FIT_ExpressSubmissionDetails.ExpressShipmentInfoID',
                'FIT_ExpressShipmentInfo.ServiceType',
                'FIT_ExpressShipmentInfo.OfficeCode',
                'FIT_ExpressShipmentInfo.UPSShipmentNo',
                'FIT_ExpressShipmentInfo.UPSTrackingNo',
                'FIT_ExpressSubmissionDetails.Shipper',
                'FIT_ExpressSubmissionDetails.Consignee',
                'FIT_ExpressSubmissionDetails.Origin',
                'FIT_ExpressSubmissionDetails.Destination',
                'FIT_ExpressSubmissionDetails.Revenue',
                'FIT_ExpressSubmissionDetails.Cost',
                'FIT_ExpressSubmissionDetails.SubmissionStatus',
                'FIT_ExpressShipmentInfo.TotalPackages as Pieces',
                'FIT_ExpressShipmentInfo.TotalChgWeight as Weight',
                'FIT_ExpressSubmissionDetails.CreatedOn',
                'FIT_ExpressSubmissionDetails.LastModifiedOn',
                // TCRA specific fields (these will be NULL for now until you add them to DB)
                DB::raw('NULL as TCRAJson'),
                DB::raw('NULL as TCRASubmittedOn'),
                DB::raw('NULL as TCRASubmittedBy'),
                DB::raw('NULL as TCRAStatus'),
                DB::raw('NULL as TCRAResponseJson'),
                DB::raw('NULL as TCRAResponseRemark'),
                DB::raw('NULL as TCRAReceiptNo'),
            ])
            ->where('FIT_ExpressShipmentInfo.OfficeCode', 'AR') // Tanzania office only
            ->whereNull('FIT_ExpressSubmissionDetails.DeletedOn');

        // Apply date filter ONLY if dates are provided
        if (!empty($dateFrom) && !empty($dateTo)) {
            $query->whereBetween('FIT_ExpressSubmissionDetails.CreatedOn', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);
        } elseif (!empty($dateFrom)) {
            $query->where('FIT_ExpressSubmissionDetails.CreatedOn', '>=', $dateFrom . ' 00:00:00');
        } elseif (!empty($dateTo)) {
            $query->where('FIT_ExpressSubmissionDetails.CreatedOn', '<=', $dateTo . ' 23:59:59');
        }

        // Filter by TCRA status (for now all will be 'Pending' since columns don't exist yet)
        // When you add the columns, uncomment this:
        // if ($statusFilter !== 'all') {
        //     $query->where('FIT_ExpressSubmissionDetails.TCRAStatus', ucfirst($statusFilter));
        // }

        // Filter by shipment type (Import/Export)
        if ($shipmentType !== 'all') {
            $query->where('FIT_ExpressShipmentInfo.ServiceType', $shipmentType);
        }

        // Search functionality
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('FIT_ExpressSubmissionDetails.ReferenceNo', 'LIKE', "%{$search}%")
                  ->orWhere('FIT_ExpressShipmentInfo.UPSShipmentNo', 'LIKE', "%{$search}%")
                  ->orWhere('FIT_ExpressShipmentInfo.UPSTrackingNo', 'LIKE', "%{$search}%")
                  ->orWhere('FIT_ExpressSubmissionDetails.Shipper', 'LIKE', "%{$search}%")
                  ->orWhere('FIT_ExpressSubmissionDetails.Consignee', 'LIKE', "%{$search}%");
            });
        }

        // Get paginated results
        $shipments = $query->orderBy('FIT_ExpressSubmissionDetails.CreatedOn', 'desc')
                          ->paginate(50); // Increased to 50 per page

        // Transform data to match view expectations
        $shipments->getCollection()->transform(function($shipment) {
            // Map your database fields to the view's expected field names
            $shipment->ShipmentID = $shipment->ReferenceNo;
            $shipment->MasterAirwayBill = $shipment->UPSShipmentNo ?? $shipment->ReferenceNo;
            $shipment->HouseAirwayBill = $shipment->UPSTrackingNo ?? '-';
            $shipment->ShipmentType = $shipment->ServiceType;
            $shipment->CustomerName = $shipment->Shipper;
            $shipment->ShipmentDate = $shipment->CreatedOn;

            // Set TCRA Status (default to Pending until columns are added)
            $shipment->TCRAStatus = $shipment->TCRAStatus ?? 'Pending';

            return $shipment;
        });

        // Get statistics (without date filter to show all AR shipments)
        $stats = $this->getStatistics($dateFrom, $dateTo);

        return view('tcra.index', compact('shipments', 'stats', 'statusFilter', 'shipmentType', 'search', 'dateFrom', 'dateTo'));

    } catch (\Exception $e) {
        Log::error('TCRA Dashboard Error: ' . $e->getMessage());
        Log::error($e->getTraceAsString());
        return back()->with('error', 'Error loading TCRA dashboard: ' . $e->getMessage());
    }
}
    public function submit(Request $request, $shipmentId)
    {
        try {
            // Find the shipment
            $shipment = FIT_ExpressSubmissionDetail::query()
                ->join('FIT_ExpressShipmentInfo', 'FIT_ExpressShipmentInfo.Id', '=', 'FIT_ExpressSubmissionDetails.ExpressShipmentInfoID')
                ->where('FIT_ExpressSubmissionDetails.ReferenceNo', $shipmentId)
                ->orWhere('FIT_ExpressSubmissionDetails.Id', $shipmentId)
                ->select([
                    'FIT_ExpressSubmissionDetails.*',
                    'FIT_ExpressShipmentInfo.ServiceType',
                    'FIT_ExpressShipmentInfo.UPSShipmentNo',
                    'FIT_ExpressShipmentInfo.TotalChgWeight as Weight',
                    'FIT_ExpressShipmentInfo.TotalPackages as Pieces',
                ])
                ->first();

            if (!$shipment) {
                return response()->json(['success' => false, 'message' => 'Shipment not found'], 404);
            }

            // Generate JSON for submission
            $tcraJson = $this->generateTCRAJson($shipment);

            // Simulate TCRA API submission (replace with actual API call later)
            $response = $this->submitToTCRA($tcraJson, $shipment);

            // TODO: Update database with TCRA response once columns are added
            // FIT_ExpressSubmissionDetail::where('Id', $shipment->Id)->update([
            //     'TCRAJson' => $tcraJson,
            //     'TCRASubmittedOn' => now(),
            //     'TCRASubmittedBy' => Auth::user()->name ?? 'System',
            //     'TCRAStatus' => $response['status'],
            //     'TCRAResponseJson' => $response['responseJson'],
            //     'TCRAResponseRemark' => $response['message'],
            //     'TCRAReceiptNo' => $response['receiptNo'] ?? null,
            // ]);

            // Log the submission
            Log::info('TCRA Submission', [
                'ShipmentID' => $shipmentId,
                'Status' => $response['status'],
                'Message' => $response['message'],
                'ReceiptNo' => $response['receiptNo'] ?? null,
                'JSON' => $tcraJson
            ]);

            return response()->json([
                'success' => $response['status'] === 'submitted',
                'message' => $response['message'],
                'receiptNo' => $response['receiptNo'] ?? null,
                'submittedOn' => $response['submittedOn'] ?? null
            ]);

        } catch (\Exception $e) {
            Log::error('TCRA Submission Error: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Error submitting to TCRA: ' . $e->getMessage()
            ], 500);
        }
    }

    public function viewJson($shipmentId)
    {
        try {
            $shipment = FIT_ExpressSubmissionDetail::query()
                ->join('FIT_ExpressShipmentInfo', 'FIT_ExpressShipmentInfo.Id', '=', 'FIT_ExpressSubmissionDetails.ExpressShipmentInfoID')
                ->where('FIT_ExpressSubmissionDetails.ReferenceNo', $shipmentId)
                ->orWhere('FIT_ExpressSubmissionDetails.Id', $shipmentId)
                ->select([
                    'FIT_ExpressSubmissionDetails.*',
                    'FIT_ExpressShipmentInfo.ServiceType',
                    'FIT_ExpressShipmentInfo.UPSShipmentNo',
                    'FIT_ExpressShipmentInfo.TotalChgWeight as Weight',
                    'FIT_ExpressShipmentInfo.TotalPackages as Pieces',
                ])
                ->first();

            if (!$shipment) {
                return response()->json(['error' => 'Shipment not found'], 404);
            }

            // Generate the JSON that would be submitted
            $jsonString = $this->generateTCRAJson($shipment);
            $json = json_decode($jsonString, true);

            return response()->json([
                'shipmentId' => $shipmentId,
                'json' => $json,
                'formatted' => json_encode($json, JSON_PRETTY_PRINT)
            ]);

        } catch (\Exception $e) {
            Log::error('View JSON Error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function viewResponse($shipmentId)
    {
        try {
            $shipment = FIT_ExpressSubmissionDetail::query()
                ->where('ReferenceNo', $shipmentId)
                ->orWhere('Id', $shipmentId)
                ->first();

            if (!$shipment) {
                return response()->json(['error' => 'Shipment not found'], 404);
            }

            // TODO: Once TCRA columns are added, fetch from database
            // For now, return mock data
            $json = json_decode($shipment->TCRAResponseJson ?? '{"status":"pending","message":"Not yet submitted"}', true);

            return response()->json([
                'shipmentId' => $shipmentId,
                'status' => $shipment->TCRAStatus ?? 'Pending',
                'remark' => $shipment->TCRAResponseRemark ?? 'Not yet submitted',
                'receiptNo' => $shipment->TCRAReceiptNo ?? null,
                'submittedOn' => $shipment->TCRASubmittedOn ?? null,
                'json' => $json,
                'formatted' => json_encode($json, JSON_PRETTY_PRINT)
            ]);

        } catch (\Exception $e) {
            Log::error('View Response Error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

private function getStatistics($dateFrom = null, $dateTo = null)
{
    try {
        // For total, always use last 3 months
        $threeMonthsAgo = now()->subMonths(3)->startOfDay();
        $today = now()->endOfDay();

        // Total count - last 3 months only
        $total = FIT_ExpressSubmissionDetail::query()
            ->join('FIT_ExpressShipmentInfo', 'FIT_ExpressShipmentInfo.Id', '=', 'FIT_ExpressSubmissionDetails.ExpressShipmentInfoID')
            ->where('FIT_ExpressShipmentInfo.OfficeCode', 'AR')
            ->whereNull('FIT_ExpressSubmissionDetails.DeletedOn')
            ->whereBetween('FIT_ExpressSubmissionDetails.CreatedOn', [$threeMonthsAgo, $today])
            ->count();

        // Base query for other stats (uses filter dates if provided, otherwise all)
        $baseQuery = FIT_ExpressSubmissionDetail::query()
            ->join('FIT_ExpressShipmentInfo', 'FIT_ExpressShipmentInfo.Id', '=', 'FIT_ExpressSubmissionDetails.ExpressShipmentInfoID')
            ->where('FIT_ExpressShipmentInfo.OfficeCode', 'AR')
            ->whereNull('FIT_ExpressSubmissionDetails.DeletedOn');

        // Apply date filter for pending, submitted, failed if dates provided
        if (!empty($dateFrom) && !empty($dateTo)) {
            $baseQuery->whereBetween('FIT_ExpressSubmissionDetails.CreatedOn', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);
        } elseif (!empty($dateFrom)) {
            $baseQuery->where('FIT_ExpressSubmissionDetails.CreatedOn', '>=', $dateFrom . ' 00:00:00');
        } elseif (!empty($dateTo)) {
            $baseQuery->where('FIT_ExpressSubmissionDetails.CreatedOn', '<=', $dateTo . ' 23:59:59');
        }

        $pending = (clone $baseQuery)->count(); // All are pending for now
        $submitted = 0; // TODO: Update when TCRAStatus column is added
        $failed = 0; // TODO: Update when TCRAStatus column is added

        $imports = (clone $baseQuery)
            ->where('FIT_ExpressShipmentInfo.ServiceType', 'Import')
            ->count();

        $exports = (clone $baseQuery)
            ->where('FIT_ExpressShipmentInfo.ServiceType', 'Export')
            ->count();

        return [
            'total' => $total, // Always last 3 months
            'pending' => $pending,
            'submitted' => $submitted,
            'failed' => $failed,
            'imports' => $imports,
            'exports' => $exports,
        ];

    } catch (\Exception $e) {
        Log::error('TCRA Statistics Error: ' . $e->getMessage());
        return [
            'total' => 0,
            'pending' => 0,
            'submitted' => 0,
            'failed' => 0,
            'imports' => 0,
            'exports' => 0,
        ];
    }
}
    private function generateTCRAJson($shipment)
    {
        return json_encode([
            'referenceNo' => $shipment->ReferenceNo,
            'awb' => $shipment->UPSShipmentNo ?? $shipment->ReferenceNo,
            'hawb' => $shipment->UPSTrackingNo ?? '',
            'type' => $shipment->ServiceType,
            'shipper' => $shipment->Shipper,
            'consignee' => $shipment->Consignee,
            'origin' => $shipment->Origin,
            'destination' => $shipment->Destination,
            'weight' => $shipment->Weight ?? 0,
            'pieces' => $shipment->Pieces ?? 0,
            'revenue' => $shipment->Revenue ?? 0,
            'cost' => $shipment->Cost ?? 0,
            'shipmentDate' => $shipment->CreatedOn,
            'submittedBy' => Auth::user()->name ?? 'System',
            'submittedAt' => now()->toDateTimeString(),
        ], JSON_PRETTY_PRINT);
    }

    private function submitToTCRA($json, $shipment)
    {
        // TODO: Replace with actual TCRA API call
        // For now, simulate the submission

        // Simulate random success/failure for demo (70% success rate)
        $isSuccess = rand(1, 10) > 3;

        if ($isSuccess) {
            return [
                'status' => 'submitted',
                'message' => 'Successfully submitted to TCRA',
                'receiptNo' => 'TCRA' . date('YmdHis') . rand(1000, 9999),
                'submittedOn' => now()->toDateTimeString(),
                'responseJson' => json_encode([
                    'status' => 'success',
                    'message' => 'Shipment registered successfully',
                    'timestamp' => now()->toDateTimeString()
                ])
            ];
        } else {
            return [
                'status' => 'failed',
                'message' => 'Failed to submit: Validation error',
                'receiptNo' => null,
                'submittedOn' => now()->toDateTimeString(),
                'responseJson' => json_encode([
                    'status' => 'error',
                    'code' => 'VALIDATION_ERROR',
                    'message' => 'Missing required fields or invalid data format'
                ])
            ];
        }
    }


public function getFiltered($filter = 'all')
{
    try {
        $query = FIT_ExpressSubmissionDetail::query()
            ->join('FIT_ExpressShipmentInfo', 'FIT_ExpressShipmentInfo.Id', '=', 'FIT_ExpressSubmissionDetails.ExpressShipmentInfoID')
            ->select([
                'FIT_ExpressSubmissionDetails.Id',
                'FIT_ExpressSubmissionDetails.ReferenceNo',
                'FIT_ExpressShipmentInfo.UPSShipmentNo',
                'FIT_ExpressShipmentInfo.UPSTrackingNo',
                'FIT_ExpressSubmissionDetails.Shipper',
                'FIT_ExpressSubmissionDetails.Consignee',
                'FIT_ExpressSubmissionDetails.Origin',
                'FIT_ExpressSubmissionDetails.Destination',
                'FIT_ExpressShipmentInfo.ServiceType',
                'FIT_ExpressShipmentInfo.TotalPackages as Pieces',
                'FIT_ExpressShipmentInfo.TotalChgWeight as Weight',
                'FIT_ExpressSubmissionDetails.CreatedOn',
            ])
            ->where('FIT_ExpressShipmentInfo.OfficeCode', 'AR')
            ->whereNull('FIT_ExpressSubmissionDetails.DeletedOn');

        // Apply filter based on status (when TCRA columns are added)
        if ($filter === 'pending') {
            // TODO: Uncomment when TCRAStatus column exists
            // $query->where('FIT_ExpressSubmissionDetails.TCRAStatus', 'Pending');
        } elseif ($filter === 'failed') {
            // TODO: Uncomment when TCRAStatus column exists
            // $query->where('FIT_ExpressSubmissionDetails.TCRAStatus', 'Failed');
        } elseif ($filter === 'submitted') {
            // TODO: Uncomment when TCRAStatus column exists
            // $query->where('FIT_ExpressSubmissionDetails.TCRAStatus', 'Submitted');
        }

        $shipments = $query->orderBy('FIT_ExpressSubmissionDetails.CreatedOn', 'desc')->get();

        // Transform data to match view expectations
        $transformedShipments = $shipments->map(function($shipment) {
            return [
                'Id' => $shipment->Id,
                'ShipmentID' => $shipment->ReferenceNo,
                'ReferenceNo' => $shipment->ReferenceNo,
                'MasterAirwayBill' => $shipment->UPSShipmentNo ?? $shipment->ReferenceNo,
                'HouseAirwayBill' => $shipment->UPSTrackingNo ?? '-',
                'Shipper' => $shipment->Shipper,
                'Consignee' => $shipment->Consignee,
                'Origin' => $shipment->Origin,
                'Destination' => $shipment->Destination,
                'ShipmentType' => $shipment->ServiceType,
                'Weight' => $shipment->Weight ?? 0,
                'Pieces' => $shipment->Pieces ?? 0,
                'CreatedOn' => $shipment->CreatedOn,
                'TCRAStatus' => 'Pending', // Default until columns are added
                'TCRASubmittedOn' => null,
                'TCRAResponseJson' => null,
                'TCRAResponseRemark' => null,
                'TCRAReceiptNo' => null,
            ];
        });

        return response()->json([
            'data' => $transformedShipments,
            'recordsTotal' => $transformedShipments->count(),
            'recordsFiltered' => $transformedShipments->count()
        ]);

    } catch (\Exception $e) {
        Log::error('TCRA Get Filtered Error: ' . $e->getMessage());
        Log::error($e->getTraceAsString());

        // Return empty data structure that DataTables expects
        return response()->json([
            'data' => [],
            'recordsTotal' => 0,
            'recordsFiltered' => 0,
            'error' => $e->getMessage()
        ]);
    }
}

}
