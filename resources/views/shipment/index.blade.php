@extends('layouts.app')

@section('styles')
<style>
    #shipmentTable td{
        padding: 2px;
        text-align: center;
    }
</style>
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
    <div class="table-responsive">
        <div id="example_wrapper" class="">
            <div class="row">
                <div class="col-sm-12">
                    <table id="shipmentTable" class="table display expandable-table dataTable table-bordered table-hover table-striped" style="width: 100%;" role="grid">
                        <thead>
                            <th>ID</th>
                            <th>From</th>
                            <th>To</th>
                            <th>DESTN Country</th>
                            <th>Weight</th>
                            <th>Tracking No.</th>
                            <th>Label</th>
                            <th>Status</th>
                            <th>Operation</th>
                        </thead>
                        <tbody>
                            @forelse ($shipments as $key => $shipment)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    <td>{{ $shipment->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->AddressLine1 }}</td>
                                    <td>{{ $shipment->fit_express_party_detail->where('PartyType', 'shipTo')->first()->AddressLine1}}</td>
                                    <td>{{ $shipment->fit_express_party_detail->where('PartyType', 'shipTo')->first()->Country }}</td>
                                    <td>{{ $shipment->fit_express_product_details->GrossWeight }}</td>
                                    <td>{{$shipment->UPSTrackingNo ?? "-" }}</td>
                                    <td>
                                        @if ($shipment->Filename)
                                            <a href="{{asset($shipment->Filename)}}" target="_blank">
                                                {{ pathinfo($shipment->Filename, PATHINFO_FILENAME)}}
                                            </a>
                                            @else
                                            {{ "-" }}
                                        @endif
                                    </td>
                                    <td>
                                        @if (Session::get('user_profile')->Role == 'Agent')
                                            @if ($shipment->Filename == null && $shipment->UPSTrackingNo == null)
                                                <span class="badge badge-outline-warning ">Pending Payment</span>
                                            @else
                                                <span class="badge badge-success">Payed</span>
                                            @endif
                                        @else
                                            @if ($shipment->Filename == null && $shipment->UPSTrackingNo == null)
                                                <a href="#"  id="{{ $shipment->Id }}" class="btn btn-outline-primary pay">Pending Submission</a>
                                            @else
                                                <span class="badge badge-success">Submitted</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td>
                                        @if (Session::get('user_profile')->Role == 'Agent')
                                            @if ($shipment->Filename == null && $shipment->UPSTrackingNo == null)
                                                <a href="#" id="{{ $shipment->Id }}"
                                                    class="btn btn-sm btn-warning pay">Pay</a>
                                            @else
                                            <a href="/shipment/{{$shipment->Id}}"> <span class="badge badge-success">Payed</span> </a>
                                            @endif
                                        @else
                                        @if ($shipment->Filename == null && $shipment->UPSTrackingNo == null)
                                            <a href="#"  id="{{ $shipment->Id }}" class="btn btn-outline-primary pay">Submit</a>
                                        @else
                                         <a href="/shipment/{{$shipment->Id}}"><span class="badge badge-success">Submitted</span></a>   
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
@endsection

@section('scripts')
    <script>
        $(function() {
            $('#shipmentTable').DataTable();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $('.pay').each(function() {
                $(this).on('click', function() {
                    var id = $(this).attr('id');
                    /* send request for processing */
                    $.ajax({
                        url: '{{ route('processShipment') }}',
                        type: 'POST',
                        data: {
                            'shipmentID': id
                        },
                        success: function(response) {
                            if (response.success) {
                                swal('SUCCESS', 'Shipment Created Successfully!!', 'success');
                                location.reload();
                            }else{
                                swal('ERROR !', response.error, 'error');
                            }
                        },
                        beforeSend: function() {
                            $('.loader').show();
                        },
                        complete: function() {
                            $('.loader').hide();
                        },
                        error: function(err) {
                            console.log(err);
                        }
                    });


                });
            })
        });
    </script>

@endsection
