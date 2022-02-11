@extends('layouts.app')

@section('styles')
    <link href="https://cdn.datatables.net/1.11.4/css/jquery.dataTables.min.css" type="stylesheet/css"/>
    <link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.dataTables.min.css" type="stylesheet/css"/>
@endsection

@section('content')
    <div class="grid-margin transparent">
        <div class="row">
        <div class="col-md-3 mb-4 stretch-card transparent">
            <div class="card card-tale">
            <div class="card-body">
                <p class="mb-4">Today’s Bookings</p>
                <p class="fs-30 mb-2">4006</p>
                <p>10.00% (30 days)</p>
            </div>
            </div>
        </div>
        <div class="col-md-3 mb-4 stretch-card transparent">
            <div class="card card-dark-blue">
            <div class="card-body">
                <p class="mb-4">Total Bookings</p>
                <p class="fs-30 mb-2">61344</p>
                <p>22.00% (30 days)</p>
            </div>
            </div>
        </div>
        <div class="col-md-3 mb-4 stretch-card transparent">
            <div class="card card-light-blue">
            <div class="card-body">
                <p class="mb-4">Number of Meetings</p>
                <p class="fs-30 mb-2">34040</p>
                <p>2.00% (30 days)</p>
            </div>
            </div>
        </div>
        <div class="col-md-3 mb-4 stretch-card transparent">
            <div class="card card-light-danger">
            <div class="card-body">
                <p class="mb-4">Number of Clients</p>
                <p class="fs-30 mb-2">47033</p>
                <p>0.22% (30 days)</p>
            </div>
            </div>
        </div>
        </div>
    </div>
    <a href="{{ route('shipment.create') }}" class="btn btn-primary btn-md float-right"><i class="icon-plus"></i>
        New</a>
        <ul class="nav nav-pills" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="btn btn-sm btn-outline-info" id="all">All</button>
              {{-- <a class="nav-link active" id="pills-all-tab" data-toggle="pill" href=""  role="tab" aria-controls="pills-all" aria-selected="true">All</a> --}}
            </li>
            <li class="nav-item" role="presentation">
                <button class="btn btn-sm btn-outline-warning" id="pending">Pending</button>
              {{-- <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab" aria-controls="pills-profile" aria-selected="false">Pending</a> --}}
            </li>
            <li class="nav-item" role="presentation">
                <button class="btn btn-sm btn-outline-success" id="submitted">Submitted</button>
              {{-- <a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pills-contact" role="tab" aria-controls="pills-contact" aria-selected="false">Submitted</a> --}}
            </li>
          </ul>
          <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade show active" id="pills-all" role="tabpanel" aria-labelledby="pills-all-tab">
                <table id="shipmentTable" class=" table table-striped table-hover table-bordered table-sm"
                style="width: 100%;">
             <thead>
             {{-- <th>ID</th> --}}
             <th>Tracking No.</th>
             <th>Shipper</th>
             <th>From</th>
             <th>To</th>
             <th>Chg Weight</th>
             {{-- <th>Label</th> --}}
             <th>Status</th>
             <th>Functions</th>
             </thead>
             <tbody>
             @forelse ($shipments as $key => $shipment)
                 <tr>
                     {{-- <td>{{ ++$key }}</td> --}}
                     <td>
                         {!! $shipment->UPSTrackingNo ?? '<span class="text-warning"><i class="mdi mdi-information-outline"></i> Pending</span>'!!}
                         @if ($shipment->ShipmentStatus === 'Submitted')
                         <a href="{{asset($shipment->Filename)}}" target="_blank">
                            <span class="mdi mdi-open-in-new"></span>
                         </a>
                         @endif
                        </td>
                     <td>
                         @php
                             $shipFromCompanyName = $shipment->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->CompanyName;
                             echo substr($shipFromCompanyName,0,30).'...';
                         @endphp
                     </td>
                     <td>{{ $shipment->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->Country }}</td>
                     <td>{{ $shipment->fit_express_party_detail->where('PartyType', 'shipTo')->first()->Country }}</td>
                     <td>{{ number_format((float)$shipment->fit_express_product_details->ChgWeight, 2) }}</td>
                     {{-- <td>
                         @if ($shipment->Filename)
                             <a href="{{asset($shipment->Filename)}}" target="_blank">
                                 {{ pathinfo($shipment->Filename, PATHINFO_FILENAME)}}
                             </a>
                             <i class="mdi mdi-printer"></i>
                         @else
                             {{ "--" }}
                         @endif
                     </td> --}}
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
                             {{-- @if ($shipment->ShipmentStatus == 'Pending')
                                 <a href="#" id="{{ $shipment->Id }}"
                                    class="btn btn-sm btn-outline-warning pay" data-toggle="tooltip"
                                    title="Create"><span class="mdi mdi-arrow-up-bold-circle"></span></a>
                             @endif --}}
                         @else
                             {{-- @if ($shipment->ShipmentStatus == 'Pending')
                                 <a href="#" id="{{ $shipment->Id }}"
                                    class="btn btn-sm btn-outline-warning pay" data-toggle="tooltip"
                                    title="Create"><span class="mdi mdi-arrow-up-bold-circle"></span></a>
                             @endif --}}
                         @endif
                     </td>
                 </tr>
             @empty
             @endforelse
             </tbody>
         </table>
            </div>
            <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">...</div>
            <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">...</div>
          </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script>
        $(function () {
           let shipmentTable = $('#shipmentTable').DataTable({
                /* responsive: true*/
            });
            $('#all').on( 'click', function () {
                location.reload();
            });

            $('#pending').on( 'click', function () {
                searchTable('Pending');
            });
            $('#submitted').on( 'click', function () {
                searchTable('Submitted');
            });

            function searchTable(param) {
                shipmentTable.columns( 5 )
                .search(param)
                .draw();
            }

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
