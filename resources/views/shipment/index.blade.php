@extends('layouts.app')

@section('styles')
    <style>
        /*#shipmentTable td{*/
        /*    padding: 2px;*/
        /*    text-align: center;*/
        /*}*/
    </style>
    <link href="https://cdn.datatables.net/1.11.4/css/jquery.dataTables.min.css" type="stylesheet/css"/>
    <link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.dataTables.min.css" type="stylesheet/css"/>
@endsection

@section('content')
    <div class="row">
        <div class="col-6 col-xl-8 mb-4 mb-xl-0">
            {{-- <h3 class="font-weight-bold">{{ config('app.name', "FIT EXPRESS")}}</h3> --}}
            <h2 class="font-weight-normal mb-1">Shipments</h2>
        </div>
        <div class="col-6 col-xl-4">
            <div class="text-right">
                <div class="dropdown flex-md-grow-1 flex-xl-grow-0">
                    <a href="{{ route('shipment.create') }}" class="btn btn-primary btn-sm"><i class="icon-plus"></i>
                        Create Shipment</a>
                </div>
            </div>
        </div>
    </div>
    <div class="">
        <div id="example_wrapper" class="">
            <div class="row">
                <div class="col-sm-12">
                    <div class="table-responsive">
                        <table id="shipmentTable" class="table table-striped table-bordered table-sm"
                               style="width: 100%;">
                            <thead>
                            {{-- <th>ID</th> --}}
                            <th>Tracking No.</th>
                            <th>Shipper</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Chg Weight</th>
                            <th>Label</th>
                            <th>Status</th>
                            <th>Functions</th>
                            </thead>
                            <tbody>
                            @forelse ($shipments as $key => $shipment)
                                <tr>
                                    {{-- <td>{{ ++$key }}</td> --}}
                                    <td>{{$shipment->UPSTrackingNo ?? "-" }}</td>
                                    <td>
                                        @php
                                            $shipFromCompanyName = $shipment->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->CompanyName;
                                            echo substr($shipFromCompanyName,0,30).'...';
                                        @endphp
                                    </td>
                                    <td>{{ $shipment->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->Country }}</td>
                                    <td>{{ $shipment->fit_express_party_detail->where('PartyType', 'shipTo')->first()->Country }}</td>
                                    <td>{{ number_format((float)$shipment->fit_express_product_details->ChgWeight, 2) }}</td>
                                    <td>
                                        @if ($shipment->Filename)
                                            <a href="{{asset($shipment->Filename)}}" target="_blank">
                                                {{ pathinfo($shipment->Filename, PATHINFO_FILENAME)}}
                                            </a>
                                            <i class="mdi mdi-printer"></i>
                                        @else
                                            {{ "--" }}
                                        @endif
                                    </td>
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
                                                <br><span
                                                    class="small text-sm text-muted">{{$shipment->CreatedOn}}</span>
                                            @else
                                                <span class="text-success"><i class="mdi mdi-check-circle-outline"></i> Submitted</span>
                                                <br> <span class="small text-sm text-muted">{{$shipment->LastModifiedOn}}</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td>

                                        <a href="/shipment/{{$shipment->Id}}" class="btn btn-sm btn-outline-info"
                                            data-toggle="tooltip" title="{{ $shipment->ShipmentStatus == 'Pending' ? 'Edit' : 'view' }}">
                                            @if ($shipment->ShipmentStatus == 'Pending')
                                                <span class="mdi mdi-lead-pencil"></span>
                                            @else
                                                <span class="mdi mdi-eye"></span>
                                            @endif
                                        </a>


                                        @if (Auth::user()->userProfile->AccountType == 'Agent')
                                        {{-- process shipment UPS --}}
                                            @if ($shipment->ShipmentStatus == 'Pending')
                                                <a href="#" id="{{ $shipment->Id }}"
                                                   class="btn btn-sm btn-outline-warning pay" data-toggle="tooltip"
                                                   title="Create"><span class="mdi mdi-arrow-up-bold-circle"></span></a>
                                            @endif
                                        @else
                                            @if ($shipment->ShipmentStatus == 'Pending')
                                                <a href="#" id="{{ $shipment->Id }}"
                                                   class="btn btn-sm btn-outline-warning pay" data-toggle="tooltip"
                                                   title="Create"><span class="mdi mdi-arrow-up-bold-circle"></span></a>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @empty
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script>
        $(function () {
            $('#shipmentTable').DataTable({
                /* responsive: true*/
            });
            $('input[search]').addClass('form-control form-control-sm');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $('.pay').each(function () {
                $(this).on('click', function () {
                    var id = $(this).attr('id');
                    /* send request for processing */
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
            })
        });
    </script>
@endsection
