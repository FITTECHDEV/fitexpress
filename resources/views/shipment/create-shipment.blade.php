@extends('layouts.app')

@section('styles')
    {{-- <link href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/smart_wizard.min.css" rel="stylesheet" --}}
    {{-- type="text/css" /> --}}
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
    <div class="row m-1">
        <div class="col">
            <span class="text-center">All Fields with <span style="color: red">*</span> Are Required</span>
            <button class="btn btn-danger btn-sm float-right" id="reset-btn" type="button">Reset Shipment</button>

        </div>
    </div>
    <form action="#" method="POST">
        <div id="smartwizard">
            <ul>
                <li><a href="#step-1">Step 1<br /><small>Ship From</small></a></li>
                <li><a href="#step-2">Step 2<br /><small>Ship To</small></a></li>
                <li><a href="#step-3">Step 3<br /><small>Package Information</small></a></li>
                {{-- <li><a href="#step-4">Step 4<br /><small>Confirm and Send</small></a></li> --}}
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
                                <label for="shipFromCountryOrTerritory">Country or Territory<span
                                        style="color: red">*</span></label>
                                <select class="form-control form-control-sm" name="shipFromCountryOrTerritory"
                                    id="shipFromCountryOrTerritory" aria-label="Ship From Country or Territory">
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
                        {{-- <div class="col-md-4">
                        <div class="form-group">
                                <label for="shipFromCountryCode">Country Code <span style="color: red">*</span></label>
                                <select class="form-control form-control" name="shipFromCountryCode" id="shipFromCountryCode"
                                aria-label="Ship From Country Code" placeholder="Ship From Country Code">
                                    <option value="" selected disabled>Ship From Country Code</option>
                                </select>
                            </div>

                        </div> --}}
                    </div>
                </div>
                <div id="step-2">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="shipToName">Ship To Name <span style="color: red">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="shipToName" id="shipToName"
                                    aria-label="Consignee's company name." placeholder="Consignee's Company Name.">
                                <span class="error" id="ship_from_name"></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="shipToAccountName">Ship To Account Name <span
                                        style="color: red">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="shipToAccountName"
                                    id="shipToAccountName" aria-label="Contact name at the consinee's location."
                                    placeholder="Contact name at the consinee's location.">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="shipToCity">Ship To City <span style="color: red">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="shipToCity" id="shipToCity"
                                    aria-label="Consignee's City." placeholder="Consignee's City.">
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
                                <label for="shipToAddressLine">Ship To Address Line <span
                                        style="color: red">*</span></label>
                                <textarea class="form-control form-control-sm" name="shipToAddressLine"
                                    id="shipToAddressLine" aria-label="Consignee's Address Line."
                                    placeholder="Consignee's Address Line."></textarea>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="shipToAddressLine">Ship To State/Provice Code <span style="color: red">*
                                        US/CA</span></label>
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
                                <label for="shipToCountryCode">Ship To Country Code <span
                                        style="color: red">*</span></label>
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
                            <select class="form-control form-control-sm" name="packageType" id="packageType"
                                aria-label="Ship From Package Type">
                                <option value="" selected>UPS Express Envelope</option>
                                <option value="">My Packaging</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="packageWeight">Package Weight (kg)<span style="color: red">*</span></label>
                            <input type="text" class="form-control" placeholder="Package Weight" name="packageWeight"
                                id="packageWeight">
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
            });
        });
    </script>
    {{-- <script type="text/javascript" src="https://code.jquery.com/jquery-3.3.1.min.js"></script> --}}
    <script type="text/javascript" src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/jquery.smartWizard.min.js">
    </script>
    <script>
        $(document).ready(function() {

            var btnFinish = $('<button></button>').text('SUBMIT')
                .addClass('btn btn-info submit ')
                .on('click', function() {
                    alert('sherie');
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
                    keyNavigation: true, // Enable/Disable keyboard navigation(left and right keys are used if enabled)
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
                // if (stepNumber == 0 && stepDirection == 'forward') {
                //     alert('stepOne');

                // } else {

                // }

            });

            // External Button Events
            $("#reset-btn").on("click", function() {
                // Reset wizard
                $('#smartwizard').smartWizard("reset");
                $('.submit').hide();
                return true;
            });


        });
    </script>
@endsection
