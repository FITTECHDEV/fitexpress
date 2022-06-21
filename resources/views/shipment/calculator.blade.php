@extends('layouts.app')

@section('title', 'Calculator')

@section('content')

    <div class="pricing card-deck flex-column  mb-3">
        <div class="card card-pricing popular shadow px-3 mb-4">
            <span class="h6 w-60 mx-auto px-4 py-1 rounded-bottom bg-primary text-white shadow-sm">Calculate Shipment
                Charges</span>
            <div class="card-body pt-0">
                <div class="row">
                    <div class="col col-sm-12 col-lg-6 col-md-6">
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
                                                <option value="{{ $localLocation->Code }}"
                                                    pr_id="{{ $localLocation->Id }}" code="{{ $localLocation->Code }}"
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
                                                <option value="{{ $localLocation->Code }}"
                                                    pr_id="{{ $localLocation->Id }}" code="{{ $localLocation->Code }}"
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
                                        <option value="02" @if (old('packageType') == '02') selected @endif>My Packaging
                                        </option>
                                        <option value="01" @if (old('packageType') == '01') selected @endif>UPS Express
                                            Envelope </option>
                                        {{-- <option value="21" @if (old('packageType') == '21') selected @endif>UPS Express Box --}}
                                        </option>
                                    </select>
                                    <input type="hidden" name="packageTypeName" id="packageTypeName">
                                    <span id="msg_package_type" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-6 col-sm-6 text-center">
                                    <label for="packageQuantity">Add Package(s)</label>
                                    {{-- <input type="number" name="packageQuantity" id="packageQuantity" min="1"
                                        onkeyup="if((this.value < 0) || (this.value == 0)){this.value = ''}"
                                        value="{{ old('packageQuantity', 1) }}"
                                        class="form-control form-control-md text-right number_input">
                                    <span id="msg_package_quantity" class="text-danger text-sm"></span> --}}
                                    {{-- </div>
                                <div class="col-md-3 col-sm-3"> --}}
                                    <label for=""></label><br>
                                    <button type="button" class="btn btn-info btn-sm" id="addPackageBtn" data-toggle="modal"
                                        data-target="#addPackageModal">
                                        <i class="fa fa-plus"></i> Add Pkgs
                                    </button>

                                </div>
                            </div>
                            <div class="row" style="">
                                {{-- package dimension --}}
                                {{-- <div class="col-md-3 col-sm-6 ">
                                    <label for="length">Length</label>
                                    <input type="text"
                                        class="form-control form-control-sm number_input  @error('packageLength') is-invalid @enderror num_input"
                                        name="packageLength" id="packageLength" min="1.00"
                                        value="{{ old('packageLength') }}">
                                    <span id="msg_package_length" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <label for="width">Width</label>
                                    <input type="text"
                                        class="form-control form-control-sm number_input  @error('packageWidth') is-invalid @enderror num_input"
                                        min="1.00" value="{{ old('packageWidth') }}" name="packageWidth" id="packageWidth">
                                    <span id="msg_package_width" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <label for="height">Height</label>
                                    <input type="text"
                                        class="form-control form-control-sm number_input  @error('packageHeight') is-invalid @enderror num_input"
                                        name="packageHeight" id="packageHeight" min="1.00"
                                        value="{{ old('packageHeight') }}">
                                    <span id="msg_package_height" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <label for="packageWeight">Package Weight </label>
                                    <input type="text" min="0.5"
                                        class="form-control form-control-sm  text-right number_input"
                                        value="{{ old('packageWeight', 0.5) }}"
                                        onchange="if((this.value < 0.50)){this.value = '0.50'}" name="packageWeight"
                                        id="packageWeight">
                                    <span id="msg_package_weight" class="text-danger text-sm"></span>
                                </div> --}}
                                <div class="col-md-12">
                                    <table class="table table-bordered table-sm mt-1">
                                        <thead>
                                            <th>Legnth</th>
                                            <th>Width</th>
                                            <th>Height</th>
                                            <th>Weight</th>
                                        </thead>
                                        <tbody id="tb">
                                            <td colspan="4" class="text-center"><a href="#" style="text-decoration: none"
                                                    data-toggle="modal" data-target="#addPackageModal"><i
                                                        class="fa fa-plus"></i> Add Package(s)</a> </td>
                                        </tbody>
                                    </table>
                                </div>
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
                                                    <input type="checkbox" name="insuranceCheckBox" id="insuranceCheckBox"
                                                        class="checkbox style-2 ">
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
                        <div class="modal fade modlal-md" data-backdrop="static" data-keyboard="false" id="addPackageModal"
                            tabindex="-1" role="dialog" aria-labelledby="addPackageModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="addPackageModalLabel">
                                            Package(s) Details
                                        </h5>
                                        <a href="#" class="h5" style="text-decoration: none" id="newPackage"><i
                                                class="fa fa-plus"></i> New</a>
                                        <button type="button" class="close" data-dismiss="modal"
                                            aria-label="Close">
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
                                                                <input type="text" name="package_length"
                                                                    class="form-control form-control-sm">
                                                            </div>
                                                            <div class="col-md-3 col-3">
                                                                <label for="">Width</label>
                                                                <input type="text" name="package_width"
                                                                    class="form-control form-control-sm">
                                                            </div>
                                                            <div class="col-md-3 col-3">
                                                                <label for="">Height</label>
                                                                <input type="text" name="package_height"
                                                                    class="form-control form-control-sm">
                                                            </div>
                                                            <div class="col-md-3 col-3">
                                                                <label for="">Weight</label>
                                                                <input type="text" name="package_weight"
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
                                                class="btn btn-success float-right">Add
                                                Package(s)</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col col-sm-12 col-lg-6 col-md-6">
                        <div class="pricing card-deck flex-column  mb-3">
                            <div class="card card-pricing px-3 mb-4" style="">
                                <span
                                    class="h6 w-60 mx-auto px-4 py-1 rounded-bottom bg-primary text-white shadow-sm">Payment
                                    Summary In KES</span>
                                <div class="card-body pt-0 ">
                                    <input type="hidden" name="shippersAccountNumber" id="shippersAccountNumber"
                                        value="{{ Auth::user()->userProfile->ClientCode }}">
                                    <div id="pricingTable">
                                        <table class="table display table-hover table-sm">
                                            <tr>
                                                <th>ACCOUNT</th>
                                                <td>
                                                    <span
                                                        class="float-right">{{ Auth::user()->userProfile->ClientCode }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>FREIGHT</th>
                                                <td>
                                                    <span class="text-muted float-left bilcurr"></span>
                                                    <span class="float-right freightTblDisp"></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>FSC</th>
                                                <td>
                                                    <span class="text-muted float-left bilcurr"></span>
                                                    <span class="float-right fscTblDisp"></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>SURCHARGE</th>
                                                <td>
                                                    <span class="float-right" id="areaTblSurcharge"></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>INSURANCE</th>
                                                <td>
                                                    <span class="text-muted float-left bilcurr"></span>
                                                    <span class="float-right insuranceVal"></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>SUB TOTAL</th>
                                                <td>
                                                    <span class="text-muted float-left bilcurr"></span>
                                                    <span class="float-right subTotalTblDisp"></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>VAT</th>
                                                <td>
                                                    <span class="text-muted float-left bilcurr"></span>
                                                    <span class="float-right vatTblDisp"></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>TOTAL</th>
                                                <td>
                                                    <span class="font-weight-bold float-left bilcurr"></span>
                                                    <span class="float-right font-weight-bold totalPayableTblDisp"></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>ROUND</th>
                                                <td>
                                                    <span class="float-right font-weight-bold roundTblDisp"></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>TOTAL AMOUNT PAYABLE</th>
                                                <td>
                                                    <span
                                                        class="float-right font-weight-bold totalAmntroundTblDisp"></span>
                                                </td>
                                            </tr>
                                        </table>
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
                /*$('#shipToProvinceStateCode').val()*/
                docType = $('#documentType option:selected').val(),
                chgWeight = $('#chargeableWeight').val(),
                sur = 0,
                surchargeType = '',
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
                    'surchargeCheck': sur,
                    'surchargeType': surchargeType,
                };

            $('#shipToCountryCode').on('change', function() {
                data.DestCountryCode = $('#shipToCountryCode option:selected').val();
                /*get surcharge criteria*/
                let surcharge_criteria = $('#shipToCountryCode option:selected').attr('surcharge_criteria');
                if (surcharge_criteria != 'null') {
                    $('#cityZipCode').attr('placeholder', 'Enter ' + surcharge_criteria);
                    $('#cityZipCodeLabel').text('Enter ShipTo ' + surcharge_criteria);
                    $('#cityZipCode').addClass('is-invalid');
                    $('#cityZipCode').attr('required', true);
                } else {
                    $('#cityZipCode').attr('placeholder', 'Not Requied');
                    $('#cityZipCodeLabel').text('ShipTo Zipcode/City');
                    $('#cityZipCode').removeClass('is-invalid');
                    $('#cityZipCode').attr('required', false);

                }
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
                                                                        <input type="text" name="package_length"
                                                                            class="form-control form-control-sm">
                                                                    </div>
                                                                    <div class="col-md-3 col-3">
                                                                        <input type="text" name="package_width"
                                                                            class="form-control form-control-sm">
                                                                    </div>
                                                                    <div class="col-md-3 col-3">
                                                                        <input type="text" name="package_height"
                                                                            class="form-control form-control-sm">
                                                                    </div>
                                                                    <div class="col-md-3 col-3">
                                                                        <input type="text" name="package_weight"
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
                let obj = JSON.parse(JSON.stringify(form_data));
                /* let parsed_data = JSON.parse(JSON.stringify(data));
                let legnth = data.reduce((accumulator, current) => accumulator + parseFloat(current.legnth), 0);*/
                let me_length = 0,
                    me_width = 0,
                    me_height = 0,
                    me_weight = 0,
                    vol_weigth = 0;
                let l = 0,
                    w = 0,
                    h = 0;

                $.map(obj, function(val, i) {
                    me_length += (val.name == "package_length") ? l = parseFloat(val.value) : 0;
                    me_width += (val.name == "package_width") ? w = parseFloat(val.value) : 0;
                    me_height += (val.name == "package_height") ? h = parseFloat(val.value) : 0;
                    me_weight += (val.name == "package_weight") ? parseFloat(val.value) : 0;
                    vol_weigth += (l * w * h);
                });
                console.log('l ' + me_length, 'w ' + me_width, 'h ' + me_height, 'w ' + me_weight, 'vw ' + (
                    vol_weigth / 5000));
                /* console.log((typeof parseFloat(me_weight).toFixed(4), typeof(vol_weigth)));
                 empty the packages*/
                data.WeightinKG = (me_weight > (vol_weigth / 5000)) ? me_weight : (vol_weigth / 5000);
                /* clean up the table > append new data*/
                $('#tb').empty();

            });

            $('#submit').on('click', function(e) {
                e.preventDefault();


                /*Validate*/
                let val = validation();
                if (val) {
                    start()
                    let resp = surchargeCheck();
                    console.log(resp);

                     setTimeout(() => {
                          calculate(resp);
                      }, 7000);
                    stop();
                }

            });

            function start() {
                /*calculate*/
                $('#submit').attr('disabled', 'true').html('Calculating <i class="fa fa-spinner fa-spin"></i>');
                /*Hide the table*/
                $('#pricingTable').addClass('d-none');
                /*Show loader*/
                $('#tableLoader').removeClass('d-none');
            }

            function stop() {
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

                if (shipToCountryCode.val().length == 0) {
                    validation = false;
                    $('#shipToCountryCode').addClass('is-invalid');
                } else {
                    $('#shipToCountryCode').removeClass('is-invalid');
                }

                /* Document type*/
                if (documentType.val().length == 0) {
                    validation = false;
                    documentType.addClass('is-invalid');
                    /*$('#msg_package_type').text('This Field is Required.');*/
                } else {
                    documentType.removeClass('is-invalid');
                    /*$('#msg_package_type').text('');*/
                }

                /* Payment Terms */
                if (paymentTerms.val().length == 0) {
                    validation = false;
                    paymentTerms.addClass('is-invalid');
                    /*$('#msg_package_type').text('This Field is Required.');*/
                } else {
                    paymentTerms.removeClass('is-invalid');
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

                /*let attr = $('#cityZipCode').attr('required');
                console.log(attr);
                if (typeof attr !== 'undefined' && attr !== false) {
                     alert('hei');
                     validation = false;
                 }*/

                return validation;
            }

            /**/
            function surchargeCheck() {

                surchargeCriteria = $('#shipToCountryCode option:selected').attr('surcharge_criteria');
                console.log('Checking Surcharge ' + surchargeCriteria);
                let respos = '';

                if (surchargeCriteria == null || surchargeCriteria == undefined || surchargeCriteria == 'null') {
                    // $('#areaTblSurcharge').html('Surcharge Is Not Applicable');
                    return [false, 'Not Applicable'];
                } else {

                    let cz = $('#cityZipCode').val();
                    let st = $('#shipToCountryCode option:selected').val();

                    if (cz == null || cz == undefined || cz == '' || !st) {
                        alert('Check Ship To Country or City/Zipcode Entries');
                        respos = [false, 'Invalid Inputs'];
                    } else {
                        let surcharge_data = {
                            "countryCode": st,
                            "zipCode": cz,
                            "criteria": (surchargeCriteria == 'Zipcode') ? 'ZIpCode' : 'City',
                        };

                        // console.log(surcharge_data);
                        $.ajax({
                            url: '/surcharge/check',
                            type: 'get',
                            dataType: 'json',
                            data: surcharge_data,
                            success: function(response) {
                                console.log('Surcharge resp ', response);
                                respos = [true , response];
                                  if (response.surcharge) {
                                        $('#areaTblSurcharge').html('<span>' + (response.type ?? "") + ' ' +  response.remark + '</span>');
                                        data.surchargeCheck = response.surcharge;
                                        data.surchargeType = response.type;
                                    } else {
                                        $('#areaTblSurcharge').html('<span>' + response.remark + '</span>');
                                        data.surchargeCheck = response.surcharge;
                                        data.surchargeType = response.type;
                                    }  /**/
                                    stop();
                            },
                            error: function(error) {
                                console.log(error);
                            }
                        });

                    }
                }

                return respos;
            }

            /*Process contract details*/
            function calculate(param = null) {
                let status = true;
                console.log('sending', data);
                console.log('param', param);

                $.ajax({
                    url: '/get-ups-contracts',
                    type: 'get',
                    async: false,
                    data: data,
                    dataType: 'json',
                    success: function(response) {
                        stop();
                        console.log(response)
                        /*Hide the loader*/
                        $('#pricingTable').show();
                        /*show the table
                        $('#loader').remove();*/
                        if (response.Status === 'Failed') {
                            status = false;
                            swal({
                                title: response.Status,
                                text: response.Remark,
                                icon: "warning",
                                button: "Okay",
                                dangerMode: true,
                            });
                        } else {

                            $('#paymentZone').val(response.Zone);
                            $('.paymentZoneVal').text(response.Zone);
                            $('#zoneTblDisp').text(response.Zone);

                            $('#freight').val(response.Freight);
                            $('.freightTblDisp').text(formatCurrency(response.Freight));

                            $('#fsc').val(response.FSC);
                            $('.fscTblDisp').text(formatCurrency(response.FSC));


                            let inc = $('#insuranceCheckBox').is(':checked') ? true : false;

                            if (inc) {
                                $('#insuranceDisp').val(response.INS);
                                $('#insurance').val(response.INS);
                                $('.insuranceVal').text(formatCurrency(response.INS));
                            } else {
                                $('#insuranceDisp').val(0.00);
                                $('#insurance').val(0.00);
                                $('.insuranceVal').text(formatCurrency(0.00));
                            }

                            $('#vat').val(response.VAT);
                            $('.vatTblDisp').text(formatCurrency(response.VAT));

                            let sub_total = parseFloat(response.Freight) + parseFloat(
                                    response.FSC) + parseFloat(response.INS) ?? 0.0;

                            $('#subTotal').val(sub_total);
                            $('.subTotalTblDisp').text(formatCurrency(sub_total));

                            let total_payable = parseFloat(response.VAT) + sub_total;
                            $('#totalPayable').val(total_payable);
                            $('.totalPayableTblDisp').text(formatCurrency(total_payable));

                            /** round */
                            let int_part = Math.trunc(total_payable); /** int part */
                            let round = 1 - Number((total_payable - int_part).toFixed(
                                2)); /**to add*/

                            /** Total amount payable */
                            $('#roundAmnt').val(round);
                            $('.roundTblDisp').text(formatCurrency(round));
                            let totalVal = total_payable;
                            if (round < 1) {
                                totalVal = Number(totalVal + round).toFixed(2);
                            }
                            $('#totalAmnt').val(totalVal);
                            $('#totalPayable').val(totalVal);

                            $('.totalAmntroundTblDisp').text(formatCurrency(totalVal));

                            $('#paymentTermsDisp').val($('#paymentTerms option:selected')
                                .text());
                            $('#accountNo').val($('#shippersAccountNumber').val());
                            $('#accountNoDisp').text($('#shippersAccountNumber').val());
                            $('#countryOfDestination').val($('#shipToCountryOrTerritory')
                                .val());

                            $('#shipmentType').val($('#documentType option:selected')
                                .text());
                            $('#shipmentTblDisp').text($('#documentType option:selected')
                                .text());

                        }

                    },
                    error: function(error) {
                        console.log(error);
                    }
                });

                return status;
            }

            /*Calculate Volumetric Weight
            let pkg_weight = 0;
            let pkg_qty = 0;
            let uomWeight = $('#uomWeight option:selected').val();
            $('#uomWeight').on('change', function() {
                uomWeight = $(this).val();
            });*/

            /*
            function volumetricWeight(l, w, h) {
                pkg_weight = $('#packageWeight').val();
                pkg_qty = $('#packageQuantity').val();

                let vw = ((l * w * h) / 5000) * pkg_qty;

                let chargeable_weight = '';

                if (pkg_weight > vw) {
                    chargeable_weight = pkg_weight;
                } else {
                    chargeable_weight = vw;
                }

                $('#chargeableWeight').val(parseFloat(chargeable_weight).toFixed(2));
                data.WeightinKG = parseFloat(chargeable_weight).toFixed(2);
                $('#volumetricWeight').val(formatCurrency(vw));
                return true;
            }*/

            /*$('#chgWeightDisp').val($('#chargeableWeight').val());*/

            /*Get UOM
            let uom = $('#uomDimension option:selected').val();
            $('#uomDimension').on('change', function() {
                upm = $(this).val();
            });*/

            /*Get length
            let length = $('#packageLength').val();
            $('#packageLength').on('change', function() {
                length = $(this).val();
                volumetricWeight(height, width, length);
            });*/

            /*Get width
            let width = $('#packageWidth').val();
            $('#packageWidth').on('change', function() {
                width = $(this).val();
                volumetricWeight(height, width, length);
            });*/

            /*Get height
            let height = $('#packageHeight').val();
            $('#packageHeight').on('change', function() {
                height = $(this).val();
                volumetricWeight(height, width, length);
            });*/

            /*recalculate on package weight change
            $('#packageWeight').on('change', function() {
                pkg_weight = $(this).val();
                volumetricWeight(height, width, length);
            });*/

            /*Recalculate for package quatity
            $('#packageQuantity').on('change', function() {
                volumetricWeight(height, width, length);
            });*/
            /*Format Currency*/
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
