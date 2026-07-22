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
            $statusFilter = $request->input('status', 'Pending');
            $shipmentType = $request->input('shipment_type', 'all');
            $search       = $request->input('search', '');
            $dateFrom     = $request->input('date_from');
            $dateTo       = $request->input('date_to');

            $stats = $this->getStatistics($dateFrom, $dateTo, $shipmentType, $search);

            return view('tcra.index', compact('stats', 'statusFilter', 'shipmentType', 'search', 'dateFrom', 'dateTo'));
        } catch (\Exception $e) {
            Log::error('TCRA Dashboard Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'Error loading TCRA dashboard: ' . $e->getMessage());
        }
    }

    public function submit(Request $request, $tcraRowId)
    {
        try {
            $this->tcraService->submitByTcraId($tcraRowId);

            return response()->json([
                'success' => true,
                'message' => 'Successfully submitted to TCRA',
            ]);
        } catch (\Exception $e) {
            Log::error('TCRA Submission Failed', [
                'tcra_row_id' => $tcraRowId,
                'error'       => $e->getMessage(),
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
                ->select(['Id', 'FileSubmissionJson'])
                ->where('Id', $shipmentId)
                ->first();

            if (!$shipment) {
                return response()->json(['error' => 'Shipment not found'], 404);
            }

            if (empty($shipment->FileSubmissionJson)) {
                return response()->json(['error' => 'No submission JSON found for this shipment'], 404);
            }

            $json = json_decode($shipment->FileSubmissionJson, true);

            return response()->json([
                'shipmentId' => $shipmentId,
                'json'       => $json,
                'formatted'  => json_encode($json, JSON_PRETTY_PRINT)
            ]);
        } catch (\Exception $e) {
            Log::error('View JSON Error', [
                'shipment_id' => $shipmentId,
                'error'       => $e->getMessage()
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
    // public function loadSnapshot(Request $request)
    // {
    //     try {
    //         $validated = $request->validate([
    //             'date'   => 'required|date',
    //             'office' => 'required|string|max:5'
    //         ]);

    //         $date   = $validated['date'];
    //         $office = $validated['office'];

    //         // Get ALL successful/processed shipments for this date
    //         // Changed from Status = 'Success' to include 'Sent' status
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
    //             ->whereIn('Status', ['Sent', 'Success'])  // FIXED: Include both statuses
    //             ->orderBy('SendOn', 'asc')
    //             ->get();

    //         // Get latest verification record
    //         $verification = DB::connection('sqlsrv')
    //             ->table('TCRA_FITExpressVerification')
    //             ->whereDate('MessageDate', $date)
    //             ->orderBy('SubmittedOn', 'desc')
    //             ->first();

    //         $verifiedIds = [];
    //         $missingIdsFromTCRA = [];

    //         if ($verification && $verification->ResponseJsonFile) {
    //             $response = json_decode($verification->ResponseJsonFile, true);

    //             // FIXED: Handle correct nested structure
    //             $missingList = [];

    //             if (isset($response['txnInfo']['missingMsgIds'])) {
    //                 $missingList = $response['txnInfo']['missingMsgIds'];
    //             } elseif (isset($response['missingMsgIds'])) {
    //                 $missingList = $response['missingMsgIds'];
    //             }

    //             if (!empty($missingList) && is_array($missingList)) {
    //                 $missingIdsFromTCRA = collect($missingList)
    //                     ->pluck('msgId')
    //                     ->filter(fn($id) => !empty($id))
    //                     ->map(fn($id) => trim($id))
    //                     ->values()
    //                     ->toArray();
    //             }

    //             // Debug log
    //             Log::debug('TCRA loadSnapshot - parsed reconciliation', [
    //                 'date'              => $date,
    //                 'verification_id'   => $verification->Id ?? null,
    //                 'submitted_on'      => $verification->SubmittedOn ?? null,
    //                 'raw_response_keys' => array_keys($response ?? []),
    //                 'missing_count'     => count($missingIdsFromTCRA),
    //                 'missing_ids_sample' => $missingIdsFromTCRA ? array_slice($missingIdsFromTCRA, 0, 5) : [],
    //                 'verified_count'    => count($verifiedIds),
    //                 'all_sent_count'    => $allShipments->count(),
    //             ]);
    //         }

    //         // Build verified vs missing lists
    //         $verified = [];
    //         $missing  = [];

    //         foreach ($allShipments as $shipment) {
    //             $item = [
    //                 'id'              => $shipment->Id,
    //                 'message_id'      => $shipment->SentMessageID,
    //                 'tracking_number' => $shipment->UPSTrackingNo,
    //                 'submitted_on'    => Carbon::parse($shipment->SendOn)->format('Y-m-d H:i:s'),
    //                 'tcra_receipt'    => $shipment->ResponseTrxID ?? null,
    //                 'status'          => $shipment->Status  // Added status for debugging
    //             ];

    //             if (in_array($shipment->SentMessageID, $missingIdsFromTCRA)) {
    //                 $missing[] = $item;
    //             } else {
    //                 $verified[] = $item;
    //             }
    //         }

    //         return response()->json([
    //             'success'       => true,
    //             'total'         => $allShipments->count(),
    //             'verified'      => $verified,
    //             'missing'       => $missing,
    //             'verified_count' => count($verified),
    //             'missing_count' => count($missing),
    //             'last_snapshot' => $verification
    //                 ? Carbon::parse($verification->SubmittedOn)->format('Y-m-d H:i:s')
    //                 : null,
    //             'debug_info'    => [  // Added debug info
    //                 'date_queried'    => $date,
    //                 'office'          => $office,
    //                 'statuses_checked' => ['Sent', 'Success'],
    //                 'verification_exists' => !is_null($verification)
    //             ]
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
                ->whereIn('Status', ['Sent', 'Success'])
                ->orderBy('SendOn', 'asc')
                ->get();

            $verification = DB::connection('sqlsrv')
                ->table('TCRA_FITExpressVerification')
                ->whereDate('MessageDate', $date)
                ->orderBy('SubmittedOn', 'desc')
                ->first();

            // No verification record = snapshot not yet submitted to TCRA
            if (!$verification) {
                return response()->json([
                    'success'        => true,
                    'total'          => $allShipments->count(),
                    'verified'       => [],
                    'missing'        => [],
                    'verified_count' => 0,
                    'missing_count'  => 0,
                    'last_snapshot'  => null,
                ]);
            }

            // Verification record exists — parse TCRA's missing IDs
            $missingIdsFromTCRA = [];
            $response = json_decode($verification->ResponseJsonFile, true);

            $missingList = $response['txnInfo']['missingMsgIds']
                ?? $response['missingMsgIds']
                ?? [];

            if (!empty($missingList) && is_array($missingList)) {
                $missingIdsFromTCRA = collect($missingList)
                    ->pluck('msgId')
                    ->filter(fn($id) => !empty($id))
                    ->map(fn($id) => trim($id))
                    ->values()
                    ->toArray();
            }

            $verified = [];
            $missing  = [];

            foreach ($allShipments as $shipment) {
                $item = [
                    'id'              => $shipment->Id,
                    'message_id'      => $shipment->SentMessageID,
                    'tracking_number' => $shipment->UPSTrackingNo,
                    'submitted_on'    => Carbon::parse($shipment->SendOn)->format('Y-m-d H:i:s'),
                    'tcra_receipt'    => $shipment->ResponseTrxID ?? null,
                    'status'          => $shipment->Status
                ];

                if (in_array($shipment->SentMessageID, $missingIdsFromTCRA)) {
                    $missing[] = $item;
                } else {
                    $verified[] = $item;
                }
            }

            return response()->json([
                'success'        => true,
                'total'          => $allShipments->count(),
                'verified'       => $verified,
                'missing'        => $missing,
                'verified_count' => count($verified),
                'missing_count'  => count($missing),
                'last_snapshot'  => Carbon::parse($verification->SubmittedOn)->format('Y-m-d H:i:s'),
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
                $baseQuery->where(function ($q) use ($search) {
                    $q->where('UPSShipmentNo', 'LIKE', "%{$search}%")
                        ->orWhere('UPSTrackingNo', 'LIKE', "%{$search}%")
                        ->orWhere('FromName', 'LIKE', "%{$search}%")
                        ->orWhere('ToName', 'LIKE', "%{$search}%");
                });
            }

            $total = (clone $baseQuery)->count();

            $pending = (clone $baseQuery)->where(function ($q) {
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

    public function datatables(Request $request)
    {
        $query = DB::connection('sqlsrv')
            ->table('TCRA_FITExpressShipmentInfo')
            ->select([
                'Id',
                'FITExpressShipmentInfo',
                'ServiceType',
                'UPSShipmentNo',
                'UPSTrackingNo',
                'FromName',
                'ToName',
                'FromCountry',
                'ToCountry',
                'TotalPackages',
                'TotalChgWeight',
                'Milestone',
                'Status',
                'SendOn',
            ])
            ->where('IsDeleted', 0);

        // Global search — across all statuses
        if ($request->filled('search.value')) {
            $search = $request->input('search.value');
            $query->where(function ($q) use ($search) {
                $q->where('UPSShipmentNo', 'LIKE', "%{$search}%")
                    ->orWhere('UPSTrackingNo', 'LIKE', "%{$search}%")
                    ->orWhere('FromName',      'LIKE', "%{$search}%")
                    ->orWhere('ToName',        'LIKE', "%{$search}%");
            });
        }

        // Status filter — ignored when a search term is present
        $search = $request->input('search.value', '');
        $status = $request->input('status_filter', 'Pending');

        if (empty($search) && $status !== 'all') {
            if ($status === 'Pending') {
                $query->where(function ($q) {
                    $q->whereNull('Status')
                        ->orWhere('Status', '=', '')
                        ->orWhereNotIn('Status', ['Success', 'Failed']);
                });
            } else {
                $query->where('Status', $status);
            }
        }

        // Shipment type filter
        $shipmentType = $request->input('shipment_type_filter', 'all');
        if ($shipmentType !== 'all') {
            $query->where('ServiceType', $shipmentType);
        }

        // Date filters
        $dateFrom = $request->input('date_from_filter');
        $dateTo   = $request->input('date_to_filter');
        if ($dateFrom && $dateTo) {
            $query->whereBetween('CreatedOn', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);
        } elseif ($dateFrom) {
            $query->where('CreatedOn', '>=', $dateFrom . ' 00:00:00');
        } elseif ($dateTo) {
            $query->where('CreatedOn', '<=', $dateTo . ' 23:59:59');
        }

        $totalFiltered = $query->count();
        $total         = DB::connection('sqlsrv')
            ->table('TCRA_FITExpressShipmentInfo')
            ->where('IsDeleted', 0)
            ->count();

        // Ordering
        $start  = $request->input('start', 0);
        $length = $request->input('length', 10);

        $rows = $query->orderBy('CreatedOn', 'desc')
            ->skip($start)
            ->take($length)
            ->get();

        $data = $rows->map(function ($shipment) {
            $dbStatus    = trim($shipment->Status ?? '');
            $tcraStatus  = in_array($dbStatus, ['Success', 'Failed']) ? $dbStatus : 'Pending';
            $milestone   = $shipment->Milestone ?? '-';
            $submittedOn = $shipment->SendOn
                ? \Carbon\Carbon::parse($shipment->SendOn)->format('Y-m-d H:i:s')
                : '-';

            // Status badge
            $statusBadge = match ($tcraStatus) {
                'Success' => '<span class="badge badge-success"><i class="mdi mdi-check-circle"></i> Success</span>',
                'Failed'  => '<span class="badge badge-danger"><i class="mdi mdi-close-circle"></i> Failed</span>',
                default   => '<span class="badge badge-warning"><i class="mdi mdi-clock-outline"></i> Pending</span>',
            };

            // Type badge
            $typeBadge = $shipment->ServiceType === 'Import'
                ? '<span class="badge badge-danger"><i class="mdi mdi-arrow-down-bold"></i> Import</span>'
                : '<span class="badge badge-success"><i class="mdi mdi-arrow-up-bold"></i> Export</span>';

            // Actions
            $actions = '<div class="btn-group">';
            if (in_array($tcraStatus, ['Pending', 'Failed'])) {
                $actions .= '<button class="btn btn-sm btn-primary submit-btn"
                data-id="' . $shipment->Id . '"
                data-awb="' . $shipment->UPSShipmentNo . '" title="Submit to TCRA">
                <i class="mdi mdi-send"></i>
            </button>';
            }
            $actions .= '<button class="btn btn-sm btn-info view-json-btn" data-id="' . $shipment->Id . '" title="View JSON">
            <i class="mdi mdi-code-json"></i>
        </button>';
            $actions .= '<button class="btn btn-sm btn-success view-response-btn" data-id="' . $shipment->Id . '" title="View Response">
            <i class="mdi mdi-eye"></i>
        </button>';
            $actions .= '</div>';

            return [
                'awb'        => '<span class="awb-main">' . ($shipment->UPSShipmentNo ?? '-') . '</span>'
                    . ($shipment->UPSTrackingNo ? '<br><small class="text-muted">' . $shipment->UPSTrackingNo . '</small>' : ''),
                'shipper'    => $shipment->FromName ?? '-',
                'consignee'  => $shipment->ToName ?? '-',
                'type'       => $typeBadge,
                'origin'     => $shipment->FromCountry ?? '-',
                'destination' => $shipment->ToCountry ?? '-',
                'weight'     => '<strong>' . number_format($shipment->TotalChgWeight ?? 0, 2) . '</strong> kg<br><small>' . ($shipment->TotalPackages ?? 0) . ' pcs</small>',
                'milestone'  => $milestone !== '-' ? '<span class="badge badge-info">' . $milestone . '</span>' : '<span class="text-muted">-</span>',
                'status'     => $statusBadge,
                'submitted'  => $submittedOn,
                'actions'    => $actions,
            ];
        });

        return response()->json([
            'draw'            => intval($request->input('draw')),
            'recordsTotal'    => $total,
            'recordsFiltered' => $totalFiltered,
            'data'            => $data,
        ]);
    }
}
