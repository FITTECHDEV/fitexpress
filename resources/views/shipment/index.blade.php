@extends('layouts.app')

@section('title', 'Dashboard')

@section('styles')

    <style>
        /* General Dashboard Styling */
        .transparent {
            background: transparent;
        }

        .card {
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: box-shadow 0.2s;
            /* Only transition box-shadow */
        }

        .card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            /* Removed transform to prevent blinking */
        }



        .card-body {
            padding: 1.5rem;
        }

        .fs-30 {
            font-size: 1.75rem;
            font-weight: bold;
        }

        .badge-secondary {
            background-color: #6c757d;
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 10px;
            font-size: 0.85rem;
        }

        /* Status Icons */
        .status-icon {
            margin-right: 0.5rem;
            font-size: 1.2rem;
            vertical-align: middle;
        }

        /* Table Styling */
        #shipmentTable {
            font-size: 0.9rem;
            border-collapse: separate;
            border-spacing: 0;
        }

        #shipmentTable th,
        #shipmentTable td {
            white-space: nowrap;
            padding: 0.75rem;
            vertical-align: middle;
        }

        #shipmentTable th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #343a40;
        }

        #shipmentTable tbody tr:hover {
            background-color: #35597e;
            transform: translateY(-1px);
        }

        .dataTables_wrapper {
            width: 100% !important;
        }

        div.dataTables_scrollBody {
            width: 100% !important;
        }

        div.dataTables_scrollHead {
            width: 100% !important;
        }

        /* Status Badges */
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 12px;
            font-size: 0.85rem;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .status-badge:hover {
            transform: scale(1.05);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-submitted {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .status-delivered {
            background-color: #d4edda;
            color: #155724;
        }

        .status-pending-cancel {
            background-color: #e2e3e5;
            color: #383d41;
        }

        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }

        /* Error Alert */
        .alert-container {
            margin-bottom: 1.5rem;
        }

        .alert {
            border-radius: 8px;
        }

        /* Modal Styling */
        .modal-lg {
            max-width: 80%;
        }

        .modal {
            z-index: 1055;
        }

        .modal-content {
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease-out, opacity 0.3s ease-out;
            transform: translateZ(0);
            /* Optional: Force GPU acceleration */
        }

        .modal-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }

        .modal-body {
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .modal-backdrop {
            z-index: 1050;
            background-color: rgba(0, 0, 0, 0.85);
            transition: opacity 0.3s linear;
        }

        /* Loading Spinner */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1050;
            display: none;
            justify-content: center;
            align-items: center;
        }

        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #3498db;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* DataTables Controls Styling */
        .dataTables_length,
        .dt-buttons {
            display: inline-flex;
            align-items: center;
            margin-right: 1rem;
        }

        .dt-buttons {
            margin-bottom: 0;
        }

        .dataTables_length label {
            margin-bottom: 0;
            font-weight: 500;
        }

        .dataTables_length select {
            margin-left: 0.5rem;
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            border: 1px solid #ccc;
            font-size: 0.9rem;
        }

        .dt-button {
            background-color: #007bff;
            color: white;
            border-radius: 4px;
            padding: 0.4rem 0.75rem;
            font-size: 0.9rem;
            margin-right: 0.5rem;
            border: none;
            cursor: pointer;
        }

        .dt-button:hover {
            background-color: #0056b3;
        }

        /* Retain Second Dashboard's Button Styling */
        .btn-secondary {
            color: #212529;
            background-color: #f5f6f724;
            border: 0;
        }

        .btn-secondary:hover {
            background-color: #f5f6f724;
        }

        .btn-secondary a {
            text-decoration: none;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .card {
                margin-bottom: 1.5rem;
            }

            .fs-30 {
                font-size: 1.5rem;
            }

            #shipmentTable {
                font-size: 0.8rem;
            }

            #shipmentTable th,
            #shipmentTable td {
                padding: 0.5rem;
            }
        }

        @media (max-width: 576px) {
            .card-body {
                padding: 1rem;
            }

            .fs-30 {
                font-size: 1.25rem;
            }

            .status-badge {
                font-size: 0.75rem;
                padding: 0.4rem 0.8rem;
            }
        }

        @media (max-width: 768px) {
            .card {
                margin-bottom: 1.5rem;
            }

            .fs-30 {
                font-size: 1.5rem;
            }

            #dashboardTable {
                font-size: 0.8rem;
            }

            #dashboardTable th,
            #dashboardTable td {
                padding: 0.5rem;
            }
        }

        @media (max-width: 576px) {
            .card-body {
                padding: 1rem;
            }

            .fs-30 {
                font-size: 1.25rem;
            }

            .status-badge {
                font-size: 0.75rem;
                padding: 0.4rem 0.8rem;
            }
        }

        /* Functions column */
        .fn-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 6px;
            margin: 1px;
            font-size: 14px;
            transition: opacity 0.2s, transform 0.15s;
            text-decoration: none;
            vertical-align: middle;
        }

        .fn-btn:hover {
            opacity: 0.85;
            transform: scale(1.12);
        }

        .fn-btn-info {
            background-color: #17a2b8;
            color: #fff !important;
        }

        .fn-btn-primary {
            background-color: #007bff;
            color: #fff !important;
        }

        .fn-btn-success {
            background-color: #28a745;
            color: #fff !important;
        }

        .fn-btn-warning {
            background-color: #0787ff;
            color: #212529 !important;
        }

        .fn-btn-receipt {
            background-color: #6c757d;
            color: #fff !important;
        }
    </style>

