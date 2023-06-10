@extends('layouts.app')

@section('title', 'SCM Dashboard')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous">
</script>
@endsection

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card card-body">
            <a target="__blank" href="{{ URL::SignedRoute('shipment.show', [$shipmentData[0]->Id]) }}" class="h3">{{
                $shipmentData[0]->UPSShipmentNo }}</a>
        </div>
        <div class="accordion" id="leftAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#packageInformation" aria-expanded="false" aria-controls="packageInformation">
                        PACKAGE INFORMATION
                    </button>
                </h2>
                <div id="packageInformation" class="accordion-collapse collapse show" data-bs-parent="#leftAccordion">
                    <div class="accordion-body">
                        <table class="table table-striped table-sm">
                            <tbody>
                                <tr>
                                    <th>Total GrossWeight</th>
                                    <td>{{ number_format($shipmentData[0]->TotalGrossWeight, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Total VolumeWeight</th>
                                    <td>{{ number_format($shipmentData[0]->TotalVolumeWeight, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Total Volume</th>
                                    <td>{{ number_format($shipmentData[0]->TotalVolume, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Total ChgWeight</th>
                                    <td>{{ number_format($shipmentData[0]->TotalChgWeight, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#origin"
                        aria-expanded="true" aria-controls="origin">
                        ORIGIN
                    </button>
                </h2>
                <div id="origin" class="accordion-collapse collapse" data-bs-parent="#leftAccordion">
                    <div class="accordion-body">
                        <table class="table table-bordered">
                            <tr>
                                <th>Country</th>
                                <td>{{ $shipmentData[1]->Country}}</td>
                            </tr>
                            <tr>
                                <th>City</th>
                                <td>{{ $shipmentData[1]->City}}</td>
                            </tr>
                            <tr>
                                <th>State/Province</th>
                                <td>{{ $shipmentData[1]->Province}}</td>
                            </tr>
                            <tr>
                                <th>Postal/Zipcode</th>
                                <td>{{ $shipmentData[1]->PinCode}}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#destination" aria-expanded="false" aria-controls="destination">
                        DESTINATION
                    </button>
                </h2>
                <div id="destination" class="accordion-collapse collapse" data-bs-parent="#leftAccordion">
                    <div class="accordion-body">
                        <table class="table table-bordered">
                            <tr>
                                <th>Country</th>
                                <td>{{ $shipmentData[2]->Country}}</td>
                            </tr>
                            <tr>
                                <th>City</th>
                                <td>{{ $shipmentData[2]->City}}</td>
                            </tr>
                            <tr>
                                <th>State/Province</th>
                                <td>{{ $shipmentData[2]->Province}}</td>
                            </tr>
                            <tr>
                                <th>Postal/Zipcode</th>
                                <td>{{ $shipmentData[2]->PinCode}}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        @if ($shipmentData[3])
        <div class="card mt-2">
            <div class="card-header">
                INTERGRATION REPORT
            </div>
            <div class="card-body table-responsive">
                <table class="table table-sm tabel-striped table-condensed table-bordered">
                    <tr>
                        <th>
                            SHIPMENT
                        </th>
                        <td>
                            {{ $shipmentData[3]->FileRespondReceived ?? 'Not Intergrated' }}
                        </td>
                        <td>

                        </td>
                    </tr>
                    <tr>
                        <th>
                            CHARGES
                        </th>
                        <td>
                            {{ $shipmentData[3]->AddChargeRespond ?? 'Not Intergrated' }}
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <th>
                            DOCUMENTS
                        </th>
                        <td>
                            {{ $shipmentData[3]->DocumentRespond ?? 'Not Intergrated' }}
                        </td>
                        <td></td>
                    </tr>
                </table>
            </div>
        </div>
        @endif

    </div>
    <div class="col-md-8">
        <div class="card card-body">
            <div class="accordion accordion-flush" id="accordionExample">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            REVENUE
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <table class="table table-striped table-sm">
                                <tbody>
                                    @php
                                    $total_revenue = 0;
                                    @endphp
                                    @foreach ($revenue as $item)
                                    @php $total_revenue += $item->BaseAmount; @endphp
                                    <tr>
                                        <th>{{ $item->ChargeName }}</th>
                                        <td class="float-end">{{ number_format($item->BaseAmount, 2) }}</td>
                                    </tr>
                                    @endforeach
                                    <tr>
                                        <th class="text-uppercase">Total Revenue</th>
                                        <td class="fs-4 float-end">{{ number_format($total_revenue, 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            COST
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <table class="table table-striped table-sm">
                                <tbody>
                                    @php
                                    $total_cost = 0;
                                    @endphp
                                    @foreach ($cost as $item)
                                    @php $total_cost += $item->BaseAmount; @endphp
                                    <tr>
                                        <th>{{ $item->ChargeName }}</th>
                                        <td class="float-end">{{ number_format($item->BaseAmount, 2) }}</td>
                                    </tr>
                                    @endforeach
                                    <tr>
                                        <th class="text-uppercase">Total Cost</th>
                                        <td class="fs-4 float-end">{{ number_format($total_cost, 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <br>
                <table class="table table-sm table-striped w-50 float-end">
                    @php
                    $return = $total_revenue - $total_cost;
                    @endphp
                    <tr class="fs-4">
                        <th>{{ $return > 0 ? 'PROFIT' : 'LOSS' }}</th>
                        <td class="float-end fs-4">{{ $return}}</td>
                    </tr>
                    <tr>
                        <th></th>
                        <td class="d-none" id="progress">
                            <img src="{{ asset('images/progress.gif') }}" alt="">
                        </td>
                        <td class="float-end" id="buttonsTD">
                            <input type="hidden" id="billId" value="{{ $shipmentData[0]->Id }}">
                            <button class="btn btn-info btn-sm" id="buttonId">
                                Show All Sections <i class="mdi mdi-eye"></i>
                            </button>
                            {{-- <button class="btn btn-outline-warning btn-sm">
                                Re-Calculate <i class="mdi mdi-refresh"></i>
                            </button> --}}
                            <button class="btn btn-outline-success btn-sm" id="bill">
                              {{ $shipmentData[3] ? str_contains($shipmentData[3]->FileRespondReceived, 'Success') ? 'Retrigger' : 'Submit' : 'Submit' }} <i class="mdi mdi-check-all"></i>
                            </button>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    /**
         * Exec billing
        */
        function bill(id){
            return  $.ajax({
                    url: `/push-scm/`+id,
                    type: 'POST',
                    data: {
                        'revenue': @json($revenue),
                        'cost': @json($cost)
                    },
                    dataType: 'json',
                    async: true,
                });
        }
        //   ui formatter
        function toggelProcessing(status){
            switch (status) {
                case 'processing':
                        $('#buttonsTD').addClass('d-none');
                        $('#progress').removeClass('d-none');
                    break;
                case 'failed':
                        $('#buttonsTD').removeClass('d-none');
                        $('#progress').addClass('d-none');
                    break;
                case 'success':
                        $('#buttonsTD').addClass('d-none');
                        $('#progress').addClass('d-none');
                    break;
                default:
                        $('#buttonsTD').removeClass('d-none');
                        $('#progress').addClass('d-none');
                    break;
            }
        }
        //  begin the intergration process
        $('#bill').click(function(){

            let id = $('#billId').val();
            toggelProcessing('processing')

            let response = bill(id);

            response.then(resp =>{

                console.log(resp);

                if (resp.status) {
                    toggelProcessing('success')
                    swal({
                        title: resp.title,
                        text: resp.message,
                        icon: "success",
                        button: "Okay",
                    }).then(function(){
                        window.location.reload();
                    });
                    // redirect / refresh page
                }else{
                    toggelProcessing('failed')
                    swal({
                        title: resp.title,
                        text: resp.message,
                        icon: "warning",
                        button: "Okay",
                    }).then(function(){
                        window.location.reload();
                    });
                }


            }).catch(err => {
                toggelProcessing('failed')
                console.log(err)
                swal({
                    title: resp.title,
                    text: resp.message,
                    icon: "danger",
                    button: "Okay",
                });
            })
        });




    $("#buttonId").click(function() {
    console.log($("#buttonId").text().trim());
    $(".accordion-button").each(function() {
       if($("#buttonId").text().trim() === "Show All") {
            $(this).removeClass("collapsed")
            $(this).attr("aria-expanded", true);
        }
        if($("#buttonId").text().trim() === "Hide All") {
            $(this).addClass("collapsed")
            $(this).attr("aria-expanded", false);
        }
    });

    $(".accordion-collapse").each(function(){
        if($("#buttonId").text().trim() === "Show All") {
            $(this).addClass('show');
        }else{
            $(this).removeClass('show');
        }
    });

    if($("#buttonId").text().trim() === "Show All") {
        // upadte the button to hide all
        $("#buttonId").html('Hide All <i class="mdi mdi mdi-eye-off"></i>');
    }else{
        // upadte the button to hide all
        $("#buttonId").html('Show All <i class="mdi mdi mdi-eye"></i>');
    }

});
</script>
@endsection
