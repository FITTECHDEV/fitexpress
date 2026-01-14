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
                    <i class="mdi mdi-file-document-outline"></i> AR Dashboard - All Countries
                    @if($userCountryCode !== 'UPS')
                        <span class="badge badge-primary ml-2">{{ $userCountryCode }}</span>
                    @endif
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
                <div class="card bg-pending order-card mb-1" id="pendingCard">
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
                <div class="card bg-failed order-card mb-1" id="failedCard">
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
                <div class="card bg-submitted order-card mb-1" id="submittedCard">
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
                <div class="card bg-total order-card mb-1" id="totalCard">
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
                    <table class="table table-bordered table-hover table-sm w-100" id="arTable">
                        <thead>
                            <tr>
                                <th>Country</th>
                                <th>AWB</th>
                                <th>Shipper</th>
                                <th>Consignee</th>
                                <th>Type</th>
                                <th>Origin</th>
                                <th>Destination</th>
                                <th>Weight/Pcs</th>
                                <th>AR Status</th>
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
                        <i class="mdi mdi-file-document"></i> AR Response Details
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
        window.App = {
            SysCountryCode: '{{ Session::get('SysCountryCode', 'UPS') }}',
            CountryId: '{{ Session::get('CountryId', '') }}',
            authUser: {
                userId: '{{ auth()->check() && auth()->user()->userProfile ? auth()->user()->userProfile->Id : '' }}'
            }
        };

        console.log('Default Country Code:', window.App.SysCountryCode);
        console.log('Default Country ID:', window.App.CountryId);

        $(document).ready(function() {
            let currentFilter = 'all';

            const table = $('#arTable').DataTable({
                processing: true,
                ajax: {
                    url: '{{ route('ar.getFiltered', ['filter' => 'all']) }}',
                    dataSrc: function(json) {
                        console.log('Ajax response:', json);
                        console.log('Records returned:', json.data ? json.data.length : 0);
                        return json.data || [];
                    },
                    error: function(xhr, error, code) {
                        console.error('DataTable Ajax error:', xhr.status, error);
                    }
                },
                columns: [
                    {
                        data: 'Country',
                        render: function(data) {
                            return '<span class="badge badge-secondary">' + (data || 'N/A') + '</span>';
                        }
                    },
                    {
                        data: 'MasterAirwayBill',
                        render: function(data, type, row) {
                            let html = '<span class="awb-main">' + (data || 'N/A') + '</span>';
                            if (row.HouseAirwayBill && row.HouseAirwayBill !== '-') {
                                html += '<br><small class="text-muted">' + row.HouseAirwayBill + '</small>';
                            }
                            return html;
                        }
                    },
                    {
                        data: 'Shipper',
                        defaultContent: '-'
                    },
                    {
                        data: 'Consignee',
                        defaultContent: '-'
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
                        data: 'Origin',
                        defaultContent: '-'
                    },
                    {
                        data: 'Destination',
                        defaultContent: '-'
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            return '<strong>' + parseFloat(row.Weight || 0).toFixed(2) +
                                '</strong> kg<br><small>' + (row.Pieces || 0) + ' pcs</small>';
                        }
                    },
                    {
                        data: 'ARStatus',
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
                        data: 'ARResponseRemark',
                        render: function(data) {
                            if (data) {
                                let truncated = data.length > 40 ? data.substring(0, 40) + '...' : data;
                                return '<span class="remark-text">' + truncated + '</span>';
                            }
                            return '-';
                        }
                    },
                    {
                        data: 'ARReceiptNo',
                        render: function(data) {
                            return data ? '<span class="text-success">' + data + '</span>' : '-';
                        }
                    },
                    {
                        data: 'ARSubmittedOn',
                        render: function(data) {
                            if (data) {
                                let date = new Date(data);
                                return date.toLocaleDateString() + '<br><small>' + date.toLocaleTimeString() + '</small>';
                            }
                            return '-';
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {
                            let html = '<div class="tcra-action-icons">';
                            if (row.ARStatus === 'Pending' || row.ARStatus === 'Failed') {
                                html += '<button class="btn btn-sm btn-icon btn-primary submit-btn" data-id="' +
                                    row.ShipmentID + '" data-awb="' + row.MasterAirwayBill + '" data-country="' + row.Country + '">';
                                html += '<i class="mdi mdi-send"></i></button>';
                            }
                            html += '<button class="btn btn-sm btn-icon btn-info view-response-btn" data-id="' +
                                row.ShipmentID + '">';
                            html += '<i class="mdi mdi-eye"></i></button>';
                            html += '</div>';
                            return html;
                        }
                    }
                ],
                order: [[11, 'desc']],
                pageLength: 25,
                responsive: true,
                language: {
                    emptyTable: "No shipments found for this filter",
                    zeroRecords: "No matching records found"
                }
            });

            $('#pendingCard, #failedCard, #submittedCard, #totalCard').click(function() {
                const cardId = $(this).attr('id');

                $('.order-card').removeClass('active-card');
                $(this).addClass('active-card');

                let newFilter = 'all';
                if (cardId === 'pendingCard') {
                    newFilter = 'pending';
                } else if (cardId === 'failedCard') {
                    newFilter = 'failed';
                } else if (cardId === 'submittedCard') {
                    newFilter = 'submitted';
                } else if (cardId === 'totalCard') {
                    newFilter = 'all';
                }

                console.log('Card clicked:', cardId, 'New Filter:', newFilter);
                currentFilter = newFilter;

                // Destroy and recreate the table with new URL
                table.ajax.url('{{ url('/ar/get') }}/' + newFilter).load(function(json) {
                    console.log('Table reloaded. Filter:', newFilter, 'Records:', json.data ? json.data.length : 0);
                }, true); // Force page reset
            });

            $(document).on('click', '.submit-btn', function() {
                const id = $(this).data('id');
                const awb = $(this).data('awb');
                const country = $(this).data('country');
                const button = $(this);

                if (confirm('Submit shipment ' + awb + ' (' + country + ') to AR?')) {
                    button.prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin"></i>');

                    $.ajax({
                        url: '{{ url('/ar/submit') }}/' + id,
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                alert('✓ ' + response.message +
                                    (response.receiptNo ? '\nReceipt No: ' + response.receiptNo : ''));
                            } else {
                                alert('✗ ' + response.message);
                            }
                            table.ajax.reload();
                        },
                        error: function(xhr) {
                            let errorMsg = 'Submission failed';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMsg = xhr.responseJSON.message;
                            }
                            alert('✗ ' + errorMsg);
                            button.prop('disabled', false).html('<i class="mdi mdi-send"></i>');
                        }
                    });
                }
            });

            $(document).on('click', '.view-response-btn', function() {
                const id = $(this).data('id');

                $.ajax({
                    url: '{{ url('/ar/view-response') }}/' + id,
                    method: 'GET',
                    success: function(response) {
                        let html = '<div class="row mb-3">';
                        html += '<div class="col-6"><strong>Status:</strong> <span class="badge badge-' +
                            (response.status === 'Submitted' ? 'success' :
                             response.status === 'Failed' ? 'danger' : 'warning') + '">' +
                            response.status + '</span></div>';
                        html += '<div class="col-6"><strong>Receipt:</strong> ' + (response.receiptNo || 'N/A') + '</div>';
                        html += '</div>';
                        html += '<div class="row mb-3"><div class="col-12"><strong>Submitted:</strong> ' +
                            (response.submittedOn || 'N/A') + '</div></div>';
                        html += '<div class="row"><div class="col-12"><strong>Remark:</strong> ' +
                            (response.remark || 'No remarks') + '</div></div>';

                        $('#responseDetails').html(html);
                        $('#viewResponseModal').modal('show');
                    },
                    error: function(xhr) {
                        alert('Error loading response details');
                    }
                });
            });
        });
    </script>
@endsection
