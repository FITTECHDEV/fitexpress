@extends('layouts.app')

@section('title', 'SCM Dashboard')

@section('styles')
<style>
    /* General Dashboard Styling */
    .transparent {
        background: transparent !important;
    }

    .card {
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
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
    #dashboardTable {
        font-size: 0.9rem;
        border-collapse: separate;
        border-spacing: 0;
    }

    #dashboardTable th,
    #dashboardTable td {
        white-space: nowrap;
        padding: 0.75rem;
        vertical-align: middle;
    }

    #dashboardTable th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #343a40;
    }
/*
    #dashboardTable tbody tr:hover {
        background-color: #35597e;
        transform: translateY(-1px);
    } */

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

    .status-success { background-color: #d4edda; color: #155724; }
    .status-failed { background-color: #f8d7da; color: #721c24; }
    .status-pending { background-color: #fff3cd; color: #856404; }
    .status-ready { background-color: #cce5ff; color: #004085; }
    .status-invoiced { background-color: #d1ecf1; color: #0c5460; }

    /* Error Alert */
    .alert-container { margin-bottom: 1.5rem; }
    .alert { border-radius: 8px; }

    /* Modal Styling */
    .modal-content {
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .modal-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
    }

    .modal-body {
        font-size: 0.9rem;
        line-height: 1.6;
    }

    /* Loading Spinner */
    .overlay {
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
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
        width: 40px; height: 40px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* DataTables Controls Styling */
    .dataTables_length,
    .dt-buttons {
        display: inline-flex;
        align-items: center;
        margin-right: 1rem;
    }

    .dt-buttons { margin-bottom: 0 !important; }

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

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .card { margin-bottom: 1.5rem; }
        .fs-30 { font-size: 1.5rem; }
        #dashboardTable { font-size: 0.8rem; }
        #dashboardTable th,
        #dashboardTable td { padding: 0.5rem; }
    }

    @media (max-width: 576px) {
        .card-body { padding: 1rem; }
        .fs-30 { font-size: 1.25rem; }
        .status-badge {
            font-size: 0.75rem;
            padding: 0.4rem 0.8rem;
        }
    }
</style>
@endsection


@section('content')
    <div class="container-fluid">
        <!-- Debug final_stats -->
        <script>
            console.log('final_stats:', @json($final_stats));
            console.log('totalShipmentsLast3Months:', {{ $totalShipmentsLast3Months ?? 'null' }});
        </script>

        <div class="overlay">
            <div class="spinner"></div>
        </div>
        @if (session('error'))
            <div class="alert-container">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif

        <!-- Stats Cards -->
        <div class="row justify-content-center mb-4">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center" style="cursor: pointer;" data-status="pending_billing">
                        <h6 class="card-title mb-1">
                            <i class="fas fa-hourglass-half status-icon"></i>
                            PENDING BILLING
                        </h6>
                        <p class="mb-0">
                            <span class="fs-30">{{ $final_stats['Pending_Billing']['StatusCount'] ?? 0 }}</span>
                            <span
                                class="badge badge-secondary ms-2">{{ $final_stats['Pending_Billing']['Percentage'] ?? 0 }}%</span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center" style="cursor: pointer;" data-status="ready_for_billing">
                        <h6 class="card-title mb-1">
                            <i class="fas fa-check-circle status-icon"></i>
                            READY FOR BILLING
                        </h6>
                        <p class="mb-0">
                            <span class="fs-30">{{ $final_stats['Ready_For_Billing']['StatusCount'] ?? 0 }}</span>
                            <span
                                class="badge badge-secondary ms-2">{{ $final_stats['Ready_For_Billing']['Percentage'] ?? 0 }}%</span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body text-center" style="cursor: pointer;" data-status="invoiced">
                        <h6 class="card-title mb-1">
                            <i class="fas fa-receipt status-icon fa-2x"></i>
                            INVOICED
                        </h6>
                        <p class="mb-0">
                            <span class="fs-30">{{ $final_stats['Invoiced']['StatusCount'] ?? 0 }}</span>
                            <span
                                class="badge badge-secondary ms-2">{{ $final_stats['Invoiced']['Percentage'] ?? 0 }}%</span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card bg-info text-white">
                    <div class="card-body text-center" style="cursor: pointer;" data-status="all">
                        <h6 class="card-title mb-1">
                            <i class="fas fa-shipping-fast status-icon"></i>
                            ALL SHIPMENTS
                        </h6>
                        <p class="mb-0">
                            <span class="fs-30">{{ $totalShipmentsLast3Months }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rest of the content (DataTable, Error Modal) remains unchanged -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Shipment Details</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm w-100" id="dashboardTable" aria-label="Shipment Details Table">
                        <thead>
                            <tr>
                                <th scope="col">Reference Number</th>
                                <th scope="col">Service Type</th>
                                <th scope="col">Shipper</th>
                                <th scope="col">Consignee</th>
                                <th scope="col">Origin</th>
                                <th scope="col">Destination</th>
                                <th scope="col">Revenue</th>
                                <th scope="col">Cost</th>
                                <th scope="col">File Respond Sent</th>
                                <th scope="col">File Respond Received</th>
                                <th scope="col">Charge Respond</th>
                                <th scope="col">Document Respond</th>
                                <th scope="col">Submission Status</th>
                                <th scope="col">Submitted On</th>
                                <th scope="col">Triggered By</th>
                                <th scope="col">Triggered On</th>
                                <th scope="col">Options</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($subDetails as $subDetail)
                                <tr>
                                    <td>
                                        <a target="bill"
                                            href="{{ URL::signedRoute('bill', [$subDetail->ExpressShipmentInfoID]) }}"
                                            class="text-primary">
                                            {{ $subDetail->ReferenceNo }}
                                        </a>
                                    </td>
                                    <td>{{ $subDetail->ServiceType ?? 'Not Updated' }}</td>
                                    <td>{{ $subDetail->Shipper ?? 'Not Updated' }}</td>
                                    <td>{{ $subDetail->Consignee ?? 'Not Updated' }}</td>
                                    <td>{{ $subDetail->Origin ?? 'Not Updated' }}</td>
                                    <td>{{ $subDetail->Destination ?? 'Not Updated' }}</td>
                                    <td>{{ number_format($subDetail->Revenue ?? 0, 2) }}</td>
                                    <td>{{ number_format($subDetail->Cost ?? 0, 2) }}</td>
                                    <td>
                                        @isset($subDetail->FileRespondReceived)
                                            <a target="_blank" href="{{ URL::signedRoute('download-xml', [$subDetail->Id]) }}"
                                                class="text-primary">
                                                XML File <i class="mdi mdi-download"></i>
                                            </a>
                                        @else
                                            <span class="status-pending status-badge">
                                                <i class="fa fa-hourglass-half status-icon"></i> Pending Billing
                                            </span>
                                        @endisset
                                    </td>
                                    <td>
                                        @isset($subDetail->FileRespondReceived)
                                            @if (str_contains($subDetail->FileRespondReceived, 'Success') ||
                                                    str_contains($subDetail->FileRespondReceived, 'Successfully'))
                                                <span class="status-success status-badge">
                                                    <i class="fas fa-check-circle status-icon"></i> Success
                                                </span>
                                            @else
                                                <span class="status-failed status-badge">
                                                    <i class="fas fa-exclamation-circle status-icon"></i> Failed
                                                </span>
                                                <a href="#" class="errors text-danger ms-1"
                                                    data-code="{{ $subDetail->Id }}" data-criteria="FileRespondReceived"
                                                    title="View Errors" aria-label="View Errors">
                                                    <i class="mdi mdi-eye"></i>
                                                </a>
                                            @endif
                                        @else
                                            <span class="status-pending status-badge">
                                                <i class="fas fa-hourglass-half status-icon"></i> Pending Billing
                                            </span>
                                        @endisset
                                    </td>
                                    <td>
                                        @isset($subDetail->AddChargeRespond)
                                            @if (str_contains($subDetail->AddChargeRespond, 'Success') || str_contains($subDetail->AddChargeRespond, 'Sucessfully'))
                                                <span class="status-success status-badge">
                                                    <i class="fas fa-check-circle status-icon"></i> Success
                                                </span>
                                            @else
                                                <span class="status-failed status-badge">
                                                    <i class="fas fa-exclamation-circle status-icon"></i> Failed
                                                </span>
                                                <a href="#" class="errors text-danger ms-1"
                                                    data-code="{{ $subDetail->Id }}" data-criteria="AddChargeRespond"
                                                    title="View Errors" aria-label="View Errors">
                                                    <i class="mdi mdi-eye"></i>
                                                </a>
                                            @endif
                                        @else
                                            <span class="status-pending status-badge">
                                                <i class="fas fa-hourglass-half status-icon"></i> Pending Billing
                                            </span>
                                        @endisset
                                    </td>
                                    <td>
                                        @isset($subDetail->DocumentRespond)
                                            @if (str_contains($subDetail->DocumentRespond, 'Success') || str_contains($subDetail->DocumentRespond, 'Sucessfully'))
                                                <span class="status-success status-badge">
                                                    <i class="fas fa-check-circle status-icon"></i> Success
                                                </span>
                                            @else
                                                <span class="status-failed status-badge">
                                                    <i class="fas fa-exclamation-circle status-icon"></i> Failed
                                                </span>
                                                <a href="#" class="errors text-danger ms-1"
                                                    data-code="{{ $subDetail->Id }}" data-criteria="DocumentRespond"
                                                    title="View Errors" aria-label="View Errors">
                                                    <i class="mdi mdi-eye"></i>
                                                </a>
                                            @endif
                                        @else
                                            <span class="status-pending status-badge">
                                                <i class="fas fa-hourglass-half status-icon"></i> Pending Billing
                                            </span>
                                        @endisset
                                    </td>
                                    <td>
                                        @if ($subDetail->SubmissionStatus == 'pending_billing')
                                            <span class="status-pending status-badge">
                                                <i class="fas fa-hourglass-half status-icon"></i> Pending Billing
                                            </span>
                                        @elseif ($subDetail->SubmissionStatus == 'ready_for_billing')
                                            <span class="status-ready status-badge">
                                                <i class="fas fa-check-circle status-icon"></i> Ready For Billing
                                            </span>
                                        @elseif ($subDetail->SubmissionStatus == 'invoiced')
                                            <span class="status-invoiced status-badge">
                                                <i class="fas fa-file-invoice status-icon"></i> Invoiced
                                            </span>
                                        @else
                                            {{ str_replace('_', ' ', $subDetail->SubmissionStatus) }}
                                        @endif
                                    </td>
                                    <td>{{ $subDetail->CreatedOn }}</td>
                                    <td>{{ $subDetail->CreatedBy }}</td>
                                    <td>{{ $subDetail->LastModifiedOn }}</td>
                                    <td>
                                        <div class="btn-group" role="group" aria-label="Shipment Actions">
                                            <a href="{{ URL::signedRoute('bill', [$subDetail->ExpressShipmentInfoID]) }}"
                                                target="bill" class="btn btn-sm btn-outline-primary" title="View Bill"
                                                aria-label="View Bill">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="#" class="btn btn-sm btn-outline-secondary" title="Download"
                                                aria-label="Download">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="17" class="text-center">No Submission Details</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Error Modal -->
        <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="errorModalLabel">Error Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="errorValue"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                            <i class="mdi mdi-close-circle-outline"></i> Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('scripts')
    <script>
        $(document).ready(function() {
            // Verify jQuery and DataTables
            if (typeof $ === 'undefined' || typeof $.fn.dataTable === 'undefined') {
                console.error(
                    'jQuery or DataTables is not loaded. Ensure both libraries are included in layouts.app.');
                alert('Error: jQuery or DataTables is missing.');
                return;
            }

            // Initialize DataTables
            try {
                let dashboardTable = $('#dashboardTable').DataTable({
                    order: [
                        [13, 'desc']
                    ], // Sort by Submitted On
                    scrollX: true,
                    autoWidth: true,
                    caseInsensitive: true, // Case-insensitive searching
                    pageLength: 25,
                    lengthMenu: [10, 25, 50, 100],
                    buttons: [{
                            extend: 'colvis',
                            text: 'Column Visibility',
                            columns: ':not(.noVis)',
                        },
                        {
                            extend: 'excel',
                            text: '<i class="mdi mdi-file-excel"></i> Export to Excel',
                            title: 'FIT_EXPRESS_REPORT_' + new Date().toISOString().slice(0, 10)
                                .replace(/-/g, '_'),
                        },
                    ],
                    columnDefs: [
                        {
                            targets: [0, 16], // Reference Number and Options (noVis)
                            className: 'noVis'
                        },
                        {
                            targets: [12, 13, 14, 15], // Submission Status, Submitted On, Triggered By, Triggered On
                            visible: false // Hide these columns by default
                        }
                    ],
                    dom: 'Blfrtip', //dom: 'Blfrtip',
                    initComplete: function() {
                        // Log Submission Status column data (raw and rendered)
                        let rawData = this.api().column(12).data().toArray();
                        let renderedData = this.api().column(12).nodes().toArray().map(node => $(node)
                            .text().trim());
                        // console.log('Raw Submission Status data:', rawData);
                        // console.log('Rendered Submission Status data:', renderedData);
                    }
                });

                // Verify stat cards
                let statCards = $('.card-body[data-status]');
                console.log('Found ' + statCards.length + ' stat cards with data-status.');

                // Card click handlers
                statCards.on('click', function() {
                    let status = $(this).data('status');
                    let searchTerm = '';
                    let fallbackTerm = '';

                    // Map data-status to search terms
                    if (status === 'all') {
                        searchTerm = '';
                    } else if (status === 'pending_billing') {
                        searchTerm = 'Pending Billing';
                        fallbackTerm = 'pending_billing';
                    } else if (status === 'ready_for_billing') {
                        searchTerm = 'Ready For Billing'; // Match console data
                        fallbackTerm = 'ready_for_billing';
                    } else if (status === 'invoiced') {
                        searchTerm = 'Invoiced';
                        fallbackTerm = 'invoiced';
                    }

                    console.log('Clicked card:', status, 'Search term:', searchTerm, 'Fallback:',
                        fallbackTerm);

                    // Try primary search term
                    try {
                        dashboardTable.columns(12).search(searchTerm).draw();
                        // Check if filter returned results
                        setTimeout(() => {
                            if (dashboardTable.rows({
                                    search: 'applied'
                                }).count() === 0 && status !== 'all') {
                                console.warn('No results for', searchTerm, 'trying fallback:',
                                    fallbackTerm);
                                dashboardTable.columns(12).search(fallbackTerm).draw();
                            }
                        }, 100);
                    } catch (error) {
                        console.error('Error applying filter:', error);
                    }
                });

                // Error modal handler
                $(document).on('click', '.errors', function(e) {
                    e.preventDefault();
                    let submissionId = $(this).data('code');
                    let criteria = $(this).data('criteria');
                    console.log('Fetching errors for submissionId:', submissionId, 'Criteria:', criteria);
                    $('.overlay').show();

                    $.ajax({
                        url: '/submission_errors/' + criteria + '/' + submissionId,
                        type: 'GET',
                        success: function(response) {
                            $('#errorModal').modal('show');
                            $('#errorValue').html(response);
                            $('.overlay').hide();
                        },
                        error: function(error) {
                            console.error('Error fetching submission errors:', error);
                            $('.overlay').hide();
                            alert('Failed to load error details. Please try again.');
                        }
                    });
                });

            } catch (error) {
                console.error('Error initializing DataTable:', error);
                alert('Error initializing DataTable. Check console for details.');
            }
        });
    </script>
@endsection
