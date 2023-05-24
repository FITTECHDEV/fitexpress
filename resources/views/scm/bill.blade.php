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
                                    <th>LENGTH</th>
                                    <td>0.00</td>
                                </tr>
                                <tr>
                                    <th>WIDTH</th>
                                    <td>0.00</td>
                                </tr>
                                <tr>
                                    <th>HEIGHT</th>
                                    <td>0.00</td>
                                </tr>
                                <tr>
                                    <th>VOL</th>
                                    <td>0.00</td>
                                </tr>
                                <tr>
                                    <th>VOL WEIGHT</th>
                                    <td>0.00</td>
                                </tr>
                                <tr>
                                    <th>WEIGHT</th>
                                    <td>0.00</td>
                                </tr>
                                <tr>
                                    <th>CHGWEIGHT</th>
                                    <td>0.00</td>
                                </tr>
                                <tr>
                                    <th>DECLARED VAL</th>
                                    <td>0.00</td>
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
                                <td>Kenya</td>
                            </tr>
                            <tr>
                                <th>City</th>
                                <td>Nairobi</td>
                            </tr>
                            <tr>
                                <th>State/Province</th>
                                <td>Nairobi</td>
                            </tr>
                            <tr>
                                <th>Postal/Zipcode</th>
                                <td>00100</td>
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
                                <td>India</td>
                            </tr>
                            <tr>
                                <th>City</th>
                                <td>Mimbai</td>
                            </tr>
                            <tr>
                                <th>State/Province</th>
                                <td>Maharashtra</td>
                            </tr>
                            <tr>
                                <th>Postal/Zipcode</th>
                                <td>400056</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

        </div>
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
                                    <tr>
                                        <th>FREIGHT</th>
                                        <td>0.00</td>
                                    </tr>
                                    <tr>
                                        <th>FSC</th>
                                        <td>0.00</td>
                                    </tr>
                                    <tr>
                                        <th>AREA SURCHARGE</th>
                                        <td>0.00</td>
                                    </tr>
                                    <tr>
                                        <th>INSURANCE</th>
                                        <td>0.00</td>
                                    </tr>
                                    <tr>
                                        <th>VAT</th>
                                        <td>0.00</td>
                                    </tr>
                                    <tr>
                                        <th>TOTAL</th>
                                        <td>0.00</td>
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
                                    <tr>
                                        <th>FREIGHT</th>
                                        <td>0.00</td>
                                    </tr>
                                    <tr>
                                        <th>FSC</th>
                                        <td>0.00</td>
                                    </tr>
                                    <tr>
                                        <th>AREA SURCHARGE</th>
                                        <td>0.00</td>
                                    </tr>
                                    <tr>
                                        <th>INSURANCE</th>
                                        <td>0.00</td>
                                    </tr>
                                    <tr>
                                        <th>VAT</th>
                                        <td>0.00</td>
                                    </tr>
                                    <tr>
                                        <th>TOTAL</th>
                                        <td>0.00</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <br>
                <table class="table table-sm table-striped w-50 float-end">
                    <tr>
                        <th>SUB TOTAL</th>
                        <td class="float-end">0.00</td>
                    </tr>
                    <tr>
                        <th>TOTAL</th>
                        <td class="float-end">0.00</td>
                    </tr>
                    <tr class="fs-4">
                        <th>GRAND TOTAL</th>
                        <td class="float-end fs-4">0.00</td>
                    </tr>
                    <tr>
                        <th></th>
                        <td class="float-end">
                            <button class="btn btn-info btn-sm" id="buttonId">
                                Show All <i class="mdi mdi-eye"></i>
                            </button>
                            <button class="btn btn-outline-warning btn-sm">
                                Re-Calculate <i class="mdi mdi-refresh"></i>
                            </button>
                            <button class="btn btn-outline-success btn-sm">
                                Submit <i class="mdi mdi-check-all"></i>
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
