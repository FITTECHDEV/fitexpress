@extends('layouts.app')

@section('styles')
    {{--  --}}
    <link href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/smart_wizard.min.css" rel="stylesheet" --}}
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

        .error {
            color: red,
        }

    </style>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-4">
        <div id="form-errors"></div>

    </div>
</div>
    <div class="row m-1">
        <div class="col">
            <span class="text-center">All Fields with <span style="color: red">*</span> Are Required</span>
            <button class="btn btn-danger btn-sm float-right" id="reset-btn" type="button">Reset Shipment</button>
            <button class="btn btn-info btn-sm float-right mr-1" id="reset-btn" type="button">Save Shipment</button>
        </div>
    </div>
    <form id="shipment">
        <div id="smartwizard">
            <ul>
                <li><a href="#step-1" id="#step_1_res">Step 1<br /><small>Ship From</small></a></li>
                <li><a href="#step-2" id="#step-2">Step 2<br /><small>Ship To</small></a></li>
                <li><a href="#step-3" id="#step-3">Step 3<br /><small>Package Information</small></a></li>
                {{-- <li><a href="#step-4">Step 4<br /><small>Confirm and Send</small></a></li> --}}
            </ul>
            <div class="mt-2">
                <div id="step-1">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="shipFromName">Full Name or Company Name<span style="color: red">*</span></label>
                                <input type="text" value="{{old('shipFromName')}}" class="form-control form-control-sm @error('shipFromName') is-invalid @enderror" name="shipFromName" id="shipFromName"
                                    aria-label="Ship From Name" placeholder="Full name or Company name" autofocus>
                                    @error('shipFromName')
                                        <span class="invalid-feedback">
                                            <strong>{{$message}}</strong>
                                        </span>
                                    @enderror
                                <span id="msg_ship_from_name" class="text-danger"></span>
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
                                <label for="shipFromCountryOrTerritory">Country or Territory<span
                                        style="color: red">*</span></label>
                                <select class="form-control form-control-sm" name="shipFromCountryOrTerritory"
                                    id="shipFromCountryOrTerritory" aria-label="Ship From Country or Territory">
                                    <option value="" selected disabled>Select Country or Territory</option>
                                </select>
                                <span id="msg_ship_from_country_territory" class="text-danger"></span>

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
                                <span id="msg_ship_from_phone" class="text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="shipFromAddressLine">Address Line <span style="color: red">*</span></label>
                                <textarea class="form-control" name="shipFromAddressLine" id="shipFromAddressLine"
                                    aria-label="Ship From Address Line"
                                    placeholder="The Ship from street address including name and number "></textarea>
                                <span id="msg_ship_from_address_line" class="text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="shipFromCity">City <span style="color: red">*</span></label>
                                <input type="text" class="form-control form-control" name="shipFromCity" id="shipFromCity"
                                    aria-label="Ship From City" placeholder="Ship From City">
                                <span id="msg_ship_from_city" class="text-danger"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="step-2">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="shipToName">Full Name or Company Name<span style="color: red">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="shipToName" id="shipToName"
                                    aria-label="Ship To Name" placeholder="Full name or Company name" autofocus>
                                <span id="msg_ship_to_name" class="text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="shipToAttentionName">Attention Name</label>
                                <input type="text" class="form-control form-control-sm" name="shipToAttentionName"
                                    id="shipToAttentionName" aria-label="Ship To Attention Name"
                                    placeholder="Ship To Attention Name">
                                <span id="msg_ship_to_attention_name" class="text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="shipToCountryOrTerritory">Country or Territory<span
                                        style="color: red">*</span></label>
                                <select class="form-control form-control-sm" name="shipToCountryOrTerritory"
                                    id="shipToCountryOrTerritory" aria-label="Ship From Country or Territory">
                                    <option value="" selected disabled>Select Country or Territory</option>
                                </select>
                                <span id="msg_ship_to_country_territory" class="text-danger"></span>

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="shipToPhoneNumber">Phone Number <span style="color: red">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="shipToPhoneNumber"
                                    id="shipToPhoneNumber" aria-label="Ship From Phone Number"
                                    placeholder="Ship To Phone Number">
                                <span id="msg_ship_to_phone" class="text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="shipToAddressLine">Address Line <span style="color: red">*</span></label>
                                <textarea class="form-control" name="shipToAddressLine" id="shipToAddressLine"
                                    aria-label="Ship From Address Line"
                                    placeholder="The Ship To street address including name and number "></textarea>
                                <span id="msg_ship_to_address_line" class="text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="shipToCity">City <span style="color: red">*</span></label>
                                <input type="text" class="form-control form-control" name="shipToCity" id="shipToCity"
                                    aria-label="Ship To City" placeholder="Ship To City">
                                <span id="msg_ship_to_city" class="text-danger"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="step-3" class="">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="packageType">Package Type<span style="color: red">*</span></label>
                            <select class="form-control form-control-sm" name="packageType" id="packageType"
                                aria-label="Ship From Package Type">
                                <option value="02" selected>My Packaging</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="packageWeight">Package Weight (kg)<span style="color: red">*</span></label>
                            <input type="text" class="form-control" placeholder="Package Weight" name="packageWeight"
                                id="packageWeight" autofocus>
                                <span id="msg_package_weight" class="text-danger"></span>
                        </div>
                    </div>
                    <div class="row mt-2 pb-2">
                        <div class="col-md-6">
                            <label for="packageDimension">Package Dimention <span style="color: red">*</span></label>
                            <table>
                                <tr>
                                    <td>
                                        <label for="length">Length(cm)</label>
                                        <input type="text" class="form-control" placeholder="Package Length"
                                            name="packageLength" id="packageLength">
                                          <span id="msg_package_length" class="text-danger"></span>
                                    </td>
                                    <td>
                                        <label for="width">Width(cm)</label>
                                        <input type="text" class="form-control" placeholder="Package Widht"
                                            name="packageWidth" id="packageWidth">

                                    </td>
                                    <td>
                                        <label for="height">Height(cm)</label>
                                        <input type="text" class="form-control" placeholder="Package Height"
                                            name="packageHeight" id="packageHeight">
                                            <span id="msg_package_height" class="text-danger"></span>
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
    </form>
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
                    code += value.name + '(';
                    code += value.code + ')</option>';
                });
                $('#shipToCountryCode').append(code);
                $('#shipFromCountryOrTerritory').append(code);
                $('#shipToCountryOrTerritory').append(code);
            });
        });
    </script>
    <script type="text/javascript" src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/jquery.smartWizard.min.js">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/js-cookie@3.0.1/dist/js.cookie.min.js"></script>
    <script>
        $(document).ready(function() {
            $( '#form-errors' ).hide();

            var btnFinish = $('<button></button>').text('SUBMIT')
                .addClass('btn btn-info submit btn-sm')
                .on('click', function() {
                    // validate the form
                    // console.log('validating');
                    $("form").on('submit', function(e) {
                        e.preventDefault();
                        // validate weight
                        var package_weight = $("#packageWeight").val();
                        if (!package_weight && package_weight.length <= 0) {
                            $("#msg_package_weight").html("Package Weight Is Required");
                            return false;
                        } else {
                            $("#msg_package_weight").html("").hide();
                        }
                        // validate length
                        var package_length = $("#packageLength").val();
                        if (!package_length && package_length.length <= 0) {
                            $("#msg_package_length").html("Package Weight Is Required");
                            return false;
                        } else {
                            $("#msg_package_length").html("").hide();
                        }
                        // validate width
                        var package_width = $("#packageWidth").val();
                        if (!package_width && package_width.length <= 0) {
                            $("#msg_package_width").html("Package Weight Is Required");
                            return false;
                        } else {
                            $("#msg_package_width").html("").hide();
                        }
                        // validate height
                        var package_height = $("#packageHeight").val();
                        if (!package_height && package_height.length <= 0) {
                            $("#msg_package_height").html("Package Weight Is Required");
                            return false;
                        } else {
                            $("#msg_package_height").html("").hide();
                        }
                        // get form inputs
                        var form_data = $(this).serializeArray();
                        // console.log(form_data);
                        $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });
                        $.ajax({
                            url :'{{route("shipment.store")}}',
                            type: 'POST',
                            dataType: 'json',
                            data:  form_data,
                            success:function(response){
                                // console.log(response);
                                $( '#form-errors' ).hide();
                                $('#reset-btn').click();
                                alert('shipment created');
                            },
                            error:function(err){
                                console.log(err);
                                // var errorsHtml = '';
                                // $.each(errors['errors'], function (index, value) {
                                //     console.log(value);
                                //     if (index == "shipFromName") {
                                //         // got to step one
                                //         //TODO: go to step function

                                //     }
                                //     $.each(value, function(k, v){
                                //         errorsHtml += '<li>'+ v + '</li>'; //showing only the first error.
                                //     });
                                // });
                                // $( '#form-errors' ).show();
                                // $( '#form-errors' ).html( errorsHtml );
                                // // step 1 errors

                                // step 2 errors

                                // step 3 errors
                            }
                        });
                    });
                });

            $('#smartwizard').smartWizard({
                selected: 0, // Initial selected step, 0 = first step
                theme: 'arrows', // theme for the wizard, related css need to include for other than default theme
                justified: true, // Nav menu justification. true/false
                darkMode: false, // Enable/disable Dark Mode if the theme supports. true/false
                autoAdjustHeight: true, // Automatically adjust content height
                cycleSteps: false, // Allows to cycle the navigation of steps
                backButtonSupport: true, // Enable the back button support
                enableURLhash: true, // Enable selection of the step based on url hash
                transition: {
                    animation: 'slide-swing', // Effect on navigation, none/fade/slide-horizontal/slide-vertical/slide-swing
                    speed: '400', // Transion animation speed
                    easing: '' // Transition animation easing. Not supported without a jQuery easing plugin
                },
                toolbarSettings: {
                    toolbarPosition: 'bottom', // none, top, bottom, both
                    toolbarButtonPosition: 'center', // left, right, center
                    showNextButton: true, // show/hide a Next button
                    showPreviousButton: true, // show/hide a Previous button
                    toolbarExtraButtons: [
                        btnFinish
                    ] // Extra buttons to show on toolbar, array of jQuery input/buttons elements
                },
                anchorSettings: {
                    anchorClickable: true, // Enable/Disable anchor navigation
                    enableAllAnchors: false, // Activates all anchors clickable all times
                    markDoneStep: true, // Add done state on navigation
                    markAllPreviousStepsAsDone: true, // When a step selected by url hash, all previous steps are marked done
                    removeDoneStepOnNavigateBack: false, // While navigate back done step after active step will be cleared
                    enableAnchorOnDoneStep: true // Enable/Disable the done steps navigation
                },
                keyboardSettings: {
                    keyNavigation: false, // Enable/Disable keyboard navigation(left and right keys are used if enabled)
                    keyLeft: [37], // Left key code
                    keyRight: [39] // Right key code
                },
                lang: { // Language variables for button
                    next: 'Next',
                    previous: 'Previous'
                },
                disabledSteps: [], // Array Steps disabled
                errorSteps: [], // Highlight step with errors
                hiddenSteps: [] // Hidden steps
            });

            $('.submit').hide();

            $('#smartwizard').on("leaveStep", function(e, anchorObject, stepNumber, stepDirection) {

                if (stepNumber != 1 || stepDirection != 'forward') {
                    $('.submit').hide();
                } else {
                    $('.submit').show(); // show the button extra only in the last page
                }

                //validation
                if (stepNumber == 0 && stepDirection == 'forward') {
                    // validate ship from name
                    var ship_from_name = $("#shipFromName").val()
                    if (!ship_from_name && ship_from_name.length <= 0) {
                        $("#msg_ship_from_name").html("Ship From Name Is Required");
                        return false;
                    } else {
                        $("#msg_ship_from_name").html("").hide();
                    }
                    //    validate country or territory
                    var ship_from_country_territory = $("#shipFromCountryOrTerritory").val();
                    if (!ship_from_country_territory && ship_from_country_territory == null) {
                        $("#msg_ship_from_country_territory").html(
                            "Ship From Country Or Territory Is Required")
                        return false;
                    } else {
                        $("#msg_ship_from_country_territory").html("").hide();
                    }

                    // validate ship from phone number
                    var ship_from_phone = $("#shipFromPhoneNumber").val()
                    if (!ship_from_phone && ship_from_phone.length <= 0) {
                        $("#msg_ship_from_phone").html("Ship From Phone Is Required");
                        return false;
                    } else {
                        $("#msg_ship_from_phone").html("").hide();
                    }

                    // validate addressline
                    var ship_from_address_line = $("#shipFromAddressLine").val()
                    if (!ship_from_address_line && ship_from_address_line.length <= 0) {
                        $("#msg_ship_from_address_line").html("Ship From Phone Is Required");
                        return false;
                    } else {
                        $("#msg_ship_from_address_line").html("").hide();
                    }
                    // validate addressline
                    var ship_from_city = $("#shipFromCity").val()
                    if (!ship_from_city && ship_from_city.length <= 0) {
                        $("#msg_ship_from_city").html("Ship From City Is Required");
                        return false;
                    } else {
                        $("#msg_ship_from_city").html("").hide();
                    }
                }

                if (stepNumber == 1 && stepDirection == 'forward') {
                    // validate ship to name
                    var ship_to_name = $("#shipToName").val()
                    if (!ship_to_name && ship_to_name.length <= 0) {
                        $("#msg_ship_to_name").html("Ship To Name Is Required");
                        return false;
                    } else {
                        $("#msg_ship_to_name").html("").hide();
                    }
                    // validate ship to name
                    var ship_to_country_territory = $("#shipToCountryOrTerritory :selected").val();
                    if (!ship_to_country_territory && ship_to_country_territory.length <= 0) {
                        $("#msg_ship_to_country_territory").html("Ship To Country or Territory Is Required");
                        return false;
                    } else {
                        $("#msg_ship_to_country_territory").html("").hide();
                    }

                     // validate ship from phone number
                    var ship_to_phone = $("#shipToPhoneNumber").val();
                    if (!ship_to_phone && ship_to_phone.length <= 0) {
                        $("#msg_ship_to_phone").html("Ship To Phone Number Is Required");
                        return false;
                    } else {
                        $("#msg_ship_to_phone").html("").hide();
                    }
                    // validate ship from phone number
                    var ship_to_address_line = $("#shipToAddressLine").val();
                    if (!ship_to_address_line && ship_to_address_line.length <= 0) {
                        $("#msg_ship_to_address_line").html("Ship To Address line Is Required");
                        return false;
                    } else {
                        $("#msg_ship_to_address_line").html("").hide();
                    }

                     // validate ship to address line
                    var ship_to_city = $("#shipToCity").val()
                    if (!ship_to_city && ship_to_city.length <= 0) {
                        $("#msg_ship_to_city").html("Ship To City Is Required");
                        return false;
                    } else {
                        $("#msg_ship_to_city").html("").hide();
                    }

                }

            });

            // External Button Events
            $("#reset-btn").on("click", function() {
                // Reset wizard
                $('#smartwizard').smartWizard("reset");

                $('.submit').hide();
                $('#shipment')[0].reset();
                return true;
            });

            // remember the selected value
            var selectedVal = jQuery.cookie("selected-val");
            var selectedVal2 = jQuery.cookie("selected-val2");
            if (selectedVal || selectedVal2) {
                jQuery("#ship_from_country_territory").val(selectedVal);
                jQuery("#ship_to_country_territory").val(selectedVal2);
            }
            jQuery("#ship_from_country_territory").on("change", function() {
                var selection = jQuery(this).val();
                jQuery.cookie("selected-val", selection, {
                    expires: 365,
                    path: '/shipment/create#step-1'
                })
            });

            jQuery("#ship_to_country_territory").on("change", function() {
                var selection2 = jQuery(this).val();
                jQuery.cookie("selected-val2", selection2, {
                    expires: 365,
                    path: '/shipment/create#step-2'
                })
            });
        });
    </script>
@endsection
