@extends('layouts.app')

@section('title', 'Dashboard')

@section('styles')
    <style>
        .modal-lg {
            max-width: 80% !important;
        }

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

        select[name='shipmentTable_length'] {
            /* padding:0; */
        }
    </style>
@endsection

@section('content')
    <div class=" transparent">
        <div class="row">
            <div class="col-md-3 mb-3 stretch-card transparent">
                <div class="card  p-1" id="pending" style="cursor:pointer; background-color: #FFD254">
                    <div class="card-body p-2 text-light">
                        <p class="mb-3">Pending
                            <span
                                class="badge badge-secondary">({{ number_format(($shipments->where('ShipmentStatus', 'Pending')->count() / $shipments->count()) * 100, 2) }}
                                %)</span>
                        </p>
                        <p> <span
                                class="fs-30">{{ $shipments->where('ShipmentStatus', 'Pending')->count() }}</span>
                        </p>

                    </div>
                </div>
            </div>
            <div class="col-md-2 mb-3 stretch-card transparent">
                <div class="card p-1" id="submitted" style="cursor:pointer; background-color: #06CF9C">
                    <div class="card-body p-2 text-light">
                        <p class="mb-3">Submitted
                            <span
                                class="badge badge-secondary">({{ number_format(($shipments->where('ShipmentStatus', 'Submitted')->count() / $shipments->count()) * 100, 2) }}
                                %)</span>
                        </p>
                        <p class="fs-30">{{ $shipments->where('ShipmentStatus', 'Submitted')->count() }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2 mb-3 stretch-card transparent">
                <div class="card bg-success p-1" id="delivered" style="cursor:pointer">
                    <div class="card-body p-2 text-light">
                        <p class="mb-3">Delivered
                            <span
                                class="badge badge-secondary">({{ number_format(($shipments->where('ShipmentStatus', 'Delivered')->count() / $shipments->count()) * 100, 2) }}
                                %)</span>
                        </p>
                        <p class="fs-30">{{ $shipments->where('ShipmentStatus', 'Delivered')->count() }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2 mb-3 stretch-card transparent">
                <div class="card card-light-danger p-1" id="cancelled" style="cursor:pointer">
                    <div class="card-body p-2">
                        <p class="mb-3">Cancelled
                            <span
                                class="badge badge-secondary">({{ number_format(($shipments->where('ShipmentStatus', 'Cancelled')->count() / $shipments->count()) * 100, 2) }}
                                %)</span>
                        </p>
                        <p class="fs-30">{{ $shipments->where('ShipmentStatus', 'Cancelled')->count() }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3 stretch-card transparent">
                <div class="card card-tale p-1" id="all" style="cursor:pointer">
                    <div class="card-body p-2">
                        <p class="mb-3">All Shipment</p>
                        <p class="fs-30">{{ $shipments->count() }}</p>
                        <p></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="export-shipments"></div>
    <div class="tab-content pt-0" id="pills-tabContent">
        <div class="tab-pane fade show active" id="pills-all" role="tabpanel" aria-labelledby="pills-all-tab">
            <div class="table-responsive">
                <table id="shipmentTable" class="table table-sm table-hover">
                    {{-- class="display nowrap table table-bordered table-hover table-sm " > --}}
                    <thead>
                        <th>ShipmentNo</th>
                        <th>Tracking No.</th>
                        @if ($user->userProfile->AccountType == 'Agent')
                            <th>Shipper</th>
                        @endif
                        <th>Consignee</th>
                        <th>Ship To</th>
                        <th>Chg Weight</th>
                        @if ($user->userProfile->AccountType == 'Agent')
                            <th>From</th>
                        @endif
                        <th>Receipt No</th>
                        <th>Mode Of Pay</th>
                        <th>Transaction ID</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Service Type</th>
                        @if ($user->userProfile->isAdmin())
                            <th>Created By</th>
                        @endif
                        <th>Functions</th>
                    </thead>
                    <tbody>
                        @forelse ($shipments as $key => $shipment)
                            <tr>
                                <td> <a href="/shipment/{{ $shipment->Id }}?shipmentType={{$shipment->ServiceType}}">{{ $shipment->UPSShipmentNo ?? '' }}</a>
                                </td>
                                <td>

                                    {!! $shipment->UPSTrackingNo ? (($shipment->ServiceType == 'Export') ? $shipment->UPSTrackingNo . ' <a href="#" id="' . $shipment->UPSTrackingNo . '" class="track"> <i class="fa fa-map-marker" style="font-size:18px" aria-hidden="true"></i> </a>' : $shipment->UPSTrackingNo ): '<span class="text-warning"><i class="mdi mdi-information-outline"></i> Pending</span>' !!}

                                    <!-- Modal -->
                                    <div class="modal fade" id="trackingModal" tabindex="-1"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Tracking Shipment :
                                                        <span id="trackingNumber"></span>
                                                    </h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body text-wrap">
                                                    <table class="table display responsive">
                                                        <thead>
                                                            <tr>
                                                                <th>City</th>
                                                                <th>Status Description</th>
                                                                <th>Date</th>
                                                                <th>Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="trackingData"></tbody>
                                                    </table>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                        Close
                                                    </button>
                                                    {{-- <button type="button" class="btn btn-primary">Save changes</button> --}}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </td>
                                @if ($user->userProfile->AccountType == 'Agent')
                                    <td>
                                        {{ $shipment->ShipFromCompanyName ?? '' }}
                                    </td>
                                @endif
                                <td>{{ $shipment->ShipToCompanyName ?? '' }}</td>
                                <td>{{ $shipment->ShipToCountry ?? '' }}</td>
                                <td>{{ number_format((float) $shipment->ChgWeight, 2) }}</td>
                                @if ($user->userProfile->AccountType == 'Agent')
                                    <td>{{ $shipment->ShipperFromAttentionName }}
                                        : {{ $shipment->ShipperContactPhoneNo }}</td>
                                @endif
                                <td>{{ $shipment->ReceiptNo ?? 'Pending' }}</td>
                                <td>{{ $shipment->PaymentMode ?? 'Pending' }}</td>
                                <td>{{ $shipment->RefNo ?? 'Pending' }}</td>
                                <td>{{ number_format($shipment->AmtPaid, 2) }}</td>
                                <td>
                                    <span
                                        class="{{ $shipment->ShipmentStatus === 'Pending' ? 'text-warning' : ($shipment->ShipmentStatus === 'Delivered' ? 'text-success' : ($shipment->ShipmentStatus === 'Cancelled' ? 'text-danger' : '')) }}"
                                        style="{{ $shipment->ShipmentStatus === 'Submitted' ? 'color: #06CF9C' : '' }}">
                                        <i
                                            class="{{ $shipment->ShipmentStatus === 'Pending' ? 'mdi mdi-information-outline' : 'mdi mdi-check-circle-outline' }}"></i>
                                        {{ $shipment->ShipmentStatus }}
                                    </span>
                                    <br><span class="small text-sm text-muted">{{ $shipment->LastModifiedOn }}</span>
                                </td>
                                <td>
                                    {{$shipment->ServiceType}}
                                </td>
                                @if ($user->userProfile->isAdmin())
                                    <td>{{ $shipment->CreatedBy ?? '' }}</td>
                                @endif
                                <td>
                                    <a href="/shipment/{{ $shipment->Id }}" class="" {{-- data-toggle="tooltip" --}}
                                        title="{{ $shipment->ShipmentStatus == 'Pending' ? 'Edit' : 'view' }}">
                                        @if ($shipment->ShipmentStatus == 'Pending')
                                            <span class="mdi mdi-lead-pencil" {{-- data-toggle="tooltip" --}} title="Edit"></span>
                                        @else
                                            <span class="mdi mdi-eye" {{-- data-toggle="tooltip" --}} title="Shipment"></span>
                                        @endif
                                    </a>
                                    @if ($shipment->ShipmentStatus === 'Submitted' || $shipment->ShipmentStatus === 'Delivered')
                                        <a href="/azure/Receipt/{{ $shipment->ReceiptNo }}-Receipt.pdf" target="_blank">
                                            <span class="mdi mdi-receipt" {{-- data-toggle="tooltip" --}} title="Receipt"></span>
                                        </a>
                                    @endif
                                    @if ($shipment->ShipmentStatus === 'Submitted' || $shipment->ShipmentStatus === 'Delivered')
                                        <a href="/azure/AWB/{{ $shipment->UPSTrackingNo }}?&multiple=true" target="_blank">
                                            <span class="{{ $shipment->ServiceType == 'Local' ? 'mdi mdi-truck-delivery' : 'mdi mdi-airplane-takeoff' }}" {{-- data-toggle="tooltip" --}} title="AWB"></span>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">...</div>
        <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">...</div>
    </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(function() {
            let today = new Date();
            let dd = String(today.getDate()).padStart(2, '0');
            let mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
            let yyyy = today.getFullYear();

            today = mm + '_' + dd + '_' + yyyy;
            /** track modal*/
            $('.track').each(function(index, value) {
                $(this).on('click', function() {
                    let tracking_number = $(this).attr('id');
                    /** Load the tracking data url: '/tracking/' + tracking_number*/
                    $('.overlay').show();
                    $.ajax({
                        url: '/tracking/' + tracking_number,
                        type: 'GET',
                        datatype: 'json',
                        success: function(response) {
                            $('.overlay').hide();
                            /**Show the tracking modal*/
                            $('#trackingModal').modal('show');
                            $('#trackingData').empty();
                            $('#trackingNumber').html(response.trackingNumber);
                            if (response.track.length == undefined) {
                                $('#trackingData').append('<tr><td>--</td><td>' +
                                    response.track.Status.StatusType.Description +
                                    '</td><td>' + response.track.GMTDate +
                                    '</td><td>' + response.track.GMTTime +
                                    '</td></tr>');
                            } else {
                                $.each(response.track, function(index, value) {
                                    let city = value.ActivityLocation.Address
                                        .City ?? '--';
                                    /*let code = value.ActivityLocation.Address.CountryCode ?? '--';*/
                                    let status_description = value.Status
                                        .StatusType.Description ?? '--';
                                    let s_date = value.GMTDate;
                                    let s_time = value.GMTTime;
                                    $('#trackingData').append('<tr><td>' +
                                        city + '</td><td>' +
                                        status_description +
                                        '</td><td>' + s_date + '</td><td>' +
                                        s_time + '</td></tr>');
                                });
                            }

                        },
                        error: function(error) {
                            console.log(error);
                        }
                    });
                });
            });


            let shipmentTable = $('#shipmentTable').DataTable({
                stateSave: true,
                /**/
                scrollX: true,
                autoWidth: true,
                bPaginate: true,
                columnDefs: [{
                        targets: 1,
                        className: 'noVis'
                    },
                    {
                        targets: 0,
                        className: 'noVis'
                    }
                ],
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
                initComplete: function() {
                    $("#shipmentTable_length").css('width', 'auto');
                    let create_shipment = `{{ $user->canCreateShipment() }}`;
                    if (create_shipment == 1) {
                        $("#shipmentTable_filter").append(
                            `<div class="dropdown show float-right ml-2 ml-0">
                                <a class="btn btn-primary btn-sm dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-plus"></i>  New
                                </a>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                    <a class="dropdown-item" href="{{ URL::SignedRoute('shipment.create', ['shipmentType' => 'Export']) }}"><i class="mdi mdi-airplane-takeoff"></i> Export</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="{{ URL::SignedRoute('shipment.create', ['shipmentType' => 'Local']) }}"><i class="mdi mdi-truck-delivery"></i> Local</a>
                                 </div>
                            </div>`
                        );
                    }


                }
            });

            /**Export file name */
            // let today = new Date().toISOString().slice(0, 10);
            let export_filename = 'Search-' + today;
            /* Configure Export Buttons*/
            new $.fn.dataTable.Buttons(shipmentTable, {
                buttons: [
                    /* {
                         text: '<i class="fa fa-lg fa-clipboard" title="Copy"></i>',
                         extend: 'copy',
                         className: 'btn btn-xs btn-primary p-2 m-0 width-35 assets-export-btn export-copy ttip'
                     },
                     {
                         text: '<i class="fa fa-lg fa-file-text-o"  title="CSV"></i>',
                         extend: 'csv',
                         className: 'btn btn-xs btn-primary p-2 m-0 width-35 assets-export-btn export-csv ttip',
                         title: export_filename,
                         extension: '.csv'
                     },
                    {
                        text: '<i class="fa fa-lg fa-file-excel-o"  title="Excel"></i>',
                        extend: 'excel',
                        className: 'btn btn-xs btn-primary p-2 m-0 width-35 assets-export-btn export-xls ttip',
                        title: export_filename,
                        extension: '.xls'
                    }, */
                    /* {
                        text: '<i class="fa fa-lg fa-file-pdf-o" title="Pdf"></i>',
                        extend: 'pdf',
                        className: 'btn btn-xs btn-primary p-2 m-0 width-35 assets-export-btn export-pdf ttip',
                        title: export_filename,
                        extension: '.pdf',
                        orientation: 'landscape',
                        pageSize: 'A4'
                    }*/
                ]
            });

            /* Add the Export buttons to the toolbox*/
            shipmentTable.buttons(0, null).container().addClass('ml-1').appendTo('#shipmentTable_length');

            /* Configure Print Button
            new $.fn.dataTable.Buttons( shipmentTable, {
                buttons: [
                    {
                        text: '<i class="fa fa-lg fa-print"></i> Print Assets',
                        extend: 'print',
                        className: 'btn btn-primary btn-sm m-1 width-140 assets-select-btn export-print'
                    }
                ]
            } );*/

            /* Add the Print button to the toolbox
            shipmentTable.buttons( 1, null ).container().appendTo( '#print-shipments' );*/
            searchTable('Pending');

            $('#all').on('click', function() {
                searchTable('');
                /*location.reload();*/
            });

            $('#pending').on('click', function() {
                searchTable('Pending');
            });
            $('#submitted').on('click', function() {
                searchTable('Submitted');
            });
            $('#delivered').on('click', function() {
                searchTable('Delivered');
            });
            $('#cancelled').on('click', function() {
                searchTable('Cancelled');
            });

            function searchTable(param) {
                shipmentTable.search(param)
                    .draw();
            }

            $('input[search]').addClass('form-control form-control-sm');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            /*$('.pay').each(function () {
                $(this).on('click', function () {
                    var id = $(this).attr('id');
                    /* send request for processing *
                    $.ajax({
                        url: '{{ route('processShipment') }}',
                        type: 'POST',
                        data: {
                            'shipmentID': id
                        },
                        success: function (response) {
                            if (response.success) {
                                swal({
                                    title: "Success",
                                    text: "Shipment Created",
                                    icon: "success",
                                });
                                location.reload();
                            } else {
                                swal({
                                    title: "Error !",
                                    text:  response.error,
                                    icon: "warning",
                                });
                            }
                        },
                        beforeSend: function () {
                            $('.overlay').show();
                        },
                        complete: function () {
                            $('.overlay').hide();
                        },
                        error: function (err) {
                            console.log(err);
                        }
                    });
                });
            });*/
        });
    </script>
@endsection
