@extends('layouts.app')

@section('title', 'Calculator')

@section('content')

    <div class="pricing card-deck flex-column  mb-3">
        <div class="card card-pricing popular shadow px-3 mb-4">
            <span class="h6 w-60 mx-auto px-4 py-1 rounded-bottom bg-primary text-white shadow-sm">Calculate Shipment
                Charges</span>
            <div class="card-body pt-0">
                <div class="row">
                    <div class="col-xl-6 col-sm-12 col-lg-6 col-md-6">
                        <form action="" id="calculator">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="serviceType">Service Type</label>
                                    <select name="serviceType" id="serviceType" class="form-control form-control-sm p-1">
                                        <option value="Export" selected>Export</option>
                                        <option value="Local">Local</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <div class="" id="shipFromCountryCodeDiv">
                                        <label for="shipFromCountryCode">Ship From Country</label>
                                        <select class="form-control form-control-sm p-1" name="shipFromCountryCode"
                                            id="shipFromCountryCode">
                                            <option value="" selected disabled>Select From Country</option>
                                            @forelse ($countries as $country)
                                                {{-- <!-- $country->CountCode --> --}}
                                                <option value="{{ $country->CountCode }}"
                                                    @if (old('shipFromCountryCode', $country->CountCode) == 'KE') selected @endif>
                                                    {{ $country->CountryName }}</option>
                                            @empty
                                                <option value="" disabled>No Country Data</option>
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="d-none" id="shipFromProvinceStateDiv">
                                        <label for="shipFromProvinceState">Ship From Province</label>
                                        <select name="shipFromProvinceState" id="shipFromProvinceState"
                                            class="form-control form-control-sm shipFromProvinceStateLocal" required>
                                            <option disabled selected>Select Province</option>
                                            @foreach ($locations as $localLocation)
                                                <option value="{{ $localLocation->Code }}" pr_id="{{ $localLocation->Id }}"
                                                    code="{{ $localLocation->Code }}"
                                                    @if (old('shipFromProvinceState') == $localLocation->Name) selected @endif>
                                                    {{ ucwords(strtolower($localLocation->Name)) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-sm-6 ">
                                    <div class="" id="shipToCountryCodeDiv">
                                        <label for="shipToCountryCode">Ship To Country</label>
                                        <select class="form-control form-control-sm p-1" name="shipToCountryCode"
                                            id="shipToCountryCode">
                                            <option value="" selected disabled>Select Country</option>
                                            @forelse ($countries as $country)
                                                <option value="{{ $country->CountCode }}"
                                                    surcharge_criteria="{{ $country->SurchargeBasedOn ?? 'null' }}"
                                                    @if (old('shipToCountryCode') == $country->CountCode) selected @endif>
                                                    {{ $country->CountryName }}
                                                </option>
                                            @empty
                                                <option value="" disabled>No Country Data</option>
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="d-none" id="shipToProvinceStateDiv">
                                        <label for="shipToProvinceState">Ship To Province</label>
                                        <select name="shipToProvinceState" id="shipToProvinceState"
                                            class="form-control form-control-sm shipToProvinceState" required>
                                            <option disabled selected>Select Province</option>
                                            @foreach ($locations as $localLocation)
                                                <option value="{{ $localLocation->Code }}" pr_id="{{ $localLocation->Id }}"
                                                    code="{{ $localLocation->Code }}"
                                                    @if (old('shipToProvinceState') == $localLocation->Name) selected @endif>
                                                    {{ ucwords(strtolower($localLocation->Name)) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <label for="cityZipCode" id="cityZipCodeLabel">Ship To ZipCode</label>
                                    <input type="text" name="cityZipCode" id="cityZipCode"
                                        class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-sm-6">
                                    <label class="documentType">Document Type</label>
                                    <select class="custom-select @error('documentType') is-invalid @enderror"
                                        name="documentType" id="documentType">
                                        <option value="ExpSaverL" @if (old('documentType') == 'ExpSaverL') selected @endif>
                                            Letter</option>
                                        <option value="ExpSaverD" @if (old('documentType') == 'ExpSaverD') selected @endif>
                                            Document</option>
                                        <option value="ExpSaver" @if (old('documentType') == 'ExpSaver') selected @endif>
                                            Non - Document</option>
                                        <option value="ExpSavero" @if (old('documentType') == 'ExpSavero') selected @endif>
                                            Local</option>
                                    </select>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class=" ">
                                        <label for="paymentTerms">Payment Terms</label>
                                        <select class="custom-select @error('paymentTerms') is-invalid @enderror"
                                            name="paymentTerms" id="paymentTerms">
                                            <option value="P/P">Freight Prepaid</option>
                                            {{-- <option value="F/C">Freight Collect</option> --}}
                                            {{-- <option value="F/D">Free Domicile</option> --}}
                                        </select>
                                        <input type="hidden" name="paymentTermsName" id="paymentTermsName">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                {{-- package type --}}
                                <div class="col-md-6 col-sm-6">
                                    <label for="packageType">Package Type </label>
                                    <select
                                        class="custom-select form-control-sm @error('packageType') is-invalid @enderror"
                                        name="packageType" id="packageType">
                                        <option value="02" @if (old('packageType') == '02') selected @endif>My
                                            Packaging
                                        </option>
                                        <option value="01" @if (old('packageType') == '01') selected @endif>
                                            Express
                                            Envelope </option>
                                        {{-- <option value="21" @if (old('packageType') == '21') selected @endif>UPS Express Box --}}
                                        </option>
                                    </select>
                                    <input type="hidden" name="packageTypeName" id="packageTypeName">
                                    <span id="msg_package_type" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-6 col-sm-6 text-center">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="package_weight">Package Weight</label>
                                            <input type="text" name="package_weight"
                                                class="form-control form-control-sm" id="package_weight" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="packageQuantity">Add Package(s)</label>
                                            <button type="button" class="btn btn-outline-info btn-sm" id="addPackageBtn"
                                                data-toggle="modal" data-target="#addPackageModal">
                                                <i class="fa fa-plus"></i> Add/edit
                                            </button>
                                        </div>
                                    </div>
                                    {{-- <input type="number" name="packageQuantity" id="packageQuantity" min="1"
                                        onkeyup="if((this.value < 0) || (this.value == 0)){this.value = ''}"
                                        value="{{ old('packageQuantity', 1) }}"
                                        class="form-control form-control-md text-right number_input">
                                    <span id="msg_package_quantity" class="text-danger text-sm"></span> --}}
                                    {{-- </div>
                                <div class="col-md-3 col-sm-3"> --}}


                                </div>
                            </div>
                            <div class="row" style="">

                            </div>
                            <div class="row">
                                <div class="col-md-6 col-sm-12">
                                    <div class="row">
                                        <div class="col-md-6 col-sm-6">
                                            <label for="">DeclaredValue </label>
                                            <input type="text" name="declaredValueForCarriage"
                                                class="form-control form-control-sm @error('declaredValueForCarriage') is-invalid @enderror number_input num_input"
                                                value="{{ old('declaredValueForCarriage', 0) }}"
                                                id="declaredValueForCarriage">
                                            <span id="msg_declared_value_for_carriage" class="text-danger text-sm"></span>
                                        </div>
                                        <div class="col-md-6 col-sm-6">
                                            <div class="">
                                                <div class="text-center">
                                                    <label>Insurance Required </label>
                                                    <input type="checkbox" name="insuranceCheckBox"
                                                        id="insuranceCheckBox" class="checkbox style-2 ">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <div class="row">
                                        {{-- volumetric weight --}}
                                        <div class="col-md-6 col-sm-6">
                                            <div class="">
                                                <label for="volumetricWeight">Volumetric Weight</label>
                                                <input type="text" readonly="readonly" name="volumetricWeight"
                                                    id="volumetricWeight" value="{{ old('volumetricWeight') }}"
                                                    class="form-control form-control-sm @error('volumetricWeight') is-invalid @enderror text-right">
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-6">
                                            <div class="">
                                                <label for="chargeableWeight">Chargeable Weight</label>
                                                <input type="text" readonly="readonly" name="chargeableWeight"
                                                    id="chargeableWeight" value="0.5"
                                                    class="form-control form-control-sm num_input @error('chargeableWeight') is-invalid @enderror">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row justify-content-center">
                                <div class="col col-lg-6 col-md-6 text-center ">
                                    <button class="btn btn-primary btn-block btn-md  mb-3 mt-2" id="submit"
                                        type="submit"><span class="h4">Calculate</span> </button>
                                </div>
                            </div>
                        </form>

                        {{-- add package modal --}}
                        <div class="modal fade modlal-md" data-backdrop="static" data-keyboard="false"
                            id="addPackageModal" tabindex="-1" role="dialog" aria-labelledby="addPackageModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="addPackageModalLabel">
                                            Package(s) Details
                                        </h5>
                                        <a href="#" class="h5" style="text-decoration: none"
                                            id="newPackage"><i class="fa fa-plus"></i> New</a>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form class="packages" name="packages" id="packages">
                                        <div class="modal-body m-0 p-2">
                                            <div class="packageDetails" id="packageDetails">
                                                <div class="row">
                                                    <div class="col-md-12 col-12" id="defaultRow">
                                                        <div class="row">
                                                            <div class="col-md-3 col-3">
                                                                <label for="">Legnth</label>
                                                                <input type="text" name="package_length[]"
                                                                    class="form-control form-control-sm">
                                                            </div>
                                                            <div class="col-md-3 col-3">
                                                                <label for="">Width</label>
                                                                <input type="text" name="package_width[]"
                                                                    class="form-control form-control-sm">
                                                            </div>
                                                            <div class="col-md-3 col-3">
                                                                <label for="">Height</label>
                                                                <input type="text" id="package_height"
                                                                    name="package_height[]"
                                                                    class="form-control form-control-sm">
                                                            </div>
                                                            <div class="col-md-3 col-3">
                                                                <label for="">Weight</label>
                                                                <input type="text" name="package_weight[]"
                                                                    class="form-control form-control-sm">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="clonedPackageDetails"></div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary float-right"
                                                data-dismiss="modal">Close</button>
                                            <button type="submit" id="packageSubmitBtn"
                                                class="btn btn-success float-right">Add Package(s)</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-xl-6 col-sm-12 col-lg-6 col-md-6">
                        <div class="pricing card-deck flex-column  mb-3">
                            <div class="card card-pricing px-3 mb-4" style="">
                                <span
                                    class="h6 w-60 mx-auto px-4 py-1 rounded-bottom bg-primary text-white shadow-sm">Rates
                                    In KES</span>
                                <div class="card-body pt-0 ">
                                    <input type="hidden" name="shippersAccountNumber" id="shippersAccountNumber"
                                        value="{{ Auth::user()->userProfile->ClientCode }}">
                                    <div id='service-providers-rates'>
                                        <!-- Service Providers Content -->
                                    </div>
                                    <div class="card shadow-lg p-2">
                                        <p class="font-weight-bold">Share Quote: <span class="fa fa-envelope"
                                                style="font-size:24px; color: blue;" data-toggle="tooltip" title="Email"
                                                id="shareQuote"></span>
                                        </p>
                                    </div>
                                    <div id="tableLoader" class="d-none">
                                        <img src="{{ asset('images/loader_min.gif') }}" id="loader">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    </div>
@endsection
@section('styles')
    <style>
        .num_input {
            text-align: right;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/smartwizard@5/dist/css/smart_wizard_all.min.css" rel="stylesheet"
        type="text/css" />
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" />
@endsection

@section('scripts')
    <script>
        /*Strictly number input*/
        let regExp = new RegExp('[a-zA-Z]');
        let inputVal = '';
        $('.number_input').on('keydown keyup', function(e) {
            let value = $(this).val();
            /* Do not allow alphabets to be entered.*/
            if (regExp.test(value)) {
                $(this).val(inputVal);
            } else {
                inputVal = value;
            }
        });
    </script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/smartwizard@5/dist/js/jquery.smartWizard.min.js"></script>
    <script src="{{ asset('js/shipment/jquery.number.min.js') }}"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(function() {

            /*variable declaration*/
            let packages = [];

            let ServiceType = $('#serviceType option:selected').val(),
                inc = $('#insuranceCheckBox').is(':checked') ? true : false,
                surchargeCriteria = $('#shipToCountryCode option:selected').attr('surcharge_criteria'),
                org = $('#shipFromCountryCode option:selected').val(),
                /*$('#shipFromProvinceStateCode').val()*/
                dest = $('#shipToCountryCode option:selected').val(),

                docType = 'ExpSaver',
                chgWeight = $('#chargeableWeight').val(),
                sur = 0,
                // surchargeType = '',
                packageType = $("#packageType option:selected").text(),
                data = {
                    'ClientCode': $('#shippersAccountNumber').val(),
                    'OriginCountry': org,
                    'DestCountryCode': dest,
                    'ServiceClass': docType,
                    'ServiceType': ServiceType,
                    'WeightinKG': parseFloat(chgWeight),
                    'DeclaredValue': $('#declaredValueForCarriage').val(),
                    'DeclaredValueCurr': 'USD',
                    'ChargeType': 'Revenue',
                    'FreightType': 'Prepaid',
                    'InsuranceRequired': inc,
                    // 'surchargeCheck': sur,
                    // 'surchargeType': surchargeType,
                    'ZipCode': $('#cityZipCode').val() ?? '',
                    'Criteria': $('#shipToCountryCode option:selected').attr('surcharge_criteria') ?? '',
                    'PackageType': packageType,
                },
                calculations = {};

            $('#shipToCountryCode').on('change', function() {
                data.DestCountryCode = $('#shipToCountryCode option:selected').val();

            });

            $('#cityZipCode').on('change', function() {
                data.ZipCode = $('#cityZipCode').val();
            });
            $('#declaredValueForCarriage').on('change keyup', function() {
                data.DeclaredValue = $('#declaredValueForCarriage').val();
                /*check surcharge and update*/
            });
            $('#shipFromCountryCode').on('change', function() {
                data.OriginCountry = $('#shipFromCountryCode option:selected').val();
                /*check surcharge and update*/
            });
            $('#shipFromProvinceState').on('change', function() {
                data.OriginCountry = $('#shipFromProvinceState option:selected').val();
                /*check surcharge and update*/
            });
            $('#shipToProvinceState').on('change', function() {
                data.DestCountryCode = $('#shipToProvinceState option:selected').val();
                /*check surcharge and update*/
            });
            $('#insuranceCheckBox').on('change', function() {
                data.InsuranceRequired = $('#insuranceCheckBox').is(':checked') ? true : false;
                /*check surcharge and update*/
            });
            $('#documentType').on('change', function() {
                data.ServiceClass = $('#documentType option:selected').val();
                /*check surcharge and update*/
            });

            $('#serviceType').on('change', function() {
                $('input').removeClass('is-invalid');
                /*update service type*/
                data.ServiceType = $('#serviceType option:selected').val();
                data.DestCountryCode = '';
                data.OriginCountry = '';
                /*show shipto Province and ship from province*/
                if (data.ServiceType == 'Local') {
                    $('#shipToProvinceStateDiv').show(100).removeClass('d-none');
                    $('#shipFromProvinceStateDiv').removeClass('d-none');
                    $('#shipToCountryCodeDiv').addClass('d-none');
                    $('#shipFromCountryCodeDiv').addClass('d-none');
                    /*update document type to local*/
                    $('#documentType').val('ExpSavero');
                    /*Update declared value to KES*/
                    data.DeclaredValueCurr = 'KES';
                    data.ServiceClass = 'ExpSavero';

                } else {
                    $('#shipToProvinceStateDiv').addClass('d-none');
                    $('#shipFromProvinceStateDiv').addClass('d-none');
                    $('#shipToCountryCodeDiv').removeClass('d-none');
                    $('#shipFromCountryCodeDiv').removeClass('d-none');
                    /*Update Declared Value to USD*/
                    data.DeclaredValueCurr = 'USD';

                }

            });
            /*get the packages*/
            /*form submission action*/
            /*Add package click function*/
            let total_inputs = 1;
            $('#newPackage').on('click', function() {
                total_inputs++;
                $('#defaultRow').removeClass("col-md-12 col-12").addClass("col-md-10 col-10");
                let new_pkg_id = 'packageDetails_' + total_inputs;
                $('#clonedPackageDetails').append(`<div class="row pt-1" id=` + new_pkg_id +
                    `>
                                                            <div class="col-md-10 col-10">
                                                                <div class="row">
                                                                    <div class="col-md-3 col-3">
                                                                        <input type="text" name="package_length[]"
                                                                            class="form-control form-control-sm">
                                                                    </div>
                                                                    <div class="col-md-3 col-3">
                                                                        <input type="text" name="package_width[]"
                                                                            class="form-control form-control-sm">
                                                                    </div>
                                                                    <div class="col-md-3 col-3">
                                                                        <input type="text" id="package_height" name="package_height[]"
                                                                            class="form-control form-control-sm">
                                                                    </div>
                                                                    <div class="col-md-3 col-3">
                                                                        <input type="text" name="package_weight[]"
                                                                            class="form-control form-control-sm">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-2 col-2 text-left">
                                                                <a href="#" class="text-danger" id="trashInputs" del_code=` +
                    new_pkg_id + `><i class="fa fa-trash"></i></a>
                                                            </div>
                                                        </div>`);
            });

            $(document).on("click", '#trashInputs', function() {
                let del_code = $(this).attr('del_code');
                $('#' + del_code).remove();
            });

            /* add packages */
            $('form[name="packages"]').on('submit', function(e) {
                e.preventDefault();

                let form_data = $(this).serializeArray();

                var package_height = $("input[name='package_height[]']").map(function() {
                    return $(this).val();
                }).get();
                var package_length = $("input[name='package_length[]']").map(function() {
                    return $(this).val();
                }).get();
                var package_width = $("input[name='package_width[]']").map(function() {
                    return $(this).val();
                }).get();
                var package_weight = $("input[name='package_weight[]']").map(function() {
                    return $(this).val();
                }).get();

                var me_weight = 0;
                package_weight.forEach(function(num) {
                    me_weight += parseFloat(num) || 0;
                });

                var vol_weight = 0;
                var vol = package_height.map(function(x, index) {
                    var curMult = x * package_length[index] * package_width[index];
                    return parseFloat(curMult).toFixed(2);
                });
                vol.forEach(function(num) {
                    vol_weight += parseFloat(num) || 0;
                });


                data.WeightinKG = (me_weight > (vol_weight / 5000)) ? me_weight : (vol_weight / 5000);
                /* clean up the table > append new data*/
                $('#package_weight').val(me_weight);
                $('#chargeableWeight').val(parseFloat(data.WeightinKG).toFixed(2));
                $('#volumetricWeight').val(parseFloat(vol_weight / 5000).toFixed(2));

            });

            $('#submit').on('click', function(e) {
                e.preventDefault();
                /*Validate*/
                let val = validation();
                /*console.log(val);*/
                if (val) {
                    start();

                    setTimeout(() => {
                        calculate();
                    }, 1000);

                }

            });

            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            $('#shareQuote').on('click', function() {

                data.orgCountry = $('#shipFromCountryCode option:selected').text().trim();
                data.dstCountry = $('#shipToCountryCode option:selected').text().trim();
                data.totCharge = $('.totalAmntroundTblDisp').text();

                if (data.totCharge.length == 0 || data.orgCountry.length == 0 || data.dstCountry.length ==
                    0) {
                    alert("Click Calculate Before Sending the quote.");
                } else {
                    Swal.fire({
                        // icon:'info',
                        title: 'Customer Email Address',
                        input: 'email',
                        // inputLabel: 'Your email address',
                        inputPlaceholder: 'Enter Customer email address',
                        showCancelButton: true,
                        cancelButtonColor: '#d33',
                        allowOutsideClick: false,
                        padding: '0px',
                        // width: 600,
                        // showCloseButton: true,
                        cancelButtonText: '<i class="fa fa-close"></i> Cancel !',
                        confirmButtonText: '<i class="fa fa-paper-plane"></i> Send Quote!',
                        confirmButtonAriaLabel: 'Send Quote!',
                        showLoaderOnConfirm: true,
                        allowOutsideClick: () => !Swal.isLoading(),
                    }).then((result) => {
                        if (result.isConfirmed) {

                            $('#shareQuote').html(
                                'Sending Quote <i class="fa fa-spinner fa-spin"></i>');

                            $.ajax({
                                type: "GET",
                                data: {
                                    'email': result.value,
                                    'data': data,
                                },
                                url: 'send-quote',
                                success: function(response) {
                                    $('#shareQuote').html('');
                                    if (response.status) {
                                        Swal.fire({
                                            title: "Quote Sent !",
                                            text: "Quote Has Been Sent to the Customer.",
                                            type: "success",
                                            icon: "success"
                                        });
                                    } else {
                                        Toast.fire({
                                            icon: 'warning',
                                            title: 'Something Went Wrong ! Try again !!'
                                        });
                                    }
                                },
                                error: function(data) {

                                    $('#shareQuote').html('');

                                    Toast.fire({
                                        icon: 'warning',
                                        title: 'Something Went Wrong ! Try again !!'
                                    });
                                }
                            });
                        }
                    }).catch((err) => {
                        console.log(err);
                    });
                }

            });

            function start() {
                /*console.log('start');*/
                /*calculate*/
                $('#submit').attr('disabled', 'true').html('Calculating <i class="fa fa-spinner fa-spin"></i>');
                /*Hide the table*/
                $('#pricingTable').addClass('d-none');
                /*Show loader*/
                $('#tableLoader').removeClass('d-none');
            }

            function stop() {
                /*console.log('stop');*/
                $('#submit').removeAttr('disabled').html('<span class="h4">Calculate</span>');
                /*Show the table*/
                $('#pricingTable').removeClass('d-none');
                /*hide loader*/
                $('#tableLoader').addClass('d-none');
            }
            /*validation*/
            function validation() {
                let validation = true;
                let shipFromCountryCode = $('#shipFromCountryCode option:selected');
                let shipToCountryCode = $('#shipToCountryCode option:selected');
                let documentType = $('#documentType');
                let paymentTerms = $('#paymentTerms');
                let packageTypeVal = $('#packageType option:selected');
                let packageQuantitytVal = $('#packageQuantity');
                let packageWeightVal = $('#packageWeight');
                let declaredValueForCarriageVal = $('#declaredValueForCarriage');
                let packageLength = $('#packageLength');
                let packageWidth = $('#packageWidth');
                let packageHeight = $('#packageHeight');

                if (shipFromCountryCode.val().length == '') {
                    validation = false;
                    $('#shipFromCountryCode').addClass('is-invalid');
                } else {
                    $('#shipFromCountryCode').removeClass('is-invalid');
                }
                if (data.DestCountryCode == 0) {
                    validation = false;
                    alert('Check ShipTo Country/Province');
                }

                if (data.ServiceClass == 'ExpSaverL' && data.WeightinKG > 0.5) {
                    validation = false;
                    alert('Weight weight should be less than 0.5 KGs');
                }

                if (data.ServiceClass == 'ExpSaverD' && data.WeightinKG > 5) {
                    validation = false;
                    alert('Weight weight should be less than 5 KGs');

                }


                /*Document type*/
                if (documentType.val().length == 0) {
                    validation = false;
                    documentType.addClass('is-invalid');
                    /*$('#msg_package_type').text('This Field is Required.');*/
                } else {
                    documentType.removeClass('is-invalid');
                    /*$('#msg_package_type').text('');*/
                }

                /*Ship packageType validation*/
                if (packageTypeVal.val().length == 0) {
                    validation = false;
                    packageTypeVal.addClass('is-invalid');
                    /*$('#msg_package_type').text('This Field is Required.');*/
                } else {
                    packageTypeVal.removeClass('is-invalid');
                    /*$('#msg_package_type').text('');*/
                }



                return validation;
            }

            $('#serviceClass').on('change', function() {

                let sc = $(this).val();
                data.ServiceClass = sc;
                let val = validation();
                /*console.log(val);*/
                if (val) {
                    start();

                    setTimeout(() => {
                        calculate();
                    }, 1000);

                } else {
                    return;
                }
            });

            /*Process contract details*/
            // function calculate(param = null) {
            //     let status = true;
            //     console.log(data);
            //     $.ajax({
            //         url: '/get-fitexpress-rates',
            //         type: 'get',
            //         async: false,
            //         data: data,
            //         dataType: 'json',
            //         success: function(response) {
            //             calculations = response;
            //             console.log('Full API Response:', response); // Log the entire response
            //             if (response.Status === "Failed") {
            //                 swal({
            //                     title: response.Status,
            //                     text: response.Remark,
            //                     icon: "warning",
            //                     button: "Okay",
            //                 });
            //                 return false;
            //             } else {
            //                 let html = "";
            //                 $.each(response, function(index, provider) {
            //                     console.log('Provider:', provider); // Log each provider object
            //                     let providerDisplayName =
            //                         provider.ServiceProviderName +
            //                         " (" +
            //                         provider.ServiceClass +
            //                         ")";

            //                     html +=
            //                         '<div class="form-check d-flex align-items-center">';
            //                     html +=
            //                         '<input class="form-check-input" type="radio" name="spchangePreferredProviderCode" value="' +
            //                         provider.ServiceProviderCode +
            //                         "\" data-details='" +
            //                         JSON.stringify(provider) +
            //                         "' data-serviceclass=\"" +
            //                         provider.ServiceClass +
            //                         '" data-serviceproviderid="' +
            //                         provider.ServiceProviderID +
            //                         '">';

            //                     html +=
            //                         '<label class="form-check-label font-weight-500">' +
            //                         providerDisplayName +
            //                         "</label>";
            //                     html +=
            //                         '<div class="ml-auto">' +
            //                         provider.ChargCurr +
            //                         " " +
            //                         formatCurrency(provider.TotalPayable) +
            //                         // Apply currency formatting
            //                         "</div>";
            //                     html += "</div>";
            //                 });
            //                 $("#service-providers-rates").html(html);

            //             }

            //         },
            //         error: function(error) {
            //             console.log(error);
            //         }
            //     });
            //     stop();

            //     return status;
            // }


            function calculate(param = null) {
                let status = true;
                const packageTypeMap = {
                    'ExpSaverL': 'Express Envelope',
                    'ExpSaverD': 'Document',
                    'ExpSaver': 'My Packaging',
                    'ExpSavero': 'My Packaging'
                };
                data.PackageType = packageTypeMap[data.ServiceClass] || 'My Packaging';
                console.log('Request Data:', JSON.stringify(data));
                $.ajax({
                    url: '/get-fitexpress-rates',
                    type: 'get',
                    async: true,
                    data: data,
                    dataType: 'json',
                    beforeSend: function() {
                        console.log('beforeSend: Showing loader');
                        start();
                    },
                    success: function(response) {
                        console.log('Full API Response:', JSON.stringify(response));
                        calculations = response;
                        if (response.Status === "Failed") {
                            Swal.fire({
                                title: response.Status,
                                text: response.Remark,
                                icon: "warning",
                                button: "Okay",
                            });
                            return false;
                        } else {
                            let html = "";
                            $.each(response, function(index, provider) {
                                console.log('Provider:', provider);
                                let providerDisplayName = provider.ServiceClass ?
                                    provider.ServiceProviderName + " (" + provider
                                    .ServiceClass + ")" :
                                    provider.ServiceProviderName;
                                html += '<div class="form-check d-flex align-items-center">';
                                html +=
                                    '<input class="form-check-input" type="radio" name="spchangePreferredProviderCode" value="' +
                                    provider.ServiceProviderCode + '" data-details=\'' + JSON
                                    .stringify(provider) +
                                    '\' data-serviceclass="' + (provider.ServiceClass || '') +
                                    '" data-serviceproviderid="' + provider.ServiceProviderID +
                                    '">';
                                html += '<label class="form-check-label font-weight-500">' +
                                    providerDisplayName + "</label>";
                                html += '<div class="ml-auto">' + provider.ChargCurr + " " +
                                    formatCurrency(provider.TotalPayable) + "</div>";
                                html += "</div>";
                            });
                            $("#service-providers-rates").html(html);
                        }
                    },
                    complete: function() {
                        console.log('complete: Hiding loader');
                        stop();
                    },
                    error: function(error) {
                        console.error('API Error:', error);
                        stop();
                    }
                });
                return status;
            }

            function formatCurrency(total) {
                if (total < 0) {
                    total = Math.abs(total);
                }
                return parseFloat(total, 10).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, "$1,")
                    .toString();
            }
        });
    </script>
@endsection
