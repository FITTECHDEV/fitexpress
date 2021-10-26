@extends('layouts.app')

@section('styles')

@endsection

@section('content')
    <div class="row">
        <div class="col-6 col-xl-8 mb-4 mb-xl-0">
            {{-- <h3 class="font-weight-bold">{{ config('app.name', "FIT EXPRESS")}}</h3> --}}
            <h2 class="font-weight-normal mb-1">Shipment Details</h2>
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
        <div id="example_wrapper" class="r">
            <div class="row">
                <div class="col-sm-12">
                    <table id="shipmentTable" class="display expandable-table dataTable" style="width: 100%;" role="grid">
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
                                    <td>{{ $shipment->fit_express_party_detail[0]->CompanyName }}</td>
                                    <td>{{ $shipment->fit_express_party_detail[1]->CompanyName }}</td>
                                    <td>{{ $shipment->fit_express_party_detail[1]->CountryCode }}</td>
                                    <td>{{ $shipment->fit_express_product_details->GrossWeight }}</td>
                                    <td>{{$shipment->UPSTrackingNo ?? '-' }}</td>
                                    <td>
                                        @if ($shipment->Filename)
                                            <a href="{{asset($shipment->Filename)}}" target="_blank">{{ pathinfo($shipment->Filename, PATHINFO_FILENAME)}}</a>
                                            @else
                                            '-'
                                        @endif
                                    </td>
                                    <td>
                                        @if (Session::get('user_profile')->Role == 'Agent')
                                            @if ($shipment->Filename == null)
                                                <span class="badge badge-outline-warning">Pending Payment</span>
                                            @else
                                                <span class="badge badge-success">Payed</span>
                                            @endif
                                        @else
                                            @if ($shipment->Filename == null)
                                                <span class="badge badge-outline-primary">Pending Submission</span>
                                            @else
                                                <span class="badge badge-success">Submitted</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td>
                                        @if (Session::get('user_profile')->Role == 'Agent')
                                            @if ($shipment->Filename == null)
                                                <a href="#" id="{{ $shipment->Id }}"
                                                    class="btn btn-sm btn-warning pay">Pay</a>
                                            @else
                                                <span class="badge badge-success">Payed</span>
                                                {{-- <span class="btn btn-outline-info btn-sm p-1"><i class="icon-eye"></i></span> --}}
                                            @endif
                                        @else
                                            <a href="#" class="btn btn-primary">Submit</a>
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