@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            @if (!$user->can('process-shipment'))
                <div class="col-md-2 mb-3 transparent">
                    <div class="card card-tale p-1 bg-warning" id="pending" style="cursor:pointer">
                        <div class="card-body p-0">
                            <p class="mb-1"><i class="fas fa-hourglass-half status-icon"></i>Pending</p>
                            <p>
                                <span class="fs-30">{{ number_format($shipments['Pending'] ?? 0) }}</span>
                                <span class="badge badge-secondary">
                                    @php
                                        $pending = $shipments['Pending'] ?? 0;
                                        $totalValue = $total ?? 0;
                                        if (!is_numeric($pending) || !is_numeric($totalValue)) {
                                            \Log::error('Non-numeric value in Pending card percentage', [
                                                'pending' => $pending,
                                                'total' => $totalValue,
                                            ]);
                                            $percentage = 0;
                                        } else {
                                            $percentage = $totalValue == 0 ? 0 : ($pending / $totalValue) * 100;
                                        }
                                    @endphp
                                    ({{ number_format($percentage, 2) }} %)
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 mb-3 transparent">
                    <div class="card p-1" id="submitted" style="cursor:pointer; background-color: #046d04">
                        <div class="card-body p-0 text-light">
                            <p class="mb-1"><i class="fas fa-check-circle status-icon"></i>Submitted</p>
                            <p>
                                <span class="fs-30">{{ number_format($shipments['Submitted'] ?? 0) }}</span>
                                <span class="badge badge-secondary">
                                    @php
                                        $submitted = $shipments['Submitted'] ?? 0;
                                        $totalValue = $total ?? 0;
                                        if (!is_numeric($submitted) || !is_numeric($totalValue)) {
                                            \Log::error('Non-numeric value in Submitted card percentage', [
                                                'submitted' => $submitted,
                                                'total' => $totalValue,
                                            ]);
                                            $percentage = 0;
                                        } else {
                                            $percentage = $totalValue == 0 ? 0 : ($submitted / $totalValue) * 100;
                                        }
                                    @endphp
                                    ({{ number_format($percentage, 2) }} %)
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <div class="col-md-2 transparent p-0">
                    <div class="card table-responsive bg-warning p-1 mb-2" style="" id="pending">
                        <div class="d-flex flex-row justify-content-between">
                            <div class="col-*"><i class="fas fa-hourglass-half status-icon"></i>Pending</div>
                            <div class="col-*">{{ number_format($shipments['Pending'] ?? 0) }}</div>
                            <div class="col-*">
                                <span style="cursor:pointer;" class="badge badge-secondary">
                                    @php
                                        $pending = $shipments['Pending'] ?? 0;
                                        $totalValue = $total ?? 0;
                                        if (!is_numeric($pending) || !is_numeric($totalValue)) {
                                            \Log::error('Non-numeric value in Pending card percentage', [
                                                'pending' => $pending,
                                                'total' => $totalValue,
                                            ]);
                                            $percentage = 0;
                                        } else {
                                            $percentage = $totalValue == 0 ? 0 : ($pending / $totalValue) * 100;
                                        }
                                    @endphp
                                    ({{ number_format($percentage, 2) }} %)
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="card bg-primary text-white p-1" style="" id="pendingSubmission">
                        <div class="d-flex flex-row justify-content-between">
                            <div class="col-*"><i class="fas fa-hourglass-half status-icon"></i>Pending Sub</div>
                            <div class="col-*">{{ number_format($shipments['PendingSubmission'] ?? 0) }}</div>
                            <div class="col-*">
                                <span style="cursor:pointer;" class="badge badge-secondary">
                                    @php
                                        $pendingSubmission = $shipments['PendingSubmission'] ?? 0;
                                        $totalValue = $total ?? 0;
                                        if (!is_numeric($pendingSubmission) || !is_numeric($totalValue)) {
                                            \Log::error('Non-numeric value in PendingSubmission card percentage', [
                                                'pendingSubmission' => $pendingSubmission,
                                                'total' => $totalValue,
                                            ]);
                                            $percentage = 0;
                                        } else {
                                            $percentage =
                                                $totalValue == 0 ? 0 : ($pendingSubmission / $totalValue) * 100;
                                        }
                                    @endphp
                                    ({{ number_format($percentage, 2) }} %)
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 mb-3 transparent">
                    <div class="card p-1" id="submitted" style="cursor:pointer; background-color: #06CF9C">
                        <div class="card-body p-0 text-light">
                            <p class="mb-1"><i class="fas fa-check-circle status-icon"></i>Submitted</p>
                            <p>
                                @php
                                    $submitted = $shipments['Submitted'] ?? 0;
                                    $pendingSubmission = $shipments['PendingSubmission'] ?? 0;
                                    if (!is_numeric($submitted) || !is_numeric($pendingSubmission)) {
                                        \Log::error('Non-numeric value in Submitted card subtraction', [
                                            'submitted' => $submitted,
                                            'pendingSubmission' => $pendingSubmission,
                                        ]);
                                        $submittedCount = 0;
                                    } else {
                                        $submittedCount = $submitted - $pendingSubmission;
                                    }
                                    $totalValue = $total ?? 0;
                                    if (!is_numeric($submitted) || !is_numeric($totalValue)) {
                                        \Log::error('Non-numeric value in Submitted card percentage', [
                                            'submitted' => $submitted,
                                            'total' => $totalValue,
                                        ]);
                                        $percentage = 0;
                                    } else {
                                        $percentage = $totalValue == 0 ? 0 : ($submitted / $totalValue) * 100;
                                    }
                                @endphp
                                <span class="fs-30">{{ number_format($submittedCount) }}</span>
                                <span class="badge badge-secondary">({{ number_format($percentage, 2) }} %)</span>
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="col-md-2 transparent p-0">
                {{-- In Transit --}}
                <div class="card p-1 mb-2" id="inTransit" style="cursor:pointer; background-color: #0d6efd;">
                    <div class="d-flex flex-row justify-content-between">
                        <div class="col-* text-white"><i class="fas fa-truck status-icon"></i>In Transit</div>
                        <div class="col-* text-white">{{ number_format($shipments['InTransit'] ?? 0) }}</div>
                        <div class="col-*">
                            <span class="badge badge-secondary">
                                @php
                                    $inTransit = $shipments['InTransit'] ?? 0;
                                    $totalValue = $total ?? 0;
                                    $percentage = $totalValue == 0 ? 0 : ($inTransit / $totalValue) * 100;
                                @endphp
                                ({{ number_format($percentage, 2) }} %)
                            </span>
                        </div>
                    </div>
                </div>
                {{-- Delivered --}}
                <div class="card bg-success p-1" id="delivered" style="cursor:pointer;">
                    <div class="d-flex flex-row justify-content-between">
                        <div class="col-* text-white"><i class="fas fa-check-circle status-icon"></i>Delivered</div>
                        <div class="col-* text-white">{{ number_format($shipments['Delivered'] ?? 0) }}</div>
                        <div class="col-*">
                            <span class="badge badge-secondary">
                                @php
                                    $delivered = $shipments['Delivered'] ?? 0;
                                    $totalValue = $total ?? 0;
                                    if (!is_numeric($delivered) || !is_numeric($totalValue)) {
                                        \Log::error('Non-numeric value in Delivered card percentage', [
                                            'delivered' => $delivered,
                                            'total' => $totalValue,
                                        ]);
                                        $percentage = 0;
                                    } else {
                                        $percentage = $totalValue == 0 ? 0 : ($delivered / $totalValue) * 100;
                                    }
                                @endphp
                                ({{ number_format($percentage, 2) }} %)
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-2 mb-3 transparent">
                <div class="card bg-secondary p-1" id="pendingCancel" style="cursor:pointer">
                    <div class="card-body p-0">
                        <p class="mb-1 text-white"><i class="fas fa-exclamation-circle status-icon"></i>Pending Cancel
                        </p>
                        <p>
                            <span class="fs-30 text-white">{{ number_format($shipments['PendingCancel'] ?? 0) }}</span>
                            <span class="badge badge-secondary">
                                @php
                                    $pendingCancel = $shipments['PendingCancel'] ?? 0;
                                    $totalValue = $total ?? 0;
                                    if (!is_numeric($pendingCancel) || !is_numeric($totalValue)) {
                                        \Log::error('Non-numeric value in PendingCancel card percentage', [
                                            'pendingCancel' => $pendingCancel,
                                            'total' => $totalValue,
                                        ]);
                                        $percentage = 0;
                                    } else {
                                        $percentage = $totalValue == 0 ? 0 : ($pendingCancel / $totalValue) * 100;
                                    }
                                @endphp
                                ({{ number_format($percentage, 2) }} %)
                            </span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-2 mb-3 transparent">
                <div class="card card-light-danger p-1" id="cancelled" style="cursor:pointer">
                    <div class="card-body p-0">
                        <p class="mb-1"><i class="fas fa-times-circle status-icon"></i>Cancelled</p>
                        <p>
                            <span class="fs-30">{{ number_format($shipments['Cancelled'] ?? 0) }}</span>
                            <span class="badge badge-secondary">
                                @php
                                    $cancelled = $shipments['Cancelled'] ?? 0;
                                    $totalValue = $total ?? 0;
                                    if (!is_numeric($cancelled) || !is_numeric($totalValue)) {
                                        \Log::error('Non-numeric value in Cancelled card percentage', [
                                            'cancelled' => $cancelled,
                                            'total' => $totalValue,
                                        ]);
                                        $percentage = 0;
                                    } else {
                                        $percentage = $totalValue == 0 ? 0 : ($cancelled / $totalValue) * 100;
                                    }
                                @endphp
                                ({{ number_format($percentage, 2) }} %)
                            </span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-2 mb-3 transparent">
                <div class="card card-tale p-1" id="all" style="cursor:pointer" onclick="checkShipmentCount()">
                    <div class="card-body p-0">
                        <p class="mb-1"><i class="fas fa-shipping-fast status-icon"></i>All Shipment</p>
                        <p>
                            @php
                                $totalValue = $total ?? 0;
                            @endphp
                            <span class="fs-30" id="totalValueDisplay">{{ number_format($totalValue) }}</span>
                        </p>
                    </div>
                </div>
            </div>

            <script>
                function checkShipmentCount() {
                    try {
                        const totalDisplayed = parseInt(@json($totalValue));
                        const table = document.querySelector('#shipmentTable');
                        const noRecordsText = table?.querySelector('td')?.textContent?.toLowerCase();

                        if (!table) {
                            console.error('Shipment table not found in DOM');
                            return;
                        }

                        const hasNoRecords = noRecordsText?.includes('no records');

                        if (totalDisplayed > 0 && hasNoRecords) {
                            console.error(
                                `Mismatch detected: card shows ${totalDisplayed} shipments, but table shows "no records found".`
                            );
                        }
                    } catch (error) {
                        vvvv
                        console.error('Error checking shipment count vs table:', error);
                    }
                }
            </script>

        </div>
    </div>

    <div id="export-shipments"></div>
    <div class="" id="pills-tabContent">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover table-striped table-condensed" id="shipmentTable">
                        <thead>
                            <th>ShipmentNo</th>
                            <th>TrackingNo</th>
                            <th>Shipper</th>
                            <th>Consignee</th>
                            <th>Chg Weight</th>
                            <th>From</th>
                            <th>To</th>
                            <th>ReceiptNo</th>
                            <th>Mode Of Pay</th>
                            <th>Transaction ID</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Service Type</th>
                            <th>Created By</th>
                            <th id="lmb">Submitted By</th>
                            <th>Functions</th>
                        </thead>
                        <tbody></tbody>
                    </table>

                    <!-- Modal -->
                    <div class="modal fade" id="trackingModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header" style="word-break: break-all;">
                                    <h5 class="modal-title" id="exampleModalLabel">Tracking Shipment :
                                        <span id="trackingNumber"></span>
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body text-wrap ">
                                    <div id="trackingMessage"></div>
                                    <div class="table-responsive table-sm">
                                        <table class="table display responsive">
                                            <thead>
                                                <tr>
                                                    <th>Location</th>
                                                    <th>Status Description</th>
                                                    <th>Date & Time</th>
                                                </tr>
                                            </thead>
                                            <tbody id="trackingData"></tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-info btn-sm" data-dismiss="modal">
                                        Close
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal for export Manual Shipment-->
                    <div class="modal fade" id="exportManual" tabindex="-1" data-backdrop="static" role="dialog"
                        aria-labelledby="exportManualLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exportManualLabel">Enter Export Manual Waybill Number
                                    </h5>
                                </div>
                                <div class="modal-body">
                                    <form id="manualWaybillForm">
                                        <input type="text" name="manualWaybillNo" id="manualWaybillNo"
                                            class="form-control form-control-sm" placeholder="e.g. KED23...">
                                    </form>
                                    <div id="waybillError" class="d-none"></div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal"
                                        id="close">Close</button>
                                    <button type="button" class="btn btn-success" id="proceed">Proceed</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Modal for local Manual Shipment-->
                    <div class="modal fade" id="localManual" tabindex="-1" data-backdrop="static" role="dialog"
                        aria-labelledby="localManualLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="localManualLabel">Enter Local Manual Waybill Number
                                    </h5>
                                </div>
                                <div class="modal-body">
                                    <form id="manualLocalWaybillForm">
                                        <input type="text" name="manualLocalWaybillNo" id="manualLocalWaybillNo"
                                            class="form-control form-control-sm" placeholder="e.g. KED23...">
                                    </form>
                                    <div id="localWaybillError" class="d-none"></div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal"
                                        id="close">Close</button>
                                    <button type="button" class="btn btn-success" id="proceedLocal">Proceed</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Modal for import Manual Shipment-->
                    <div class="modal fade" id="importManual" tabindex="-1" data-backdrop="static" role="dialog"
                        aria-labelledby="importManualLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="importManualLabel">Enter Import Manual Waybill Number
                                    </h5>
                                </div>
                                <div class="modal-body">
                                    <form id="importManualWaybillForm">
                                        <input type="text" name="importManualWaybillNo" id="importManualWaybillNo"
                                            class="form-control form-control-sm"
                                            placeholder="e.g. KEI23...0r ARI123 or 7689123">
                                    </form>
                                    <div id="importwaybillError" class="d-none"></div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal"
                                        id="close">Close</button>
                                    <button type="button" class="btn btn-success" id="proceedImport">Proceed</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">...</div>
        <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">...</div>
    </div>
