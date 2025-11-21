@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/tcra/tcra.css') }}">
@endsection

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="row mb-3">
            <div class="col-12">
                <h3 class="page-title">
                    <i class="mdi mdi-file-document-outline"></i> TCRA Dashboard - Tanzania Shipments
                </h3>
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
                <div class="card bg-pending order-card mb-1" id="pendingCard" style="cursor: pointer;">
                    <div class="card-block">
                        <h6 class="m-b-20">PENDING</h6>
                        <h2 class="text-right">
                            <i class="mdi mdi-clock-alert-outline f-left"></i>
                            <span>{{ $stats['pending'] }}</span>
                        </h2>
                        <p class="m-b-0">Awaiting Submission</p>
                    </div>
                </div>
            </div>

            <!-- Failed -->
            <div class="col-md-3 col-lg-3 col-xl-auto p-1 m-0 flex-fill">
                <div class="card bg-failed order-card mb-1" id="failedCard" style="cursor: pointer;">
                    <div class="card-block">
                        <h6 class="m-b-20">FAILED</h6>
                        <h2 class="text-right">
                            <i class="mdi mdi-alert-circle-outline f-left"></i>
                            <span>{{ $stats['failed'] }}</span>
                        </h2>
                        <p class="m-b-0">Need Re-submission</p>
                    </div>
                </div>
            </div>

            <!-- Submitted -->
            <div class="col-md-3 col-lg-3 col-xl-auto p-1 m-0 flex-fill">
                <div class="card bg-submitted order-card mb-1" id="submittedCard" style="cursor: pointer;">
                    <div class="card-block">
                        <h6 class="m-b-20">SUBMITTED</h6>
                        <h2 class="text-right">
                            <i class="mdi mdi-check-circle-outline f-left"></i>
                            <span>{{ $stats['submitted'] }}</span>
                        </h2>
                        <p class="m-b-0">Successfully Submitted</p>
                    </div>
                </div>
            </div>

            <!-- Total -->
            <div class="col-md-3 col-lg-3 col-xl-auto p-1 m-0 flex-fill">
                <div class="card bg-total order-card mb-1" id="totalCard" style="cursor: pointer;">
                    <div class="card-block">
                        <h6 class="m-b-20">TOTAL SHIPMENTS</h6>
                        <h2 class="text-right">
                            <i class="mdi mdi-package-variant-closed f-left"></i>
                            <span>{{ $stats['total'] }}</span>
                        </h2>
                        <p class="m-b-0">Last 3 Months</p>
                    </div>
                </div>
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
                                <th>Response Remark</th>
                                <th>Receipt No</th>
                                <th>Submitted</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data will be loaded via AJAX -->
                        </tbody>
                    </table>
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
                    <div id="responseDetails" class="response-details"></div>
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
            let currentFilter = 'all';

            // Initialize DataTable with simpler configuration
            const table = $('#tcraTable').DataTable({
                ajax: {
                    url: '/tcra/get/all',
                    dataSrc: 'data'
                },
                columns: [{
                        data: 'MasterAirwayBill',
                        render: function(data, type, row) {
                            let html = '<span class="awb-main">' + (data || 'N/A') + '</span>';
                            if (row.HouseAirwayBill && row.HouseAirwayBill !== '-') {
                                html += '<br><small class="text-muted">' + row.HouseAirwayBill +
                                    '</small>';
                            }
                            return html;
                        }
                    },
                    {
                        data: 'Shipper'
                    },
                    {
                        data: 'Consignee'
                    },
                    {
                        data: 'ShipmentType',
                        render: function(data) {
                            if (data === 'Import') {
                                return '<span class="badge badge-danger-light"><i class="mdi mdi-arrow-down-bold"></i> Import</span>';
                            }
                            return '<span class="badge badge-success-light"><i class="mdi mdi-arrow-up-bold"></i> Export</span>';
                        }
                    },
                    {
                        data: 'Origin'
                    },
                    {
                        data: 'Destination'
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            return '<strong>' + parseFloat(row.Weight || 0).toFixed(2) +
                                '</strong> kg<br><small>' + (row.Pieces || 0) + ' pcs</small>';
                        }
                    },
                    {
                        data: 'TCRAStatus',
                        render: function(data) {
                            if (data === 'Pending') {
                                return '<span class="badge badge-warning"><i class="mdi mdi-clock-outline"></i> Pending</span>';
                            } else if (data === 'Submitted') {
                                return '<span class="badge badge-success"><i class="mdi mdi-check-circle"></i> Submitted</span>';
                            } else if (data === 'Failed') {
                                return '<span class="badge badge-danger"><i class="mdi mdi-close-circle"></i> Failed</span>';
                            }
                            return '<span class="badge badge-secondary">Unknown</span>';
                        }
                    },
                    {
                        data: 'TCRAResponseRemark',
                        render: function(data) {
                            if (data) {
                                let truncated = data.length > 40 ? data.substring(0, 40) + '...' :
                                    data;
                                return '<span class="remark-text">' + truncated + '</span>';
                            }
                            return '-';
                        }
                    },
                    {
                        data: 'TCRAReceiptNo',
                        render: function(data) {
                            return data ? '<span class="text-success">' + data + '</span>' : '-';
                        }
                    },
                    {
                        data: 'TCRASubmittedOn',
                        render: function(data) {
                            if (data) {
                                let date = new Date(data);
                                return date.toLocaleDateString() + '<br><small>' + date
                                    .toLocaleTimeString() + '</small>';
                            }
                            return '-';
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {
                            let html = '<div class="tcra-action-icons">';
                            if (row.TCRAStatus === 'Pending' || row.TCRAStatus === 'Failed') {
                                html +=
                                    '<button class="btn btn-sm btn-icon btn-primary submit-btn" data-id="' +
                                    row.ShipmentID + '" data-awb="' + row.MasterAirwayBill + '">';
                                html += '<i class="mdi mdi-send"></i></button>';
                            }
                            html +=
                                '<button class="btn btn-sm btn-icon btn-info view-response-btn" data-id="' +
                                row.ShipmentID + '">';
                            html += '<i class="mdi mdi-eye"></i></button>';
                            html += '</div>';
                            return html;
                        }
                    }
                ],
                order: [
                    [10, 'desc']
                ],
                pageLength: 25,
                responsive: true
            });

            // Card filters
            $('#pendingCard, #failedCard, #submittedCard, #totalCard').click(function() {
                const cardId = $(this).attr('id');
                if (cardId === 'pendingCard') currentFilter = 'pending';
                else if (cardId === 'failedCard') currentFilter = 'failed';
                else if (cardId === 'submittedCard') currentFilter = 'submitted';
                else currentFilter = 'all';

                table.ajax.url('/tcra/get/' + currentFilter).load();
            });

            // Submit button
            $(document).on('click', '.submit-btn', function() {
                const id = $(this).data('id');
                const awb = $(this).data('awb');

                if (confirm('Submit shipment ' + awb + ' to TCRA?')) {
                    $.post('/tcra/submit/' + id, {
                        _token: '{{ csrf_token() }}'
                    }).done(function(response) {
                        alert(response.message);
                        table.ajax.reload();
                    }).fail(function() {
                        alert('Submission failed');
                    });
                }
            });

            // View response button
            $(document).on('click', '.view-response-btn', function() {
                const id = $(this).data('id');

                $.get('/tcra/view-response/' + id).done(function(response) {
                    let html = '<div class="row mb-3">';
                    html +=
                        '<div class="col-6"><strong>Status:</strong> <span class="badge badge-' + (
                            response.status === 'Submitted' ? 'success' : 'danger') + '">' +
                        response.status + '</span></div>';
                    html += '<div class="col-6"><strong>Receipt:</strong> ' + (response.receiptNo ||
                        'N/A') + '</div>';
                    html += '</div>';
                    html +=
                        '<div class="row mb-3"><div class="col-12"><strong>Submitted:</strong> ' + (
                            response.submittedOn || 'N/A') + '</div></div>';
                    html += '<div class="row"><div class="col-12"><strong>Remark:</strong> ' + (
                        response.remark || 'No remarks') + '</div></div>';

                    $('#responseDetails').html(html);
                    $('#viewResponseModal').modal('show');
                });
            });
        });
    </script>
@endsection
