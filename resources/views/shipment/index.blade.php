@extends('layouts.app')

@section('styles')
<style>
    .modal-lg {
        max-width: 80% !important;
    }
</style>
@endsection

@section('content')
    <div class=" transparent">
        <div class="row">
            <div class="col-md-3 mb-3 stretch-card transparent">
                <div class="card card-tale p-1">
                    <div class="card-body p-2">
                        <p class="mb-3">Total Shipment</p>
                        <p class="fs-30">{{ $shipments->count() }}</p>
                        <p></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3 stretch-card transparent">
                <div class="card card-light-blue p-1">
                    <div class="card-body p-2">
                        <p class="mb-3">Pending</p>
                        <p class="fs-30">{{ $data['Pending']['aggregate'] ?? 0}}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3 stretch-card transparent">
                <div class="card card-dark-blue p-1">
                    <div class="card-body p-2">
                        <p class="mb-3">Submitted</p>
                        <p class="fs-30">{{ $data['Submitted']['aggregate'] ?? 0}}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3 stretch-card transparent">
                <div class="card card-light-danger p-1">
                    <div class="card-body p-2">
                        <p class="mb-3">Cancelled</p>
                        <p class="fs-30">{{ $data['Cancelled']['aggregate'] ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<a href="{{ route('shipment.create') }}" class="btn btn-primary btn-md float-right"><i class="icon-plus"></i>
    New</a>
<ul class="nav nav-pills" id="pills-tab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="btn btn-sm btn-warning" style="width:90px;" id="pending">Pending</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="btn btn-sm btn-success"style="width:90px;"  id="submitted">Submitted</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="btn btn-sm btn-info" style="width:90px;" id="all">All</button>
    </li>
    <li>
        <div id="export-shipments"></div>
    </li>
    <li>
        <div id="print-shipments"></div>
    </li>
</ul>
<div class="tab-content" id="pills-tabContent">
    <div class="tab-pane fade show active" id="pills-all" role="tabpanel" aria-labelledby="pills-all-tab">
       <div class="table-responsive">
           <table id="shipmentTable" class="table table-sm table-hover">
           {{-- class="display nowrap table table-bordered table-hover table-sm " > --}}
            <thead>
                <th>Tracking No.</th>
                <th>Shipper</th>
                <th>Consignee</th>
                <th>Ship To</th>
                <th>Package</th>
                <th>Chg Weight</th>
                <th>From</th>
                <th>Receipt No</th>
                <th>Mode Of Pay</th>
                <th>Transaction ID</th>
                <th>Amount</th>
                <th>Status</th>
                @if(auth()->User()->userProfile->isAdmin())
                <th>Created By</th>
                @endif

                <th>Functions</th>
            </thead>
            <tbody>
                @forelse ($shipments as $key => $shipment)
                <tr>
                    <td>
                        {!! $shipment->UPSTrackingNo ?? '<span class="text-warning"><i class="mdi mdi-information-outline"></i> Pending</span>'!!}
                    </td>
                    <td>
                        @php
                            $shipTo = $shipment->fit_express_party_detail->where('PartyType', 'shipTo')->first();
                            $shipFrom = $shipment->fit_express_party_detail->where('PartyType', 'shipFrom')->first();
                        @endphp
                        {{ $shipFrom->CompanyName ?? ''}}
                    </td>
                    <td>{{$shipTo->CompanyName ?? ''}}</td>
                    <td>{{ $shipTo->Country ?? ''}}</td>
                    <td>Package</td>
                    <td>{{ number_format((float)$shipment->fit_express_product_details->ChgWeight, 2) }}</td>
                    <td>{{ $shipFrom->ShipFromAttentionName }} : {{$shipFrom->ContactPhoneNo}}</td>
                    <td>{{  $shipment->fit_express_payment_details->ReceiptNo ?? 'Pending' }}</td>
                    <td>{{  $shipment->fit_express_payment_details->PaymentMode ?? 'Pending' }}</td>
                    <td>{{  $shipment->fit_express_payment_details->RefNo ?? 'Pending' }}</td>
                    <td>{{  number_format($shipment->fit_express_payment_details->AmtPaid, 2) }}</td>
                    <td>
                        @if (Auth::user()->userProfile->Role == 'Agent')
                            @if ($shipment->ShipmentStatus === 'Pending')
                                <span class="text-warning "><i class="mdi mdi-information-outline"></i> Pending</span>
                            @else
                                <span class="text-success"><i class="mdi mdi-check-circle-outline"></i> Submitted</span>
                            @endif
                        @else
                            @if ($shipment->ShipmentStatus === 'Pending')
                                <span class="text-warning"><i class="mdi mdi-information-outline"></i> Pending</span>
                                <br><span class="small text-sm text-muted">{{$shipment->CreatedOn}}</span>
                            @else
                                <span class="text-success"><i class="mdi mdi-check-circle-outline"></i> Submitted</span>
                                <br> <span class="small text-sm text-muted">{{$shipment->LastModifiedOn}}</span>
                            @endif
                        @endif
                    </td>
                    @if(auth()->User()->userProfile->isAdmin())
                        <td>{{ $shipment->CreatedBy ?? '' }}</td>
                    @endif
                    <td>
                        <a href="/shipment/{{$shipment->Id}}" class="btn btn-sm btn-outline-info" data-toggle="tooltip"
                            title="{{ $shipment->ShipmentStatus == 'Pending' ? 'Edit' : 'view' }}">
                            @if ($shipment->ShipmentStatus == 'Pending')
                                <span class="mdi mdi-lead-pencil"></span>
                            @else
                                <span class="mdi mdi-eye"></span>
                            @endif
                        </a>
                        @if ($shipment->ShipmentStatus == 'Submitted')
                        <a href="{{ asset('/invoices/'.\Illuminate\Support\Facades\DB::table('FIT_ExpressPaymentDetails')->where('ExpressShipmentInfoID', $shipment->Id)->pluck('ReceiptNo')[0].'.pdf') }}" target="_black"  class="btn btn-sm btn-outline-success" data-toggle="tooltip" title="Receipt">
                            <span class="mdi mdi-receipt"></span>
                        </a>
                        <a href="{{asset('labels/'.$shipment->UPSTrackingNo.'.gif')}}" target="_blank" class="btn btn-sm btn-outline-primary" data-toggle="tooltip"
                            title="Label">
                            <span class="mdi mdi-label-outline"></span>
                        </a>
                        @endif
                    </td>
                </tr>
                @empty
                @endforelse
            </tbody>
        </table>
       </div>

                            <!-- Modal -->
                                <div class="modal fade" id="trackingModal" tabindex="-1"
                                     aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Tracking Shipment : <span id="trackingNumber"></span></h5>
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
{{--                                                <button type="button" class="btn btn-primary">Save changes</button>--}}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </td>
                            <td>
                                @php
                                    $shipTo = $shipment->fit_express_party_detail->where('PartyType', 'shipTo')->first();
                                    $shipFrom = $shipment->fit_express_party_detail->where('PartyType', 'shipFrom')->first();
                                @endphp
                                {{ $shipFrom->CompanyName ?? ''}}
                            </td>
                            <td>{{$shipTo->CompanyName ?? ''}}</td>
                            <td>{{ $shipTo->Country ?? ''}}</td>
                            <td>Package</td>
                            <td>{{ number_format((float)$shipment->fit_express_product_details->ChgWeight, 2) }}</td>
                            <td>{{ $shipFrom->ShipFromAttentionName }} : {{$shipFrom->ContactPhoneNo}}</td>
                            <td>{{  $shipment->fit_express_payment_details->ReceiptNo ?? 'Pending' }}</td>
                            <td>{{  $shipment->fit_express_payment_details->PaymentMode ?? 'Pending' }}</td>
                            <td>{{  $shipment->fit_express_payment_details->RefNo ?? 'Pending' }}</td>
                            <td>{{  number_format($shipment->fit_express_payment_details->AmtPaid, 2) }}</td>
                            <td>
                                @if (Auth::user()->userProfile->Role == 'Agent')
                                    @if ($shipment->ShipmentStatus === 'Pending')
                                        <span class="text-warning "><i class="mdi mdi-information-outline"></i> Pending</span>
                                    @else
                                        <span class="text-success"><i class="mdi mdi-check-circle-outline"></i> Submitted</span>
                                    @endif
                                @else
                                    @if ($shipment->ShipmentStatus === 'Pending')
                                        <span class="text-warning"><i
                                                class="mdi mdi-information-outline"></i> Pending</span>
                                        <br><span class="small text-sm text-muted">{{$shipment->CreatedOn}}</span>
                                    @else
                                        <span class="text-success"><i class="mdi mdi-check-circle-outline"></i> Submitted</span>
                                        <br> <span class="small text-sm text-muted">{{$shipment->LastModifiedOn}}</span>
                                    @endif
                                @endif
                            </td>
                            <td>
                                <a href="/shipment/{{$shipment->Id}}" class="btn btn-sm btn-outline-info"
                                   data-toggle="tooltip"
                                   title="{{ $shipment->ShipmentStatus == 'Pending' ? 'Edit' : 'view' }}">
                                    @if ($shipment->ShipmentStatus == 'Pending')
                                        <span class="mdi mdi-lead-pencil"></span>
                                    @else
                                        <span class="mdi mdi-eye"></span>
                                    @endif
                                </a>
                                @if ($shipment->ShipmentStatus == 'Submitted')
                                    <a href="{{ asset('/invoices/'.\Illuminate\Support\Facades\DB::table('FIT_ExpressPaymentDetails')->where('ExpressShipmentInfoID', $shipment->Id)->pluck('ReceiptNo')[0].'.pdf') }}"
                                       target="_black" class="btn btn-sm btn-outline-success" data-toggle="tooltip"
                                       title="Receipt">
                                        <span class="mdi mdi-receipt"></span>
                                    </a>
                                    <a href="{{asset('labels/'.$shipment->UPSTrackingNo.'.gif')}}" target="_blank"
                                       class="btn btn-sm btn-outline-primary" data-toggle="tooltip"
                                       title="Label">
                                        <span class="mdi mdi-label-outline"></span>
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
        $(function () {

            /** track modal*/
            $('.track').each(function (index, value) {
                $(this).on('click', function () {
                    let tracking_number = $(this).attr('id');
                    /** Load the tracking data url: '/tracking/' + tracking_number*/
                    $.ajax({
                        url: '/tracking/'+tracking_number,
                        type: 'GET',
                        datatype: 'json',
                        success: function (response) {
                            console.log(response);
                            /** Show the tracking modal*/
                            $('#trackingModal').modal('show');
                            $('#trackingData').empty();
                            $('#trackingNumber').html(response.trackingNumber);
                            $.each(response.track, function (index, value) {
                                let city = value.ActivityLocation.Address.City ?? '--';
                                /*let code = value.ActivityLocation.Address.CountryCode ?? '--';*/
                                let status_description = value.Status.StatusType.Description ?? '--'
                                let s_date = value.GMTDate;
                                let s_time = value.GMTTime;
                                $('#trackingData').append('<tr><td>'+city+'</td><td>'+status_description+
                                    '</td><td>'+s_date+'</td><td>'+s_time+'</td></tr>');
                            });
                        },
                        error: function (error) {
                            console.log(error);
                        }
                    });
                });
            });

            let shipmentTable = $('#shipmentTable').DataTable({
                /* "order": [[ 5, "desc" ]]*
                 responsive: true,*/
                /* dom: 'Blfrtip',
                 buttons: [
                      'copy',
                     'excel', 'pdf','print'
                 ]*/
            });

            /**Export file name */
            let today = new Date().toISOString().slice(0, 10);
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
                     }, */
                    {
                        text: '<i class="fa fa-lg fa-file-excel-o"  title="Excel"></i>',
                        extend: 'excel',
                        className: 'btn btn-xs btn-primary p-2 m-0 width-35 assets-export-btn export-xls ttip',
                        title: export_filename,
                        extension: '.xls'
                    }, {
                        text: '<i class="fa fa-lg fa-file-pdf-o" title="Pdf"></i>',
                        extend: 'pdf',
                        className: 'btn btn-xs btn-primary p-2 m-0 width-35 assets-export-btn export-pdf ttip',
                        title: export_filename,
                        extension: '.pdf',
                        orientation: 'landscape',
                        pageSize: 'A4'
                    }
                ]
            });

            /* Add the Export buttons to the toolbox*/
            shipmentTable.buttons(0, null).container().appendTo('#export-shipments');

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
            $('#all').on('click', function () {
                searchTable('');
                /*location.reload();*/
            });

            $('#pending').on('click', function () {
                searchTable('Pending');
            });
            $('#submitted').on('click', function () {
                searchTable('Submitted');
            });

            function searchTable(param) {
                shipmentTable.columns(11)
                    .search(param)
                    .order([11, 'desc'])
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