@endsection

@section('scripts')
    <script>
        $(function() {
            let user_profile = @json($user->userProfile);
            let choice = @json(auth()->user()->can('process-shipment') ? true : false);
            if (!choice) {
                $('#lmb').hide();
            } else {
                $('#lmb').show();
            }

            let today = new Date();
            let dd = String(today.getDate()).padStart(2, '0');
            let mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
            let yyyy = today.getFullYear();

            today = mm + '_' + dd + '_' + yyyy;

            let shipmentTable = $('#shipmentTable').DataTable({
                "order": [
                    [0, 'desc'],
                    [7, 'desc'],
                    [11, 'desc']
                ],
                processing: true,
                stateSave: true,
                scrollX: true,
                autoWidth: false,
                scrollCollapse: true,
                bPaginate: true,
                ajax: '{!! route('shipmentTable.data') !!}',
                fixedColumns: {
                    left: 1,
                    right: 1
                },
                "search": {
                    "regex": true
                },
                buttons: [{
                        extend: 'colvis',
                        text: '<a href="#">Column Visibility</a>',
                        columns: ':not(.noVis)',
                        columnText: function(dt, idx, title) {
                            return title;
                        },
                    },
                    {
                        text: '<img src="https://img.icons8.com/fluency/20/000000/microsoft-excel-2019.png"/>',
                        extend: 'excel',
                        title: 'FIT_EXPRESS_REPORT_' + today,
                    },
                ],
                columns: [{
                        data: 'ShipmentNo',
                        name: 'ShipmentNo',
                    },
                    {
                        data: 'TrackingNo',
                        name: 'TrackingNo',
                    },
                    {
                        data: 'Shipper',
                        name: 'Shipper',
                    },
                    {
                        data: 'Consignee',
                        name: 'Consignee',
                    },
                    {
                        data: 'Chg_Weight',
                        name: 'Chg_Weight',
                    },
                    {
                        data: 'From',
                        name: 'From',
                    },
                    {
                        data: 'To',
                        name: 'To',
                    },
                    {
                        data: 'ReceiptNo',
                        name: 'ReceiptNo',
                    },
                    {
                        data: 'Mode_Of_Pay',
                        name: 'Mode_Of_Pay',
                    },
                    {
                        data: 'Transaction_ID',
                        name: 'Transaction_ID',
                    },
                    {
                        data: 'Amount',
                        name: 'Amount',
                    },
                    {
                        data: 'Status',
                        name: 'Status',
                    },
                    {
                        data: 'Service_Type',
                        name: 'Service_Type',
                    },
                    {
                        data: 'Created_By',
                        name: 'Created_By',
                    },
                    {
                        data: 'LastModified_By',
                        name: 'LastModified_By',
                    },
                    {
                        data: 'Functions',
                        name: 'Functions',
                        orderable: false,
                        searchable: false
                    },
                ],
                columnDefs: [{
                        targets: 1,
                        className: 'noVis'
                    },
                    {
                        targets: 0,
                        className: 'noVis'
                    },
                    {
                        targets: 14,
                        visible: choice
                    }
                ],
                initComplete: function() {
                    $("#shipmentTable_length").css('width', 'auto');
                    let create_shipment = `{{ $user->can('create-shipment') }}`;
                    if (create_shipment) {
                        $("#shipmentTable_filter").append(
                            `<div class="dropdown show float-right ml-2 ml-0">
                                <a class="btn btn-primary btn-sm dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-plus"></i>  New
                                </a>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                    @if (Auth::User()->can('create-digital-waybill'))
                                        <a class="dropdown-item pt-1" href="{{ URL::SignedRoute('shipment.create', ['shipmentType' => 'Export']) }}"><i
                                            class="mdi mdi-airplane-takeoff" style="font-size: 18px; padding-right: 10px;"></i> Export Digital</a>
                                    @endif
                                    @if (Auth::User()->can('create-manual-waybill'))
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item pt-1" href="{{ URL::SignedRoute('shipment.create', ['shipmentType' => 'ExportManual']) }}" data-toggle="modal" data-target="#exportManual"><i class="mdi mdi-airplane-takeoff" style="font-size: 18px; padding-right: 10px;"></i> Export Manual</a>
                                    @endif
                                    @if (Auth::User()->can('create-local-manual-waybill'))
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item pt-0 pb-3" href="{{ URL::SignedRoute('shipment.create', ['shipmentType' => 'Local']) }}" data-toggle="modal" data-target="#localManual"><i class="mdi mdi-truck-delivery" style="font-size: 18px; padding-right: 10px;"></i> Local Manual</a>
                                    @endif
                                    @if (Auth::User()->can('create-local-digital-waybill'))
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item pt-0 pb-3" href="{{ URL::SignedRoute('shipment.create', ['shipmentType' => 'LocalD']) }}"><i class="mdi mdi-truck-delivery" style="font-size: 18px; padding-right: 10px;"></i> Local Digital</a>
                                    @endif
                                    @if (Auth::User()->can('create-import-waybill'))
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item pt-0 pb-3" href="{{ URL::SignedRoute('shipment.create', ['shipmentType' => 'Import']) }}" data-toggle="modal" data-target="#importManual"><i class="mdi mdi-airplane-landing" style="font-size: 18px; padding-right: 10px;"></i> Import Manual</a>
                                    @endif
                                </div>
                            </div>`
                        );
                    }
                }
            });

            function track(response) {
                $('.overlay').hide();
                $('#trackingModal').modal('show');
                $('#trackingData').empty();
                $('#trackingNumber').html(response.trackingNumber);
                console.log("Providers:-", response.provider);

                if (response.provider === 'ARA') {
                    if (!Array.isArray(response.track.Value.TrackingResult)) {
                        $('#trackingData').append('<tr><td>' + response.track.Value.TrackingResult.UpdateLocation +
                            '</td><td>' +
                            response.track.Value.TrackingResult.UpdateDescription + '</td><td>' +
                            new Date(response.track.Value.TrackingResult.UpdateDateTime).toLocaleString() +
                            '</td></tr>');
                    } else {
                        $.each(response.track.Value.TrackingResult, function(index, value) {
                            $('#trackingData').append('<tr><td>' + value.UpdateLocation + '</td><td>' +
                                value.UpdateDescription + '</td><td>' +
                                new Date(value.UpdateDateTime).toLocaleString() + '</td></tr>');
                        });
                    }
                } else if (response.provider === 'FED') {
                    if (!response.status) {
                        $('#trackingData').append('<div class="text-' + (response.statusCode ?? 'black') + '">' +
                            response.title + '<br>' + response.message + '</div>');
                    } else {
                        $.each(response.track, function(index, value) {
                            $('#trackingData').append('<tr><td>' + value.location + '</td><td>' + value
                                .description + '</td><td>' + value.timestamp + '</td></tr>');
                        });
                    }
                } else if (response.provider === 'SKY') {
                    if (!response.status) {
                        $('#trackingData').append('<div class="text-' + (response.statusCode ?? 'black') + '">' +
                            response.title + '<br>' + response.message + '</div>');
                    } else {
                        $.each(response.track, function(index, value) {
                            $('#trackingData').append('<tr><td>' + value.TrackingLocation + '</td><td>' +
                                value.TrackingResult + '</td><td>' + value.TrackingDateTime +
                                '</td></tr>');
                        });
                    }
                } else if (response.provider === 'EMX') {
                    if (!response.status) {
                        $('#trackingData').append('<div class="text-' + (response.statusCode ?? 'black') + '">' +
                            response.title + '<br>' + response.message + '</div>');
                    } else {
                        $.each(response.track, function(index, event) {
                            $('#trackingData').append('<tr><td>' + event.locationEn + '</td><td>' + event
                                .status.descriptionEn + '</td><td>' + event.timeStamp + '</td></tr>');
                        });
                    }
                } else if (response.provider === 'UPS') {
                    if (Array.isArray(response.track) && response.track.length > 0) {
                        response.track.forEach(function(activity) {
                            const location = activity.location.address ?
                                `${activity.location.address.city}, ${activity.location.address.countryCode}` :
                                'Location Unknown';
                            const statusDescription = activity.status ?
                                activity.status.description : 'Status Unknown';
                            const date = activity.date || 'N/A';
                            const time = activity.time || 'N/A';
                            const formattedDate = date !== 'N/A' ?
                                `${date.slice(0, 4)}-${date.slice(4, 6)}-${date.slice(6)}` : date;
                            const formattedTime = time !== 'N/A' ?
                                `${time.slice(0, 2)}:${time.slice(2, 4)}:${time.slice(4)}` : time;
                            $('#trackingData').append('<tr><td>' + location + '</td><td>' +
                                statusDescription + '</td><td>' +
                                formattedDate + ' ' + formattedTime + '</td></tr>');
                        });
                    } else {
                        $('#trackingData').append(
                            '<tr><td colspan="3">No tracking information available.</td></tr>');
                    }
                }
            }

            shipmentTable.on('click', '.track', function() {
                let tracking_number = $(this).attr('id');
                $('.overlay').show();
                $.ajax({
                    url: '/tracking/' + tracking_number,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        track(response);
                    },
                    error: function(error) {
                        console.log(error);
                    }
                });
            });

            function convertTZ(date, tzString) {
                return new Date((typeof date === "string" ? new Date(date) : date).toLocaleString("en-US", {
                    timeZone: tzString
                }));
            }

            let export_filename = 'Search-' + today;
            new $.fn.dataTable.Buttons(shipmentTable, {
                buttons: [{
                        extend: 'colvis',
                        text: '<a href="#">Column Visibility</a>',
                        columns: ':not(.noVis)',
                        columnText: function(dt, idx, title) {
                            return title;
                        },
                    },
                    {
                        text: '<img src="https://img.icons8.com/fluency/20/000000/microsoft-excel-2019.png"/>',
                        extend: 'excel',
                        title: 'FIT_EXPRESS_REPORT_' + today,
                    },
                ]
            });

            shipmentTable.buttons(0, null).container().addClass('ml-1').appendTo('#shipmentTable_length');

            let process_shipment = `{{ $user->can('process-shipment') }}`;
            if (process_shipment) {
                searchTable('PendingSubmission');
            } else {
                searchTable('Pending');
            }

            $('#all').on('click', function() {
                searchTable('');
            });

            $('#pending').on('click', function() {
                searchTable('Pending');
            });

            $('#pendingSubmission').on('click', function() {
                searchTable('PendingSubmission');
            });

            $('#submitted').on('click', function() {
                searchTable('Submitted');
            });
            $('#inTransit').on('click', function() {
                searchTable('InTransit');
            });
            $('#delivered').on('click', function() {
                searchTable('Delivered');
            });
            $('#cancelled').on('click', function() {
                searchTable('Cancelled');
            });
            $('#pendingCancel').on('click', function() {
                searchTable('PendingCancel');
            });

            function searchTable(param) {
                shipmentTable.column(11).search(param, true, true, true).draw();
            }

            $('input[search]').addClass('form-control form-control-sm');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#proceed').click(function() {
                let waybillno = $('#manualWaybillNo').val();
                waybillno = waybillno.toUpperCase();
                $('#manualWaybillNo').val(waybillno);
                const regex = /^.{1,18}$/;
                let testMatch = regex.test(waybillno);

                if (waybillno == '' || waybillno == undefined) {
                    $('#manualWaybillNo').addClass('is-invalid');
                    $('#waybillError').removeClass('d-none').html(
                        '<span class="text-helper text-sm text-danger">Waybill Number is required</span>'
                    );
                } else if (waybillno.length < 8) {
                    $('#manualWaybillNo').addClass('is-invalid');
                    $('#waybillError').removeClass('d-none').html(
                        '<span class="text-helper text-sm text-danger">Kindly recheck the waybill number.</span>'
                    );
                } else if (!testMatch) {
                    $('#manualWaybillNo').addClass('is-invalid');
                    $('#waybillError').removeClass('d-none').html(
                        '<span class="text-helper text-sm text-danger">Not Recognized Waybill Number.</span>'
                    );
                } else {
                    $('#manualWaybillNo').removeClass('is-invalid').prop('disabled', 'true');
                    $('#waybillError').removeClass('d-none').html('Validating ...');
                    $('#proceed').prop('disable', true);

                    $.ajax({
                        url: `{{ route('validate.manualWaybill') }}`,
                        type: 'POST',
                        data: {
                            'waybillID': waybillno
                        },
                        dataType: 'json',
                        success: function(response) {
                            $('#manualWaybillNo').prop('disabled', false);

                            if (response[0]) {
                                location.href = '/shipment/create/ExportManual/?waybillno=' +
                                    waybillno;
                            } else {
                                $('#proceed').prop('disable', false);
                                $('#waybillError').html(response[1]);
                            }
                        },
                        error: function(error) {
                            console.log(error);
                        }
                    });
                }
            });

            $('#proceedLocal').click(function() {
                const waybillno = $('#manualLocalWaybillNo').val();
                const regex = /^KED\d*$/;
                let testMatch = regex.test(waybillno);

                if (waybillno == '' || waybillno == undefined) {
                    $('#manualLocalWaybillNo').addClass('is-invalid');
                    $('#localWaybillError').removeClass('d-none').html(
                        '<span class="text-helper text-sm text-danger">Waybill Number is required</span>'
                    );
                } else if (waybillno.length < 8) {
                    $('#manualLocalWaybillNo').addClass('is-invalid');
                    $('#localWaybillError').removeClass('d-none').html(
                        '<span class="text-helper text-sm text-danger">Kindly recheck the waybill number.</span>'
                    );
                } else if (!testMatch) {
                    $('#manualLocalWaybillNo').addClass('is-invalid');
                    $('#localWaybillError').removeClass('d-none').html(
                        '<span class="text-helper text-sm text-danger">Not Recognized Waybill Number.</span>'
                    );
                } else {
                    $('#manualLocalWaybillNo').removeClass('is-invalid').prop('disabled', 'true');
                    $('#localWaybillError').removeClass('d-none').html('Validating ...');
                    $('#proceedLocal').prop('disable', true);

                    $.ajax({
                        url: `{{ route('validate.manualWaybill') }}`,
                        type: 'POST',
                        data: {
                            'waybillID': waybillno
                        },
                        dataType: 'json',
                        success: function(response) {
                            $('#manualLocalWaybillNo').prop('disabled', false);

                            if (response[0]) {
                                location.href = '/shipment/create/Local/?waybillno=' +
                                    waybillno;
                            } else {
                                $('#proceedLocal').prop('disable', false);
                                $('#localWaybillError').html(response[1]);
                            }
                        },
                        error: function(error) {
                            console.log(error);
                        }
                    });
                }
            });

            $('#proceedImport').click(function() {
                let waybillno = $('#importManualWaybillNo').val();
                waybillno = waybillno.toUpperCase();
                $('#importManualWaybillNo').val(waybillno);

                const regex = /^.{1,18}$/;
                let testMatch = regex.test(waybillno);

                if (waybillno == '' || waybillno == undefined) {
                    $('#importManualWaybillNo').addClass('is-invalid');
                    $('#importwaybillError').removeClass('d-none').html(
                        '<span class="text-helper text-sm text-danger">Waybill Number is required</span>'
                    );
                } else if (waybillno.length < 8) {
                    $('#importManualWaybillNo').addClass('is-invalid');
                    $('#importwaybillError').removeClass('d-none').html(
                        '<span class="text-helper text-sm text-danger">Kindly recheck the waybill number.</span>'
                    );
                } else if (!testMatch) {
                    $('#importManualWaybillNo').addClass('is-invalid');
                    $('#importwaybillError').removeClass('d-none').html(
                        '<span class="text-helper text-sm text-danger">Not Recognized Waybill Number.</span>'
                    );
                } else {
                    $('#importManualWaybillNo').removeClass('is-invalid').prop('disabled', 'true');
                    $('#importwaybillError').removeClass('d-none').html('Validating ...');
                    $('#proceedImport').prop('disable', true);

                    $.ajax({
                        url: `{{ route('validate.manualWaybill') }}`,
                        type: 'POST',
                        data: {
                            'waybillID': waybillno
                        },
                        dataType: 'json',
                        success: function(response) {
                            $('#importManualWaybillNo').prop('disabled', false);

                            if (response[0]) {
                                location.href = '/shipment/create/Import/?waybillno=' +
                                    waybillno;
                            } else {
                                $('#proceedImport').prop('disable', false);
                                $('#importwaybillError').html(response[1]);
                            }
                        },
                        error: function(error) {
                            console.log(error);
                        }
                    });
                }
            });

            $('#close').click(function() {
                $('#importManualWaybillForm')[0].reset();
                $('#importManualWaybillNo').removeClass('is-invalid').prop('disabled', false);
                $('#importwaybillError').addClass('d-none').html('');
                $('#proceedImport').prop('disable', false);
            });

            $(document).on('click', '.mark-in-transit', function() {
                const id = $(this).data('id');
                const awb = $(this).data('awb');
                const btn = $(this);

                swal({
                    title: "Mark as In Transit",
                    text: "Mark shipment " + awb + " as In Transit?",
                    icon: "info",
                    buttons: {
                        cancel: "Cancel",
                        confirm: "Mark In Transit"
                    },
                    dangerMode: false,
                }).then((willMark) => {
                    if (willMark) {
                        btn.prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin"></i>');

                        $.ajax({
                            url: '/shipment/mark-in-transit/' + id,
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                swal({
                                    title: "Success!",
                                    text: response.message,
                                    icon: "success",
                                    button: "OK"
                                }).then(() => {
                                    location.reload();
                                });
                            },
                            error: function(xhr) {
                                const error = xhr.responseJSON?.message ||
                                    'Failed to mark as In Transit';
                                swal({
                                    title: "Error",
                                    text: error,
                                    icon: "error",
                                    button: "OK"
                                });
                                btn.prop('disabled', false).html(
                                    '<i class="mdi mdi-truck-fast"></i>');
                            }
                        });
                    }
                });
            });
            // Add this inside $(function() { ... }) block, after your existing code

            $(document).on('click', '.mark-delivered', function() {
                const id = $(this).data('id');
                const awb = $(this).data('awb');
                const btn = $(this);

                swal({
                    title: "Mark as Delivered",
                    text: "Mark shipment " + awb + " as Delivered?",
                    icon: "warning",
                    buttons: {
                        cancel: "Cancel",
                        confirm: "Mark Delivered"
                    },
                    dangerMode: false,
                }).then((willMark) => {
                    if (willMark) {
                        btn.prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin"></i>');

                        $.ajax({
                            url: '/shipment/mark-delivered/' + id,
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                swal({
                                    title: "Success!",
                                    text: response.message,
                                    icon: "success",
                                    button: "OK"
                                }).then(() => {
                                    location.reload();
                                });
                            },
                            error: function(xhr) {
                                const error = xhr.responseJSON?.message ||
                                    'Failed to mark as delivered';
                                swal({
                                    title: "Error",
                                    text: error,
                                    icon: "error",
                                    button: "OK"
                                });
                                btn.prop('disabled', false).html(
                                    '<i class="mdi mdi-check-circle"></i>');
                            }
                        });
                    }
                });
            });



        });
    </script>
@endsection
