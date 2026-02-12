@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/tcra/tcra.css') }}">
@endsection

@section('content')
    <div class="container-fluid">
        <!-- Add this after the page header, around line 10 -->
        <div class="row mb-3">
            <div class="col-12">
                <h3 class="page-title">
                    <i class="mdi mdi-file-document-outline"></i> TCRA Dashboard - All Shipments
                </h3>
                <div class="float-right">
                    <button class="btn btn-primary" id="snapshotBtn">
                        <i class="mdi mdi-calendar-check"></i> Daily Snapshot Verification
                    </button>
                </div>
            </div>
        </div>

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong><i class="mdi mdi-alert-circle"></i> Error!</strong> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong><i class="mdi mdi-check-circle"></i> Success!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <!-- Statistics Cards -->
        <div class="row justify-content-start mb-3">
            <!-- Pending -->
            <div class="col-md-3 col-lg-3 col-xl-auto p-1 m-0 flex-fill">
                <div class="card bg-pending order-card mb-1" data-status="Pending" style="cursor: pointer;">
                    <div class="card-block">
                        <div class="order-card-icon">
                            <i class="mdi mdi-clock-alert-outline"></i>
                        </div>
                        <div class="order-card-content">
                            <h6>PENDING</h6>
                            <h2>{{ $stats['pending'] }}</h2>
                            <p>Awaiting Submission</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Failed -->
            <div class="col-md-3 col-lg-3 col-xl-auto p-1 m-0 flex-fill">
                <div class="card bg-failed order-card mb-1" data-status="Failed" style="cursor: pointer;">
                    <div class="card-block">
                        <div class="order-card-icon">
                            <i class="mdi mdi-alert-circle-outline"></i>
                        </div>
                        <div class="order-card-content">
                            <h6>FAILED</h6>
                            <h2>{{ $stats['failed'] }}</h2>
                            <p>Need Re-submission</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submitted -->
            <div class="col-md-3 col-lg-3 col-xl-auto p-1 m-0 flex-fill">
                <div class="card bg-submitted order-card mb-1" data-status="Success" style="cursor: pointer;">
                    <div class="card-block">
                        <div class="order-card-icon">
                            <i class="mdi mdi-check-circle-outline"></i>
                        </div>
                        <div class="order-card-content">
                            <h6>SUBMITTED</h6>
                            <h2>{{ $stats['submitted'] }}</h2>
                            <p>Successfully Submitted</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total -->
            <div class="col-md-3 col-lg-3 col-xl-auto p-1 m-0 flex-fill">
                <div class="card bg-total order-card mb-1" data-status="all" style="cursor: pointer;">
                    <div class="card-block">
                        <div class="order-card-icon">
                            <i class="mdi mdi-package-variant-closed"></i>
                        </div>
                        <div class="order-card-content">
                            <h6>TOTAL SHIPMENTS</h6>
                            <h2>{{ $stats['total'] }}</h2>
                            <p>Last 3 Months</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="row mb-3">
            <div class="col-md-3">
                <select class="form-control" id="shipmentTypeFilter">
                    <option value="all">All Types</option>
                    <option value="Import">Import</option>
                    <option value="Export">Export</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-control" id="statusFilter">
                    <option value="all">All Statuses</option>
                    <option value="Pending">Pending</option>
                    <option value="Failed">Failed</option>
                    <option value="Success">Success</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control" id="searchBox" placeholder="Search AWB, Shipper, Consignee...">
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control" id="dateFrom" value="{{ $dateFrom ?? '' }}">
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control" id="dateTo" value="{{ $dateTo ?? '' }}">
            </div>
        </div>

        <!-- Table -->
        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-sm w-100" id="tcraTable">
                        <thead style="background-color: #0d47a1; color: #fff;">
                            <tr>
                                <th>AWB</th>
                                <th>Shipper</th>
                                <th>Consignee</th>
                                <th>Type</th>
                                <th>Origin</th>
                                <th>Destination</th>
                                <th>Weight/Pcs</th>
                                <th>TCRA Status</th>
                                <th>Submitted</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($shipments as $shipment)
                                <tr>
                                    <td>
                                        <span class="awb-main">{{ $shipment->MasterAirwayBill }}</span>
                                        @if ($shipment->HouseAirwayBill && $shipment->HouseAirwayBill !== '-')
                                            <br><small class="text-muted">{{ $shipment->HouseAirwayBill }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $shipment->Shipper }}</td>
                                    <td>{{ $shipment->Consignee }}</td>
                                    <td>
                                        @if ($shipment->ShipmentType === 'Import')
                                            <span class="badge badge-danger"><i class="mdi mdi-arrow-down-bold"></i>
                                                Import</span>
                                        @else
                                            <span class="badge badge-success"><i class="mdi mdi-arrow-up-bold"></i>
                                                Export</span>
                                        @endif
                                    </td>
                                    <td>{{ $shipment->Origin }}</td>
                                    <td>{{ $shipment->Destination }}</td>
                                    <td>
                                        <strong>{{ number_format($shipment->Weight ?? 0, 2) }}</strong> kg
                                        <br><small>{{ $shipment->Pieces ?? 0 }} pcs</small>
                                    </td>
                                    <td>
                                        @if ($shipment->TCRAStatus === 'Pending')
                                            <span class="badge badge-warning"><i class="mdi mdi-clock-outline"></i>
                                                Pending</span>
                                        @elseif($shipment->TCRAStatus === 'Success')
                                            <span class="badge badge-success"><i class="mdi mdi-check-circle"></i>
                                                Success</span>
                                        @elseif($shipment->TCRAStatus === 'Failed')
                                            <span class="badge badge-danger"><i class="mdi mdi-close-circle"></i>
                                                Failed</span>
                                        @else
                                            <span class="badge badge-secondary">Unknown</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($shipment->TCRASubmittedOn)
                                            {{ \Carbon\Carbon::parse($shipment->TCRASubmittedOn)->format('Y-m-d') }}
                                            <br><small>{{ \Carbon\Carbon::parse($shipment->TCRASubmittedOn)->format('H:i:s') }}</small>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            @if ($shipment->TCRAStatus === 'Pending' || $shipment->TCRAStatus === 'Failed')
                                                <button class="btn btn-sm btn-primary submit-btn"
                                                    data-id="{{ $shipment->Id }}"
                                                    data-awb="{{ $shipment->MasterAirwayBill }}" title="Submit to TCRA">
                                                    <i class="mdi mdi-send"></i>
                                                </button>
                                            @endif
                                            <button class="btn btn-sm btn-info view-json-btn"
                                                data-id="{{ $shipment->Id }}" title="View JSON">
                                                <i class="mdi mdi-code-json"></i>
                                            </button>
                                            <button class="btn btn-sm btn-success view-response-btn"
                                                data-id="{{ $shipment->Id }}" title="View Response">
                                                <i class="mdi mdi-eye"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $shipments->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- View JSON Modal -->
    <div class="modal fade" id="viewJsonModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="mdi mdi-code-json"></i> TCRA JSON Payload
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <pre id="jsonContent"
                        style="background: #f5f5f5; padding: 15px; border-radius: 5px; max-height: 500px; overflow-y: auto;"></pre>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="mdi mdi-close"></i> Close
                    </button>
                </div>
            </div>
        </div>




    </div>

    <!-- View Response Modal -->
    <div class="modal fade" id="viewResponseModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">
                        <i class="mdi mdi-file-document"></i> TCRA Response Details
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="responseDetails"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="mdi mdi-close"></i> Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Snapshot Verification Modal -->
    <div class="modal fade" id="snapshotModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content snapshot-modal">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="mdi mdi-calendar-check"></i> Daily Snapshot Verification
                    </h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Date Selector -->
                    <div class="snapshot-filters">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="filter-label">
                                        <i class="mdi mdi-calendar"></i> Select Date
                                    </label>
                                    <input type="date" class="form-control" id="snapshotDate"
                                        value="{{ date('Y-m-d', strtotime('-1 day')) }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="filter-label">
                                        <i class="mdi mdi-office-building"></i> Office Code
                                    </label>
                                    <select class="form-control" id="snapshotOffice">
                                        <option value="AR">AR - Main Office</option>
                                        {{-- <option value="TZ">TZ - Tanzania</option> --}}
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="filter-label">&nbsp;</label>
                                    <button class="btn btn-primary btn-block load-btn" id="loadSnapshotBtn">
                                        <i class="mdi mdi-magnify"></i> Load Snapshot Data
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Loading Indicator -->
                    <div id="snapshotLoading" class="loading-container" style="display: none;">
                        <div class="loading-spinner">
                            <i class="mdi mdi-loading mdi-spin"></i>
                        </div>
                        <p class="loading-text">Loading snapshot data...</p>
                    </div>

                    <!-- Summary Cards -->
                    <div id="snapshotSummary" style="display: none;">
                        <div class="summary-cards">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="stat-card stat-card-info">
                                        <div class="stat-icon">
                                            <i class="mdi mdi-package-variant"></i>
                                        </div>
                                        <div class="stat-content">
                                            <h6 class="stat-label">Total Shipments</h6>
                                            <h3 class="stat-value" id="totalShipments">0</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="stat-card stat-card-success">
                                        <div class="stat-icon">
                                            <i class="mdi mdi-check-circle"></i>
                                        </div>
                                        <div class="stat-content">
                                            <h6 class="stat-label">Verified by TCRA</h6>
                                            <h3 class="stat-value" id="verifiedCount">0</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="stat-card stat-card-warning">
                                        <div class="stat-icon">
                                            <i class="mdi mdi-alert-circle"></i>
                                        </div>
                                        <div class="stat-content">
                                            <h6 class="stat-label">Missing from TCRA</h6>
                                            <h3 class="stat-value" id="missingCount">0</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="stat-card stat-card-primary">
                                        <div class="stat-icon">
                                            <i class="mdi mdi-clock-outline"></i>
                                        </div>
                                        <div class="stat-content">
                                            <h6 class="stat-label">Last Snapshot</h6>
                                            <small class="stat-timestamp" id="lastSnapshot">Never</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="action-buttons">
                            <button class="btn btn-success action-btn" id="submitSnapshotBtn">
                                <i class="mdi mdi-send"></i> Submit Snapshot to TCRA
                            </button>
                            <button class="btn btn-warning action-btn" id="resubmitMissingBtn" style="display: none;">
                                <i class="mdi mdi-refresh"></i> Resubmit Missing Shipments
                            </button>
                        </div>

                        <!-- Tabs -->
                        <div class="snapshot-tabs">
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-toggle="tab" href="#verifiedTab">
                                        <i class="mdi mdi-check-circle"></i> Verified
                                        <span class="badge badge-success" id="verifiedTabCount">0</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#missingTab">
                                        <i class="mdi mdi-alert-circle"></i> Missing
                                        <span class="badge badge-warning" id="missingTabCount">0</span>
                                    </a>
                                </li>
                            </ul>

                            <!-- Tab Content -->
                            <div class="tab-content">
                                <!-- Verified Tab -->
                                <div id="verifiedTab" class="tab-pane fade show active">
                                    <div class="table-responsive snapshot-table">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Message ID</th>
                                                    <th>Tracking Number</th>
                                                    <th>Submitted On</th>
                                                    <th>TCRA Receipt</th>
                                                </tr>
                                            </thead>
                                            <tbody id="verifiedTableBody">
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">No data loaded</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Missing Tab -->
                                <div id="missingTab" class="tab-pane fade">
                                    <div class="table-responsive snapshot-table">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th width="40">
                                                        <input type="checkbox" id="selectAllMissing"
                                                            class="custom-checkbox">
                                                    </th>
                                                    <th>Message ID</th>
                                                    <th>Tracking Number</th>
                                                    <th>Submitted On</th>
                                                    <th>Status</th>
                                                    <th width="100">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="missingTableBody">
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted">No data loaded</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="mdi mdi-close"></i> Close
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // Stat card click filtering
            // $('.stat-card').click(function() {
            //     const status = $(this).data('status');
            //     $('#statusFilter').val(status);
            //     applyFilters();
            // });

            $('.order-card').click(function() {
                const status = $(this).data('status');
                $('#statusFilter').val(status);
                applyFilters();
            });


            // Submit button
            $(document).on('click', '.submit-btn', function() {
                const id = $(this).data('id');
                const awb = $(this).data('awb');
                const btn = $(this);

                swal({
                    title: "Confirm Submission",
                    text: "Submit shipment " + awb + " to TCRA?",
                    icon: "warning",
                    buttons: {
                        cancel: "Cancel",
                        confirm: "Submit"
                    },
                    dangerMode: false,
                }).then((willSubmit) => {
                    if (willSubmit) {
                        btn.prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin"></i>');

                        $.ajax({
                            url: '/tcra/submit/' + id,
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
                                    'Submission failed';
                                swal({
                                    title: "Error",
                                    text: error,
                                    icon: "error",
                                    button: "OK"
                                });
                                btn.prop('disabled', false).html(
                                    '<i class="mdi mdi-send"></i>');
                            }
                        });
                    }
                });
            });

            // View JSON button
            $(document).on('click', '.view-json-btn', function() {
                const id = $(this).data('id');

                $.ajax({
                    url: '/tcra/view-json/' + id,
                    method: 'GET',
                    success: function(response) {
                        $('#jsonContent').text(response.formatted);
                        $('#viewJsonModal').modal('show');
                    },
                    error: function(xhr) {
                        alert('Error loading JSON: ' + (xhr.responseJSON?.error ||
                            'Unknown error'));
                    }
                });
            });

            // View response button
            $(document).on('click', '.view-response-btn', function() {
                const id = $(this).data('id');

                $.ajax({
                    url: '/tcra/view-response/' + id,
                    method: 'GET',
                    success: function(response) {
                        let html = '<div class="container-fluid">';
                        html += '<div class="row mb-3">';
                        html +=
                            '<div class="col-6"><strong>Status:</strong> <span class="badge badge-' +
                            (response.status === 'Success' ? 'success' : 'danger') + '">' +
                            response.status + '</span></div>';
                        html += '<div class="col-6"><strong>Response Code:</strong> ' + (
                            response.responseCode || 'N/A') + '</div>';
                        html += '</div>';
                        html += '<div class="row mb-3">';
                        html += '<div class="col-6"><strong>Receipt No:</strong> ' + (response
                            .receiptNo || 'N/A') + '</div>';
                        html += '<div class="col-6"><strong>Message ID:</strong> ' + (response
                            .messageId || 'N/A') + '</div>';
                        html += '</div>';
                        html += '<div class="row mb-3">';
                        html += '<div class="col-12"><strong>Submitted:</strong> ' + (response
                            .submittedOn || 'N/A') + '</div>';
                        html += '</div>';
                        html += '<div class="row mb-3">';
                        html += '<div class="col-12"><strong>Remark:</strong><br>' + (response
                            .remark || 'No remarks') + '</div>';
                        html += '</div>';

                        if (response.json) {
                            html += '<div class="row">';
                            html += '<div class="col-12"><strong>Full Response:</strong><br>';
                            html +=
                                '<pre style="background: #f5f5f5; padding: 10px; border-radius: 5px; max-height: 300px; overflow-y: auto;">' +
                                response.formatted + '</pre>';
                            html += '</div></div>';
                        }
                        html += '</div>';

                        $('#responseDetails').html(html);
                        $('#viewResponseModal').modal('show');
                    },
                    error: function(xhr) {
                        alert('Error loading response: ' + (xhr.responseJSON?.error ||
                            'Unknown error'));
                    }
                });
            });

            // Apply filters function
            function applyFilters() {
                const shipmentType = $('#shipmentTypeFilter').val();
                const status = $('#statusFilter').val();
                const search = $('#searchBox').val();
                const dateFrom = $('#dateFrom').val();
                const dateTo = $('#dateTo').val();

                let url = '{{ route('tcra.index') }}?';
                if (shipmentType !== 'all') url += 'shipment_type=' + shipmentType + '&';
                if (status !== 'all') url += 'status=' + status + '&';
                if (search) url += 'search=' + search + '&';
                if (dateFrom) url += 'date_from=' + dateFrom + '&';
                if (dateTo) url += 'date_to=' + dateTo;

                window.location.href = url;
            }

            // Filter change listeners
            $('#shipmentTypeFilter, #statusFilter').change(function() {
                applyFilters();
            });

            $('#searchBox').on('keypress', function(e) {
                if (e.which === 13) {
                    applyFilters();
                }
            });

            $('#dateFrom, #dateTo').change(function() {
                applyFilters();
            });
            // Snapshot functionality
            $('#snapshotBtn').click(function() {
                $('#snapshotModal').modal('show');
            });

            // Load snapshot data
            $('#loadSnapshotBtn').click(function() {
                const date = $('#snapshotDate').val();
                const office = $('#snapshotOffice').val();

                if (!date) {
                    alert('Please select a date');
                    return;
                }

                $('#snapshotLoading').show();
                $('#snapshotSummary').hide();

                $.ajax({
                    url: '/tcra/snapshot/load',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        date: date,
                        office: office
                    },
                    success: function(response) {
                        displaySnapshotData(response);
                    },
                    error: function(xhr) {
                        alert('Error loading snapshot: ' + (xhr.responseJSON?.message ||
                            'Unknown error'));
                        $('#snapshotLoading').hide();
                    }
                });
            });

            function displaySnapshotData(data) {
                $('#snapshotLoading').hide();
                $('#snapshotSummary').show();

                // Update summary
                $('#totalShipments').text(data.total);
                $('#verifiedCount').text(data.verified.length);
                $('#missingCount').text(data.missing.length);
                $('#verifiedTabCount').text(data.verified.length);
                $('#missingTabCount').text(data.missing.length);
                $('#lastSnapshot').text(data.last_snapshot || 'Never');

                // Show/hide resubmit button
                if (data.missing.length > 0) {
                    $('#resubmitMissingBtn').show();
                } else {
                    $('#resubmitMissingBtn').hide();
                }

                // Populate verified table
                let verifiedHtml = '';
                if (data.verified.length === 0) {
                    verifiedHtml = '<tr><td colspan="4" class="text-center">No verified shipments</td></tr>';
                } else {
                    data.verified.forEach(item => {
                        verifiedHtml += `
                <tr>
                    <td><small>${item.message_id}</small></td>
                    <td>${item.tracking_number}</td>
                    <td>${item.submitted_on}</td>
                    <td><small>${item.tcra_receipt || 'N/A'}</small></td>
                </tr>
            `;
                    });
                }
                $('#verifiedTableBody').html(verifiedHtml);

                // Populate missing table
                let missingHtml = '';
                if (data.missing.length === 0) {
                    missingHtml =
                        '<tr><td colspan="6" class="text-center text-success">✓ All shipments verified by TCRA</td></tr>';
                } else {
                    data.missing.forEach(item => {
                        missingHtml += `
                <tr>
                    <td><input type="checkbox" class="missing-checkbox" value="${item.id}"></td>
                    <td><small>${item.message_id}</small></td>
                    <td>${item.tracking_number}</td>
                    <td>${item.submitted_on}</td>
                    <td><span class="badge badge-warning">Missing</span></td>
                    <td>
                        <button class="btn btn-sm btn-primary resubmit-single-btn" data-id="${item.id}">
                            <i class="mdi mdi-refresh"></i> Resubmit
                        </button>
                    </td>
                </tr>
            `;
                    });
                }
                $('#missingTableBody').html(missingHtml);
            }

            // Submit snapshot
            $('#submitSnapshotBtn').click(function() {
                const date = $('#snapshotDate').val();
                const office = $('#snapshotOffice').val();
                const btn = $(this);

                if (confirm(`Submit snapshot for ${date} to TCRA?`)) {
                    btn.prop('disabled', true).html(
                        '<i class="mdi mdi-loading mdi-spin"></i> Submitting...');

                    $.ajax({
                        url: '/tcra/snapshot/submit',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            date: date,
                            office: office
                        },
                        success: function(response) {
                            alert('Success: ' + response.message);
                            $('#loadSnapshotBtn').click(); // Reload data
                            btn.prop('disabled', false).html(
                                '<i class="mdi mdi-send"></i> Submit Snapshot to TCRA');
                        },
                        error: function(xhr) {
                            alert('Error: ' + (xhr.responseJSON?.message || 'Unknown error'));
                            btn.prop('disabled', false).html(
                                '<i class="mdi mdi-send"></i> Submit Snapshot to TCRA');
                        }
                    });
                }
            });

            // Select all missing
            $('#selectAllMissing').change(function() {
                $('.missing-checkbox').prop('checked', $(this).is(':checked'));
            });

            // Resubmit single shipment
            $(document).on('click', '.resubmit-single-btn', function() {
                const id = $(this).data('id');
                resubmitShipments([id]);
            });

            // Resubmit missing button
            $('#resubmitMissingBtn').click(function() {
                const selected = $('.missing-checkbox:checked').map(function() {
                    return $(this).val();
                }).get();

                if (selected.length === 0) {
                    alert('Please select shipments to resubmit');
                    return;
                }

                resubmitShipments(selected);
            });

            function resubmitShipments(ids) {
                if (confirm(`Resubmit ${ids.length} shipment(s)?`)) {
                    $.ajax({
                        url: '/tcra/snapshot/resubmit',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            ids: ids
                        },
                        success: function(response) {
                            alert(
                                `Success: ${response.success_count} resubmitted, ${response.failed_count} failed`
                            );
                            $('#loadSnapshotBtn').click(); // Reload
                        },
                        error: function(xhr) {
                            alert('Error: ' + (xhr.responseJSON?.message || 'Unknown error'));
                        }
                    });
                }
            }
        });
    </script>
@endsection
