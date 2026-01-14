<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\FIT_ExpressSubmissionDetail;
use Illuminate\Support\Facades\Log;

class ARController extends Controller
{
    public function index(Request $request)
    {
        try {
            // Get user's country code from session
            $userCountryCode = Session::get('SysCountryCode', 'UPS');
            $userCountryId = Session::get('CountryId', '');

            // Get filter parameters
            $statusFilter = $request->input('status', 'all');
            $shipmentType = $request->input('shipment_type', 'all');
            $search = $request->input('search', '');
            $dateFrom = $request->input('date_from');
            $dateTo = $request->input('date_to');

            // Base query for all countries EXCEPT Tanzania (AR)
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
                    // AR specific fields (these will be NULL for now until you add them to DB)
                    DB::raw('NULL as ARJson'),
                    DB::raw('NULL as ARSubmittedOn'),
                    DB::raw('NULL as ARSubmittedBy'),
                    DB::raw('NULL as ARStatus'),
                    DB::raw('NULL as ARResponseJson'),
                    DB::raw('NULL as ARResponseRemark'),
                    DB::raw('NULL as ARReceiptNo'),
                ])
                ->where('FIT_ExpressShipmentInfo.OfficeCode', '!=', 'AR') // Exclude Tanzania
                ->whereNull('FIT_ExpressSubmissionDetails.DeletedOn');

            // Filter by user's country if not admin/super user
            if ($userCountryCode !== 'UPS' && !empty($userCountryCode)) {
                $query->where('FIT_ExpressShipmentInfo.OfficeCode', $userCountryCode);
            }

            // Apply date filter ONLY if dates are provided
            if (!empty($dateFrom) && !empty($dateTo)) {
                $query->whereBetween('FIT_ExpressSubmissionDetails.CreatedOn', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);
            } elseif (!empty($dateFrom)) {
                $query->where('FIT_ExpressSubmissionDetails.CreatedOn', '>=', $dateFrom . ' 00:00:00');
            } elseif (!empty($dateTo)) {
                $query->where('FIT_ExpressSubmissionDetails.CreatedOn', '<=', $dateTo . ' 23:59:59');
            }

