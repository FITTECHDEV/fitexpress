@extends('layouts.app')

@section('styles')
    {{-- <link href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/smart_wizard.min.css" rel="stylesheet" --}}
        type="text/css" />
    <link href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/smart_wizard_theme_arrows.min.css" rel="stylesheet"
        type="text/css" />
    <style>
        .form-control:focus {
            color: #495057;
            /* background-color: #fff; */
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 0rem rgba(0, 123, 255, .25)
        }

        .btn-secondary:focus {
            box-shadow: 0 0 0 0rem rgba(108, 117, 125, .5)
        }

        .close:focus {
            box-shadow: 0 0 0 0rem rgba(108, 117, 125, .5)
        }

        .mt-200 {
            margin-top: 200px
        }

    </style>
@endsection

@section('content')
    <p><span class="text-center">All Fields with <span style="color: red">*</span> Are Required</span></p>
    <div id="smartwizard">
        <ul>
            <li><a href="#step-1">Step 1<br /><small>Ship From</small></a></li>
            <li><a href="#step-2">Step 2<br /><small>Ship To</small></a></li>
            <li><a href="#step-3">Step 3<br /><small>Package Information</small></a></li>
            <li><a href="#step-4">Step 4<br /><small>Confirm and Send</small></a></li>
        </ul>
        <div class="mt-2">
            <div id="step-1">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="shipFromName">Full Name or Company Name<span style="color: red">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="shipFromName" id="shipFromName"
                                aria-label="Ship From Name" placeholder="Full name or Company name">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="shipFromAttentionName">Attention Name</label>
                            <input type="text" class="form-control form-control-sm" name="shipFromAttentionName"
                                id="shipFromAttentionName" aria-label="Ship From Attention Name"
                                placeholder="Ship From Attention Name">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="shipFromCountryOrTerritory">Country or Territory<span style="color: red">*</span></label>
                                <select class="form-control form-control-sm" name="shipFromCountryOrTerritory" id="shipFromCountryOrTerritory"
                                aria-label="Ship From Country or Territory">
                                <option value="" selected disabled>Select Country or Territory</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="shipFromPhoneNumber">Phone Number <span style="color: red">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="shipFromPhoneNumber"
                                id="shipFromPhoneNumber" aria-label="Ship From Phone Number"
                                placeholder="Ship From Phone Number">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="shipFromAddressLine">Address Line <span style="color: red">*</span></label>
                            <textarea class="form-control" name="shipFromAddressLine" id="shipFromAddressLine"
                                aria-label="Ship From Address Line"
                                placeholder="The Ship from street address including name and number "></textarea>
                        </div>
                    </div>
                    <div class="col-md-4">
                        {{-- <div class="form-group">
                            <label for="shipFromCountryCode">Country Code <span style="color: red">*</span></label>
                            <select class="form-control form-control" name="shipFromCountryCode" id="shipFromCountryCode"
                            aria-label="Ship From Country Code" placeholder="Ship From Country Code">
                                <option value="" selected disabled>Ship From Country Code</option>
                            </select>
                        </div> --}}

                    </div>
                </div>
            </div>
            <div id="step-2">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="shipToName">Ship To Name <span style="color: red">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="shipToName" id="shipToName"
                                aria-label="Consignee's company name." placeholder="Consignee's Company Name.">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="shipToAccountName">Ship To Account Name <span style="color: red">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="shipToAccountName"
                                id="shipToAccountName" aria-label="Contact name at the consinee's location."
                                placeholder="Contact name at the consinee's location.">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="shipToCity">Ship To City <span style="color: red">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="shipToCity"
                                id="shipToCity" aria-label="Consignee's City."
                                placeholder="Consignee's City.">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="shipToPhone">Ship To Phone <span style="color: red">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="shipToPhone" id="shipToPhone"
                                aria-label="Consignee's phone Number." placeholder="Consignee's phone Number.">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="shipToAddressLine">Ship To Address Line <span style="color: red">*</span></label>
                                <textarea class="form-control form-control-sm" name="shipToAddressLine"
                                id="shipToAddressLine" aria-label="Consignee's Address Line."
                                placeholder="Consignee's Address Line."></textarea>
                        </div>
                    </div>
                     <div class="col-md-4">
                        <div class="form-group">
                            <label for="shipToAddressLine">Ship To State/Provice Code <span style="color: red">* US/CA</span></label>
                                <textarea class="form-control form-control-sm" name="shipToAddressLine"
                                id="shipToAddressLine" aria-label="Consignee's Address Line."
                                placeholder="Consignee's Address Line."></textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="shipToPhone">Ship To Postal Code <span style="color: red">* US/CA</span></label>
                            <input type="text" class="form-control form-control-sm" name="shipToPhone" id="shipToPhone"
                                aria-label="Consignee's phone Number." placeholder="Consignee's phone Number.">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="shipToCountryCode">Ship To Country Code <span style="color: red">*</span></label>
                            <select class="form-control form-control" name="shipToCountryCode" id="shipToCountryCode"
                            aria-label="Ship From Country Code" placeholder="Ship From Country Code">
                                <option value="" selected disabled>Ship From Country Code</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div id="step-3" class="">
                <div class="row">
                    <div class="col-md-6">
                        <label for="packageType">Package Type<span style="color: red">*</span></label>
                                <select  class="form-control form-control-sm" name="packageType"
                                id="packageType" aria-label="Ship From Package Type">
                                    <option value="" selected>UPS Express Envelope</option>
                                    <option value="">My Packaging</option>
                                </select>
                        </div>
                    <div class="col-md-3">
                        <label for="packageWeight">Package Weight (kg)<span style="color: red">*</span></label>
                        <input type="text" class="form-control" placeholder="Package Weight" name="packageWeight" id="packageWeight">
                    </div>
                </div>
                <div class="row mt-2 pb-2">
                    <div class="col-md-6">
                        <label for="packageDimension">Package Dimention <span style="color: red">*</span></label>
                        <table>
                            <tr>
                                <td>
                                    <label for="length">Length(cm)</label>
                                    <input type="text" class="form-control" placeholder="Package Length" name="packageLength" id="packageLength">
                                </td>
                                <td>
                                    <label for="width">Width(cm)</label>
                                    <input type="text" class="form-control" placeholder="Package Widht" name="packageWidth" id="packageWidth">
                                </td>
                                <td>
                                    <label for="height">Height(cm)</label>
                                    <input type="text" class="form-control" placeholder="Package Height" name="packageHeight" id="packageHeight">
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div id="step-4" class="">
                <div class="row">
                    <div class="col-md-12">

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {

            // FETCHING DATA FROM JSON FILE
            $.getJSON("../files/country.json", function(data) {
                var code = '';
                // ITERATING THROUGH OBJECTS
                $.each(data, function(key, value) {
                    code += '<option value=' + value.code + '>';
                       code += value.name+'(' ;
                    code += value.code + ')</option>';
                });
                $('#shipToCountryCode').append(code);
                $('#shipFromCountryOrTerritory').append(code);
            });
        });
    </script>
    {{-- <script type="text/javascript" src="https://code.jquery.com/jquery-3.3.1.min.js"></script> --}}
    <script type="text/javascript" src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/jquery.smartWizard.min.js">
    </script>
    <script>
        $(document).ready(function() {

            $('#smartwizard').smartWizard({
                selected: 0,
                theme: 'arrows',
                autoAdjustHeight: true,
                transitionEffect: 'fade',
                showStepURLhash: false,
                // disabledSteps: [0,1],
                transition: {
                    animation: 'slide-swing',
                    speed: '400',
                    easing:''
                }
            });
            // Initialize the leaveStep event
            // $("#smartwizard").on("leaveStep", function(e, anchorObject, currentStepIndex, nextStepIndex, stepDirection) {
            //     return confirm("Do you want to leave the step " + currentStepIndex + "?");
            // });
            // Initialize the showStep event
            // $("#smartwizard").on("showStep", function(e, anchorObject, stepIndex, stepDirection) {
            // alert("You are on step "+stepIndex+" now");
            // });
            // Initialize the stepContent event
            // $("#smartwizard").on("stepContent", function(e, anchorObject, stepIndex, stepDirection) {
            // return "Here is the content for step " + stepIndex;
            // });
            // Show the loader
            $('#smartwizard').smartWizard("loader", "show");


        });
    </script>
@endsection
