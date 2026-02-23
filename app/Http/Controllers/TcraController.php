<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\TcraIntegrationService;
use App\Services\TcraSnapshotSubmissionService;
use Carbon\Carbon;

class TcraController extends Controller
{
    private $tcraService;
    private $snapshotService;

    public function __construct(
        TcraIntegrationService $tcraService,
        TcraSnapshotSubmissionService $snapshotService
    ) {
        $this->tcraService = $tcraService;
        $this->snapshotService = $snapshotService;
    }

    public function index(Request $request)
    {
        try {
            $statusFilter = $request->input('status', 'all');
            $shipmentType = $request->input('shipment_type', 'all');
            $search = $request->input('search', '');
            $dateFrom = $request->input('date_from');
            $dateTo = $request->input('date_to');

            $query = DB::connection('sqlsrv')
                ->table('TCRA_FITExpressShipmentInfo')
                ->select([
                    'Id',
                    'OfficeCode',
                    'ServiceType',
                    'UPSShipmentNo',
                    'UPSTrackingNo',
                    'FromName',
                    'ToName',
                    'FromCountry',
                    'ToCountry',
                    'GoodDescription',
                    'TotalPackages',
                    'TotalChgWeight',
                    'TotalDeclaredValue',
                    'TotalDeclaredValueCurr',
                    'CreatedOn',
                    'Status as TCRAStatus',
                    'SendOn as TCRASubmittedOn',
                    'ResponseTrxID as TCRAReceiptNo',
                    'ResponseCode as TCRAResponseCode',
                    'ResponseStatus as TCRAResponseMessage'
                ])
                ->where('IsDeleted', 0);

            // Date filtering
            if (!empty($dateFrom) && !empty($dateTo)) {
                $query->whereBetween('CreatedOn', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);
            } elseif (!empty($dateFrom)) {
                $query->where('CreatedOn', '>=', $dateFrom . ' 00:00:00');
            } elseif (!empty($dateTo)) {
                $query->where('CreatedOn', '<=', $dateTo . ' 23:59:59');
            }

            // Shipment type filtering
            if ($shipmentType !== 'all') {
                $query->where('ServiceType', $shipmentType);
            }

            // Search filtering
            if (!empty($search)) {
                $query->where(function($q) use ($search) {
                    $q->where('UPSShipmentNo', 'LIKE', "%{$search}%")
                      ->orWhere('UPSTrackingNo', 'LIKE', "%{$search}%")
                      ->orWhere('FromName', 'LIKE', "%{$search}%")
                      ->orWhere('ToName', 'LIKE', "%{$search}%");
                });
            }

            // Status filtering - Fixed logic
            if ($statusFilter !== 'all') {
                if ($statusFilter === 'Pending') {
                    $query->where(function($q) {
                        $q->whereNull('Status')
                          ->orWhere('Status', '=', '')
                          ->orWhereNotIn('Status', ['Success', 'Failed']);
                    });
                } else {
                    $query->where('Status', $statusFilter);
                }
            }

            $shipments = $query->orderBy('CreatedOn', 'desc')->paginate(50);

            // Transform shipment data
            $shipments->getCollection()->transform(function($shipment) {
                $shipment->ShipmentID = $shipment->Id;
                $shipment->MasterAirwayBill = $shipment->UPSShipmentNo ?? '-';
                $shipment->HouseAirwayBill = $shipment->UPSTrackingNo ?? '-';
                $shipment->ShipmentType = $shipment->ServiceType;
                $shipment->Shipper = $shipment->FromName;
                $shipment->Consignee = $shipment->ToName;
                $shipment->Origin = $shipment->FromCountry;
                $shipment->Destination = $shipment->ToCountry;
                $shipment->Weight = $shipment->TotalChgWeight;
                $shipment->Pieces = $shipment->TotalPackages;
                $shipment->ShipmentDate = $shipment->CreatedOn;

                // Robust status handling
                $dbStatus = trim($shipment->TCRAStatus ?? '');
                $shipment->TCRAStatus = in_array($dbStatus, ['Success', 'Failed']) ? $dbStatus : 'Pending';

                $shipment->TCRASubmittedOn = $shipment->TCRASubmittedOn;
                $shipment->TCRAReceiptNo = $shipment->TCRAReceiptNo;
                $shipment->TCRAResponseCode = $shipment->TCRAResponseCode;
                $shipment->TCRAResponseMessage = $shipment->TCRAResponseMessage;

                return $shipment;
            });

            // Get statistics based on current filters
            $stats = $this->getStatistics($dateFrom, $dateTo, $shipmentType, $search);

            return view('tcra.index', compact('shipments', 'stats', 'statusFilter', 'shipmentType', 'search', 'dateFrom', 'dateTo'));

        } catch (\Exception $e) {
            Log::error('TCRA Dashboard Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'Error loading TCRA dashboard: ' . $e->getMessage());
        }
    }

    public function submit(Request $request, $shipmentId)
    {
        try {
            $shipment = DB::connection('sqlsrv')
                ->table('TCRA_FITExpressShipmentInfo')
                ->where('Id', $shipmentId)
                ->orWhere('UPSShipmentNo', $shipmentId)
                ->first();

            if (!$shipment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Shipment not found'
                ], 404);
            }

            $operationType = 'OT01';

            Log::info('TCRA Submission Started', [
                'shipment_id' => $shipment->Id,
                'awb' => $shipment->UPSShipmentNo,
                'operation_type' => $operationType
            ]);

            $result = $this->tcraService->sendShipmentEvent(
                $shipment->Id,
                $operationType
            );

            $response = $result['tcra_response']['msgResponse'];

            Log::info('TCRA Submission Success', [
                'shipment_id' => $shipment->Id,
                'message_id' => $result['message_id'],
                'receipt_no' => $response['txnId'] ?? null,
                'response_code' => $response['code'] ?? null
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Successfully submitted to TCRA',
                'messageId' => $result['message_id'],
                'receiptNo' => $response['txnId'] ?? null,
                'responseCode' => $response['code'] ?? null,
                'responseMessage' => $response['message'] ?? null,
                'submittedOn' => now()->toDateTimeString()
            ]);

        } catch (\Exception $e) {
            Log::error('TCRA Submission Failed', [
                'shipment_id' => $shipmentId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function viewJson($shipmentId)
    {
        try {
            $shipment = DB::connection('sqlsrv')
                ->table('TCRA_FITExpressShipmentInfo')
                ->where('Id', $shipmentId)
                ->orWhere('UPSShipmentNo', $shipmentId)
                ->first();

            if (!$shipment) {
                return response()->json(['error' => 'Shipment not found'], 404);
            }

            $result = DB::connection('sqlsrv')->select('
                SET NOCOUNT ON;
                DECLARE @Status VARCHAR(20);
                DECLARE @Remark VARCHAR(200);
                DECLARE @TCRAJson VARCHAR(MAX);

                EXEC sp_TCRAJson
                    @ShipmentID = ?,
                    @Status = @Status OUTPUT,
                    @Remark = @Remark OUTPUT,
                    @TCRAJson = @TCRAJson OUTPUT;

                SELECT @Status AS Status, @Remark AS Remark, @TCRAJson AS TCRAJson;
            ', [$shipment->Id]);

            if (empty($result) || $result[0]->Status !== 'Success') {
                return response()->json([
                    'error' => 'Failed to generate JSON',
                    'message' => $result[0]->Remark ?? 'Unknown error'
                ], 500);
            }

            $json = json_decode($result[0]->TCRAJson, true);

            return response()->json([
                'shipmentId' => $shipmentId,
                'json' => $json,
                'formatted' => json_encode($json, JSON_PRETTY_PRINT)
            ]);

        } catch (\Exception $e) {
            Log::error('View JSON Error', [
                'shipment_id' => $shipmentId,
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function viewResponse($shipmentId)
    {
        try {
            $shipment = DB::connection('sqlsrv')
                ->table('TCRA_FITExpressShipmentInfo')
                ->select([
                    'Status',
                    'ResponseCode',
                    'ResponseTrxID',
                    'ResponseStatus',
                    'SendOn',
                    'FileResponseJson'
                ])
                ->where('Id', $shipmentId)
                ->orWhere('UPSShipmentNo', $shipmentId)
                ->first();

            if (!$shipment) {
                return response()->json(['error' => 'Shipment not found'], 404);
            }

            $responseJson = $shipment->FileResponseJson ? json_decode($shipment->FileResponseJson, true) : null;

            return response()->json([
                'shipmentId' => $shipmentId,
                'status' => $shipment->Status ?? 'Pending',
                'responseCode' => $shipment->ResponseCode ?? 'N/A',
                'receiptNo' => $shipment->ResponseTrxID ?? 'N/A',
                'responseMessage' => $shipment->ResponseStatus ?? 'N/A',
                'submittedOn' => $shipment->SendOn ? \Carbon\Carbon::parse($shipment->SendOn)->toDateTimeString() : 'N/A',
                'json' => $responseJson,
                'formatted' => $responseJson ? json_encode($responseJson, JSON_PRETTY_PRINT) : null,
                'remark' => $shipment->ResponseStatus ?? 'No remarks',
                'messageId' => $shipment->ResponseCode ?? 'N/A'
            ]);

        } catch (\Exception $e) {
            Log::error('View Response Error', [
                'shipment_id' => $shipmentId,
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // ========== SNAPSHOT METHODS ==========

    // public function loadSnapshot(Request $request)
    // {
    //     try {
    //         $validated = $request->validate([
    //             'date' => 'required|date',
    //             'office' => 'required|string|max:5'
    //         ]);

    //         $date = $validated['date'];
    //         $office = $validated['office'];

    //         // Get all shipments submitted on this date
    //         $allShipments = DB::connection('sqlsrv')
    //             ->table('TCRA_FITExpressShipmentInfo')
    //             ->select([
    //                 'Id',
    //                 'UPSTrackingNo',
    //                 'SentMessageID',
    //                 'SendOn',
    //                 'ResponseTrxID',
    //                 'Status'
    //             ])
    //             ->whereDate('SendOn', $date)
    //             ->where('Status', 'Success')
    //             ->orderBy('SendOn', 'asc')
    //             ->get();

    //         // Get TCRA's verification response (if exists)
    //         $verification = DB::connection('sqlsrv')
    //             ->table('TCRA_FITExpressVerification')
    //             ->whereDate('MessageDate', $date)
    //             ->first();

    //         $verifiedIds = [];
    //         if ($verification && $verification->ResponseJsonFile) {
    //             $response = json_decode($verification->ResponseJsonFile, true);
    //             // Parse TCRA's response to get list of verified message IDs
    //             if (isset($response['msgResponse']['verifiedIds'])) {
    //                 $verifiedIds = $response['msgResponse']['verifiedIds'];
    //             } elseif (isset($response['msgResponse']['missingIds'])) {
    //                 // If TCRA sends missing IDs, we need to calculate verified
    //                 $missingIds = $response['msgResponse']['missingIds'];
    //                 $allIds = $allShipments->pluck('SentMessageID')->toArray();
    //                 $verifiedIds = array_diff($allIds, $missingIds);
    //             }
    //         }

    //         // Categorize shipments
    //         $verified = [];
    //         $missing = [];

    //         foreach ($allShipments as $shipment) {
    //             $item = [
    //                 'id' => $shipment->Id,
    //                 'message_id' => $shipment->SentMessageID,
    //                 'tracking_number' => $shipment->UPSTrackingNo,
    //                 'submitted_on' => Carbon::parse($shipment->SendOn)->format('Y-m-d H:i:s'),
    //                 'tcra_receipt' => $shipment->ResponseTrxID
    //             ];

    //             if (in_array($shipment->SentMessageID, $verifiedIds)) {
    //                 $verified[] = $item;
    //             } else {
    //                 $missing[] = $item;
    //             }
    //         }

    //         return response()->json([
    //             'success' => true,
    //             'total' => $allShipments->count(),
    //             'verified' => $verified,
    //             'missing' => $missing,
    //             'last_snapshot' => $verification ? Carbon::parse($verification->SubmittedOn)->format('Y-m-d H:i:s') : null
    //         ]);

    //     } catch (\Exception $e) {
    //         Log::error('TCRA Load Snapshot Error', [
    //             'error' => $e->getMessage(),
    //             'trace' => $e->getTraceAsString()
    //         ]);

    //         return response()->json([
    //             'success' => false,
    //             'message' => $e->getMessage()
    //         ], 500);
    //     }
    // }

    public function loadSnapshot(Request $request)
{
    try {
        $validated = $request->validate([
            'date'   => 'required|date',
            'office' => 'required|string|max:5'
        ]);

        $date   = $validated['date'];
        $office = $validated['office'];

        // Get all shipments that were successfully sent on this date
        $allShipments = DB::connection('sqlsrv')
            ->table('TCRA_FITExpressShipmentInfo')
            ->select([
                'Id',
                'UPSTrackingNo',
                'SentMessageID',
                'SendOn',
                'ResponseTrxID',
                'Status'
            ])
            ->whereDate('SendOn', $date)
            ->where('Status', 'Success')
            ->orderBy('SendOn', 'asc')
            ->get();

        // Get the most recent TCRA verification response for this date
        $verification = DB::connection('sqlsrv')
            ->table('TCRA_FITExpressVerification')
            ->whereDate('MessageDate', $date)
            ->orderBy('SubmittedOn', 'desc')
            ->first();

        $verifiedIds = [];
        $missingIdsFromTCRA = [];

        if ($verification && $verification->ResponseJsonFile) {
            $response = json_decode($verification->ResponseJsonFile, true);

            // ────────────────────────────────────────────────
            // Handle current reconciliation format (what your logs show)
            if (isset($response['missingMsgIds']) && is_array($response['missingMsgIds'])) {
                $missingIdsFromTCRA = collect($response['missingMsgIds'])
                    ->pluck('msgId')
                    ->filter(fn($id) => !empty($id))
                    ->map(fn($id) => trim($id))           // normalize just in case
                    ->values()
                    ->toArray();

                // Verified = all sent minus what TCRA reports as missing
                $allSentIds = $allShipments->pluck('SentMessageID')->toArray();
                $verifiedIds = array_diff($allSentIds, $missingIdsFromTCRA);
            }
            // Fallback for possible older / alternative formats (keep if you had them before)
            elseif (isset($response['msgResponse']['verifiedIds'])) {
                $verifiedIds = (array) $response['msgResponse']['verifiedIds'];
            } elseif (isset($response['msgResponse']['missingIds'])) {
                $missingIdsFromTCRA = (array) $response['msgResponse']['missingIds'];
                $allSentIds = $allShipments->pluck('SentMessageID')->toArray();
                $verifiedIds = array_diff($allSentIds, $missingIdsFromTCRA);
            }
            // ────────────────────────────────────────────────

            // Debug log – very useful right now
            Log::debug('TCRA loadSnapshot - parsed reconciliation', [
                'date'              => $date,
                'verification_id'   => $verification->Id ?? null,
                'submitted_on'      => $verification->SubmittedOn ?? null,
                'raw_response_keys' => array_keys($response ?? []),
                'missing_count'     => count($missingIdsFromTCRA),
                'missing_ids_sample'=> $missingIdsFromTCRA ? array_slice($missingIdsFromTCRA, 0, 3) : [],
                'verified_count'    => count($verifiedIds),
                'all_sent_count'    => $allShipments->count(),
            ]);
        }

        // Build response items
        $verified = [];
        $missing  = [];

        foreach ($allShipments as $shipment) {
            $item = [
                'id'              => $shipment->Id,
                'message_id'      => $shipment->SentMessageID,
                'tracking_number' => $shipment->UPSTrackingNo,
                'submitted_on'    => Carbon::parse($shipment->SendOn)->format('Y-m-d H:i:s'),
                'tcra_receipt'    => $shipment->ResponseTrxID
            ];

            if (in_array($shipment->SentMessageID, $verifiedIds)) {
                $verified[] = $item;
            } else {
                $missing[] = $item;
            }
        }

        return response()->json([
            'success'       => true,
            'total'         => $allShipments->count(),
            'verified'      => $verified,
            'missing'       => $missing,
            'last_snapshot' => $verification
                ? Carbon::parse($verification->SubmittedOn)->format('Y-m-d H:i:s')
                : null
        ]);

    } catch (\Exception $e) {
        Log::error('TCRA Load Snapshot Error', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

    public function submitSnapshot(Request $request)
    {
        try {
            $validated = $request->validate([
                'date' => 'required|date',
                'office' => 'required|string|max:5'
            ]);

            $result = $this->snapshotService->submitSnapshot(
                $validated['date'],
                $validated['office']
            );

            return response()->json([
                'success' => true,
                'message' => 'Snapshot submitted successfully to TCRA',
                'message_id' => $result['message_id'],
                'tcra_txn_id' => $result['tcra_response']['msgResponse']['txnId'] ?? null,
                'response_code' => $result['tcra_response']['msgResponse']['code'] ?? null
            ]);

        } catch (\Exception $e) {
            Log::error('TCRA Submit Snapshot Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function resubmitMissing(Request $request)
    {
        try {
            $validated = $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'required|string'
            ]);

            $ids = $validated['ids'];
            $successCount = 0;
            $failedCount = 0;
            $errors = [];

            foreach ($ids as $id) {
                try {
                    $result = $this->tcraService->sendShipmentEvent($id, 'OT01');
                    $successCount++;
                } catch (\Exception $e) {
                    $failedCount++;
                    $errors[] = "Shipment {$id}: " . $e->getMessage();
                }
            }

            return response()->json([
                'success' => true,
                'success_count' => $successCount,
                'failed_count' => $failedCount,
                'errors' => $errors
            ]);

        } catch (\Exception $e) {
            Log::error('TCRA Resubmit Missing Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // ========== ORIGINAL METHODS ==========

    private function getStatistics($dateFrom = null, $dateTo = null, $shipmentType = 'all', $search = '')
    {
        try {
            $threeMonthsAgo = now()->subMonths(3)->startOfDay();
            $today = now()->endOfDay();

            $baseQuery = DB::connection('sqlsrv')
                ->table('TCRA_FITExpressShipmentInfo')
                ->where('IsDeleted', 0);

            // Apply date filtering
            if ($dateFrom && $dateTo) {
                $baseQuery->whereBetween('CreatedOn', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);
            } else {
                $baseQuery->whereBetween('CreatedOn', [$threeMonthsAgo, $today]);
            }

            // Apply shipment type filter
            if ($shipmentType !== 'all') {
                $baseQuery->where('ServiceType', $shipmentType);
            }

            // Apply search filter
            if (!empty($search)) {
                $baseQuery->where(function($q) use ($search) {
                    $q->where('UPSShipmentNo', 'LIKE', "%{$search}%")
                      ->orWhere('UPSTrackingNo', 'LIKE', "%{$search}%")
                      ->orWhere('FromName', 'LIKE', "%{$search}%")
                      ->orWhere('ToName', 'LIKE', "%{$search}%");
                });
            }

            $total = (clone $baseQuery)->count();

            $pending = (clone $baseQuery)->where(function($q) {
                $q->whereNull('Status')
                  ->orWhere('Status', '=', '')
                  ->orWhereNotIn('Status', ['Success', 'Failed']);
            })->count();

            $submitted = (clone $baseQuery)->where('Status', 'Success')->count();
            $failed = (clone $baseQuery)->where('Status', 'Failed')->count();

            $imports = (clone $baseQuery)->where('ServiceType', 'Import')->count();
            $exports = (clone $baseQuery)->where('ServiceType', 'Export')->count();

            return [
                'total' => $total,
                'pending' => $pending,
                'submitted' => $submitted,
                'failed' => $failed,
                'imports' => $imports,
                'exports' => $exports,
            ];

        } catch (\Exception $e) {
            Log::error('TCRA Statistics Error', ['error' => $e->getMessage()]);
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
}