            // Filter by AR status (for now all will be 'Pending' since columns don't exist yet)
            // When you add the columns, uncomment this:
            // if ($statusFilter !== 'all') {
            //     $query->where('FIT_ExpressSubmissionDetails.ARStatus', ucfirst($statusFilter));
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
                      ->orWhere('FIT_ExpressSubmissionDetails.Consignee', 'LIKE', "%{$search}%")
                      ->orWhere('FIT_ExpressShipmentInfo.OfficeCode', 'LIKE', "%{$search}%");
                });
            }

            // Get paginated results
            $shipments = $query->orderBy('FIT_ExpressSubmissionDetails.CreatedOn', 'desc')
                              ->paginate(50);

            // Transform data to match view expectations
            $shipments->getCollection()->transform(function($shipment) {
                $shipment->ShipmentID = $shipment->ReferenceNo;
                $shipment->MasterAirwayBill = $shipment->UPSShipmentNo ?? $shipment->ReferenceNo;
                $shipment->HouseAirwayBill = $shipment->UPSTrackingNo ?? '-';
                $shipment->ShipmentType = $shipment->ServiceType;
                $shipment->CustomerName = $shipment->Shipper;
                $shipment->ShipmentDate = $shipment->CreatedOn;
                $shipment->Country = $shipment->OfficeCode;

                // Set AR Status (default to Pending until columns are added)
                $shipment->ARStatus = $shipment->ARStatus ?? 'Pending';

                return $shipment;
            });

            // Get statistics
            $stats = $this->getStatistics($dateFrom, $dateTo, $userCountryCode);

            return view('ar.index', compact('shipments', 'stats', 'statusFilter', 'shipmentType', 'search', 'dateFrom', 'dateTo', 'userCountryCode'));

        } catch (\Exception $e) {
            Log::error('AR Dashboard Error: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            return back()->with('error', 'Error loading AR dashboard: ' . $e->getMessage());
        }
    }

    public function submit(Request $request, $shipmentId)
    {
        try {
            // Get user's country code
            $userCountryCode = Session::get('SysCountryCode', 'UPS');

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
                    'FIT_ExpressShipmentInfo.OfficeCode',
                ])
                ->first();

            if (!$shipment) {
                return response()->json(['success' => false, 'message' => 'Shipment not found'], 404);
            }

            // Check if user has permission to submit this shipment
            if ($userCountryCode !== 'UPS' && $shipment->OfficeCode !== $userCountryCode) {
                return response()->json(['success' => false, 'message' => 'Unauthorized to submit this shipment'], 403);
            }

            // Generate JSON for submission
            $arJson = $this->generateARJson($shipment);

            // Simulate AR API submission (replace with actual API call later)
            $response = $this->submitToAR($arJson, $shipment);

            // TODO: Update database with AR response once columns are added
            // FIT_ExpressSubmissionDetail::where('Id', $shipment->Id)->update([
            //     'ARJson' => $arJson,
            //     'ARSubmittedOn' => now(),
            //     'ARSubmittedBy' => Auth::user()->name ?? 'System',
            //     'ARStatus' => $response['status'],
            //     'ARResponseJson' => $response['responseJson'],
            //     'ARResponseRemark' => $response['message'],
            //     'ARReceiptNo' => $response['receiptNo'] ?? null,
            // ]);

            // Log the submission
            Log::info('AR Submission', [
                'ShipmentID' => $shipmentId,
                'Country' => $shipment->OfficeCode,
                'Status' => $response['status'],
                'Message' => $response['message'],
                'ReceiptNo' => $response['receiptNo'] ?? null,
                'JSON' => $arJson
            ]);

            return response()->json([
                'success' => $response['status'] === 'submitted',
                'message' => $response['message'],
                'receiptNo' => $response['receiptNo'] ?? null,
                'submittedOn' => $response['submittedOn'] ?? null
            ]);

        } catch (\Exception $e) {
            Log::error('AR Submission Error: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Error submitting to AR: ' . $e->getMessage()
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
                    'FIT_ExpressShipmentInfo.OfficeCode',
                ])
                ->first();

            if (!$shipment) {
                return response()->json(['error' => 'Shipment not found'], 404);
            }

            // Generate the JSON that would be submitted
            $jsonString = $this->generateARJson($shipment);
            $json = json_decode($jsonString, true);

            return response()->json([
                'shipmentId' => $shipmentId,
                'country' => $shipment->OfficeCode,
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

            // TODO: Once AR columns are added, fetch from database
            $json = json_decode($shipment->ARResponseJson ?? '{"status":"pending","message":"Not yet submitted"}', true);

            return response()->json([
                'shipmentId' => $shipmentId,
                'status' => $shipment->ARStatus ?? 'Pending',
                'remark' => $shipment->ARResponseRemark ?? 'Not yet submitted',
                'receiptNo' => $shipment->ARReceiptNo ?? null,
                'submittedOn' => $shipment->ARSubmittedOn ?? null,
                'json' => $json,
                'formatted' => json_encode($json, JSON_PRETTY_PRINT)
            ]);

        } catch (\Exception $e) {
            Log::error('View Response Error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

   private function getStatistics($dateFrom = null, $dateTo = null, $userCountryCode = 'UPS')
{
    try {
        // Always use last 3 months for ALL stats
        $threeMonthsAgo = now()->subMonths(3)->startOfDay();
        $today = now()->endOfDay();

        // Base query - always last 3 months
        $baseQuery = FIT_ExpressSubmissionDetail::query()
            ->join('FIT_ExpressShipmentInfo', 'FIT_ExpressShipmentInfo.Id', '=', 'FIT_ExpressSubmissionDetails.ExpressShipmentInfoID')
            ->where('FIT_ExpressShipmentInfo.OfficeCode', '!=', 'AR')
            ->whereNull('FIT_ExpressSubmissionDetails.DeletedOn')
            ->whereBetween('FIT_ExpressSubmissionDetails.CreatedOn', [$threeMonthsAgo, $today]);

        // Filter by user's country if not admin
        if ($userCountryCode !== 'UPS' && !empty($userCountryCode)) {
            $baseQuery->where('FIT_ExpressShipmentInfo.OfficeCode', $userCountryCode);
        }

        $total = (clone $baseQuery)->count();
        $pending = (clone $baseQuery)->count(); // All are pending for now
        $submitted = 0; // TODO: Update when ARStatus column is added
        $failed = 0; // TODO: Update when ARStatus column is added

        $imports = (clone $baseQuery)
            ->where('FIT_ExpressShipmentInfo.ServiceType', 'Import')
            ->count();

        $exports = (clone $baseQuery)
            ->where('FIT_ExpressShipmentInfo.ServiceType', 'Export')
            ->count();

        return [
            'total' => $total,
            'pending' => $pending,
            'submitted' => $submitted,
            'failed' => $failed,
            'imports' => $imports,
            'exports' => $exports,
        ];

    } catch (\Exception $e) {
        Log::error('AR Statistics Error: ' . $e->getMessage());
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

    private function generateARJson($shipment)
    {
        return json_encode([
            'referenceNo' => $shipment->ReferenceNo,
            'country' => $shipment->OfficeCode,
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

    private function submitToAR($json, $shipment)
    {
        // TODO: Replace with actual AR API call
        // Simulate random success/failure for demo (70% success rate)
        $isSuccess = rand(1, 10) > 3;

        if ($isSuccess) {
            return [
                'status' => 'submitted',
                'message' => 'Successfully submitted to AR for ' . $shipment->OfficeCode,
                'receiptNo' => 'AR' . $shipment->OfficeCode . date('YmdHis') . rand(1000, 9999),
                'submittedOn' => now()->toDateTimeString(),
                'responseJson' => json_encode([
                    'status' => 'success',
                    'message' => 'Shipment registered successfully',
                    'country' => $shipment->OfficeCode,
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
        // Get user's country code
        $userCountryCode = Session::get('SysCountryCode', 'UPS');

        Log::info('AR getFiltered called', [
            'filter' => $filter,
            'userCountryCode' => $userCountryCode
        ]);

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
                'FIT_ExpressShipmentInfo.OfficeCode',
                'FIT_ExpressShipmentInfo.TotalPackages as Pieces',
                'FIT_ExpressShipmentInfo.TotalChgWeight as Weight',
                'FIT_ExpressSubmissionDetails.CreatedOn',
            ])
            ->where('FIT_ExpressShipmentInfo.OfficeCode', '!=', 'AR')
            ->whereNull('FIT_ExpressSubmissionDetails.DeletedOn');

        // Filter by user's country if not admin
        if ($userCountryCode !== 'UPS' && !empty($userCountryCode)) {
            $query->where('FIT_ExpressShipmentInfo.OfficeCode', $userCountryCode);
        }

        // Apply filter based on status
        // Since ARStatus column doesn't exist yet, we'll simulate the filtering
        // For 'failed' and 'submitted', return empty results
        // For 'pending' and 'all', return all records
        if ($filter === 'failed') {
            // Return empty results since no shipments are failed yet
            Log::info('AR Filter: Failed - returning empty results');
            return response()->json([
                'data' => [],
                'recordsTotal' => 0,
                'recordsFiltered' => 0
            ]);
        } elseif ($filter === 'submitted') {
            // Return empty results since no shipments are submitted yet
            Log::info('AR Filter: Submitted - returning empty results');
            return response()->json([
                'data' => [],
                'recordsTotal' => 0,
                'recordsFiltered' => 0
            ]);
        }

        // For 'pending' and 'all', get the actual data
        $shipments = $query->orderBy('FIT_ExpressSubmissionDetails.CreatedOn', 'desc')
                           ->limit(1000)
                           ->get();

        Log::info('AR shipments found', [
            'filter' => $filter,
            'count' => $shipments->count()
        ]);

        // Transform data to match view expectations
        $transformedShipments = $shipments->map(function($shipment) {
            return [
                'Id' => $shipment->Id,
                'ShipmentID' => $shipment->ReferenceNo,
                'ReferenceNo' => $shipment->ReferenceNo,
                'MasterAirwayBill' => $shipment->UPSShipmentNo ?? $shipment->ReferenceNo,
                'HouseAirwayBill' => $shipment->UPSTrackingNo ?? '-',
                'Shipper' => $shipment->Shipper ?? '-',
                'Consignee' => $shipment->Consignee ?? '-',
                'Origin' => $shipment->Origin ?? '-',
                'Destination' => $shipment->Destination ?? '-',
                'ShipmentType' => $shipment->ServiceType ?? '-',
                'Country' => $shipment->OfficeCode,
                'Weight' => $shipment->Weight ?? 0,
                'Pieces' => $shipment->Pieces ?? 0,
                'CreatedOn' => $shipment->CreatedOn,
                'ARStatus' => 'Pending', // Default until columns are added
                'ARSubmittedOn' => null,
                'ARResponseJson' => null,
                'ARResponseRemark' => null,
                'ARReceiptNo' => null,
            ];
        });

        return response()->json([
            'data' => $transformedShipments,
            'recordsTotal' => $transformedShipments->count(),
            'recordsFiltered' => $transformedShipments->count()
        ]);

    } catch (\Exception $e) {
        Log::error('AR Get Filtered Error: ' . $e->getMessage());
        Log::error($e->getTraceAsString());

        return response()->json([
            'data' => [],
            'recordsTotal' => 0,
            'recordsFiltered' => 0,
            'error' => $e->getMessage()
        ], 500);
    }
}
}
