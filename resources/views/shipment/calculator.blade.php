@extends('layouts.app')

@section('title', 'Calculator')

@section('content')
    <div class="pricing card-deck flex-column mb-3">
        <div class="card card-pricing popular shadow px-3 mb-4">
            <span class="h6 w-60 mx-auto px-4 py-1 rounded-bottom bg-primary text-white shadow-sm">Calculate Shipment Charges</span>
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
                                        <select class="form-control form-control-sm p-1" name="shipFromCountryCode" id="shipFromCountryCode">
                                            <option value="" selected disabled>Select From Country</option>
                                            @forelse ($countries as $country)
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
                                        <select name="shipFromProvinceState" id="shipFromProvinceState" class="form-control form-control-sm shipFromProvinceStateLocal" required>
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
                                <div class="col-md-6 col-sm-6">
                                    <div class="" id="shipToCountryCodeDiv">
                                        <label for="shipToCountryCode">Ship To Country</label>
                                        <select class="form-control form-control-sm p-1" name="shipToCountryCode" id="shipToCountryCode">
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
                                        <select name="shipToProvinceState" id="shipToProvinceState" class="form-control form-control-sm shipToProvinceState" required>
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
                                    <input type="text" name="cityZipCode" id="cityZipCode" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-sm-6">
                                    <label class="documentType">Document Type</label>
                                    <select class="custom-select @error('documentType') is-invalid @enderror" name="documentType" id="documentType">
                                        <option value="ExpSaverL" @if (old('documentType') == 'ExpSaverL') selected @endif>Letter</option>
                                        <option value="ExpSaverD" @if (old('documentType') == 'ExpSaverD') selected @endif>Document</option>
                                        <option value="ExpSaver" @if (old('documentType') == 'ExpSaver') selected @endif>Non - Document</option>
                                        <option value="ExpSavero" @if (old('documentType') == 'ExpSavero') selected @endif>Local</option>
                                    </select>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="">
                                        <label for="paymentTerms">Payment Terms</label>
                                        <select class="custom-select @error('paymentTerms') is-invalid @enderror" name="paymentTerms" id="paymentTerms">
                                            <option value="P/P">Freight Prepaid</option>
                                        </select>
                                        <input type="hidden" name="paymentTermsName" id="paymentTermsName">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-sm-6">
                                    <label for="packageType">Package Type</label>
                                    <select class="custom-select form-control-sm @error('packageType') is-invalid @enderror" name="packageType" id="packageType">
                                        <option value="02" @if (old('packageType') == '02') selected @endif>My Packaging</option>
                                        <option value="01" @if (old('packageType') == '01') selected @endif>Express Envelope</option>
                                    </select>
                                    <input type="hidden" name="packageTypeName" id="packageTypeName">
                                    <span id="msg_package_type" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-6 col-sm-6 text-center">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="package_weight">Package Weight</label>
                                            <input type="text" name="package_weight" class="form-control form-control-sm" id="package_weight" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="packageQuantity">Add Package(s)</label>
                                            <button type="button" class="btn btn-outline-info btn-sm" id="addPackageBtn" data-toggle="modal" data-target="#addPackageModal">
                                                <i class="fa fa-plus"></i> Add/edit
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row"></div>
                            <div class="row">
                                <div class="col-md-6 col-sm-12">
                                    <div class="row">
                                        <div class="col-md-6 col-sm-6">
                                            <label for="">Declared Value</label>
                                            <input type="text" name="declaredValueForCarriage" class="form-control form-control-sm @error('declaredValueForCarriage') is-invalid @enderror number_input num_input"
                                                value="{{ old('declaredValueForCarriage', 0) }}" id="declaredValueForCarriage">
                                            <span id="msg_declared_value_for_carriage" class="text-danger text-sm"></span>
                                        </div>
                                        <div class="col-md-6 col-sm-6">
                                            <div class="text-center">
                                                <label>Insurance Required</label>
                                                <input type="checkbox" name="insuranceCheckBox" id="insuranceCheckBox" class="checkbox style-2">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <div class="row">
                                        <div class="col-md-6 col-sm-6">
                                            <label for="volumetricWeight">Volumetric Weight</label>
                                            <input type="text" readonly="readonly" name="volumetricWeight" id="volumetricWeight" value="{{ old('volumetricWeight') }}"
                                                class="form-control form-control-sm @error('volumetricWeight') is-invalid @enderror text-right">
                                        </div>
                                        <div class="col-md-6 col-sm-6">
                                            <label for="chargeableWeight">Chargeable Weight</label>
                                            <input type="text" readonly="readonly" name="chargeableWeight" id="chargeableWeight" value="0.5"
                                                class="form-control form-control-sm num_input @error('chargeableWeight') is-invalid @enderror">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row justify-content-center">
                                <div class="col col-lg-6 col-md-6 text-center">
                                    <button class="btn btn-primary btn-block btn-md mb-3 mt-2" id="submit" type="submit"><span class="h4">Calculate</span></button>
                                </div>
                            </div>
                        </form>

                        <div class="modal fade modal-md" data-backdrop="static" data-keyboard="false" id="addPackageModal" tabindex="-1" role="dialog" aria-labelledby="addPackageModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="addPackageModalLabel">Package(s) Details</h5>
                                        <a href="#" class="h5" style="text-decoration: none" id="newPackage"><i class="fa fa-plus"></i> New</a>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">×</span>
                                        </button>
                                    </div>
                                    <form class="packages" name="packages" id="packages">
                                        <div class="modal-body m-0 p-2">
                                            <div class="packageDetails" id="packageDetails">
                                                <div class="row">
                                                    <div class="col-md-12 col-12" id="defaultRow">
                                                        <div class="row">
                                                            <div class="col-md-3 col-3">
                                                                <label for="">Length</label>
                                                                <input type="text" name="package_length[]" class="form-control form-control-sm number_input">
                                                            </div>
                                                            <div class="col-md-3 col-3">
                                                                <label for="">Width</label>
                                                                <input type="text" name="package_width[]" class="form-control form-control-sm number_input">
                                                            </div>
                                                            <div class="col-md-3 col-3">
                                                                <label for="">Height</label>
                                                                <input type="text" name="package_height[]" class="form-control form-control-sm number_input">
                                                            </div>
                                                            <div class="col-md-3 col-3">
                                                                <label for="">Weight</label>
                                                                <input type="text" name="package_weight[]" class="form-control form-control-sm number_input">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="clonedPackageDetails"></div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary float-right" data-dismiss="modal">Close</button>
                                            <button type="submit" id="packageSubmitBtn" class="btn btn-success float-right">Add Package(s)</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-sm-12 col-lg-6 col-md-6">
                        <div class="pricing card-deck flex-column mb-3">
                            <div class="card card-pricing px-3 mb-4">
                                <span class="h6 w-60 mx-auto px-4 py-1 rounded-bottom bg-primary text-white shadow-sm">Rates In KES</span>
                                <div class="card-body pt-0">
                                    <input type="hidden" name="shippersAccountNumber" id="shippersAccountNumber" value="{{ Auth::user()->userProfile->ClientCode }}">
                                    <div id='service-providers-rates'>
                                        <!-- Service Providers Content -->
                                    </div>
                                    <div class="card shadow-lg p-2">
                                        <p class="font-weight-bold">Share Quote: <span class="fa fa-envelope" style="font-size:24px; color: blue;" data-toggle="tooltip" title="Email" id="shareQuote"></span></p>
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
@endsection

@section('styles')
    <style>
        .num_input {
            text-align: right;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/smartwizard@5/dist/css/smart_wizard_all.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" />
@endsection

@section('scripts')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/smartwizard@5/dist/js/jquery.smartWizard.min.js"></script>
    <script src="{{ asset('js/shipment/jquery.number.min.js') }}"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(function() {
            /* Logging Helper Function */
            function logError(message, error = null) {
                console.error(`[Calculator Error] ${message}`, error ? error : '');
                return {
                    message: message,
                    error: error ? error.message || error : null,
                    timestamp: new Date().toISOString()
                };
            }

            /* Toast for User-Friendly Errors */
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });

            /* Variable Declaration */
            let packages = [];
            let data = {
                'ClientCode': $('#shippersAccountNumber').val(),
                'OriginCountry': '',
                'DestCountryCode': '',
                'ServiceClass': 'ExpSaver',
                'ServiceType': $('#serviceType').val(),
                'WeightinKG': parseFloat($('#chargeableWeight').val()) || 0.5,
                'DeclaredValue': $('#declaredValueForCarriage').val() || 0,
                'DeclaredValueCurr': 'USD',
                'ChargeType': 'Revenue',
                'FreightType': 'Prepaid',
                'InsuranceRequired': $('#insuranceCheckBox').is(':checked'),
                'ZipCode': $('#cityZipCode').val() || '',
                'Criteria': $('#shipToCountryCode option:selected').attr('surcharge_criteria') || '',
                'PackageType': $("#packageType option:selected").text() || 'My Packaging'
            };
            let calculations = {};

            /* Input Restriction for Numbers */
            let regExp = new RegExp('[a-zA-Z]');
            let inputVal = '';
            $('.number_input').on('keydown keyup', function(e) {
                let value = $(this).val();
                if (regExp.test(value)) {
                    $(this).val(inputVal);
                    logError('Alphabetic input detected in numeric field', { field: this.id, value });
                    Toast.fire({
                        icon: 'warning',
                        title: 'Only numbers are allowed in this field.'
                    });
                } else {
                    inputVal = value;
                }
            });

            /* Event Handlers */
            $('#shipToCountryCode').on('change', function() {
                data.DestCountryCode = $(this).val();
                data.Criteria = $(this).find('option:selected').attr('surcharge_criteria') || '';
                console.log('Updated DestCountryCode:', data.DestCountryCode);
            });

            $('#cityZipCode').on('change', function() {
                data.ZipCode = $(this).val();
                console.log('Updated ZipCode:', data.ZipCode);
            });

            $('#declaredValueForCarriage').on('change keyup', function() {
                let value = parseFloat($(this).val()) || 0;
                if (value < 0) {
                    $(this).val(0);
                    logError('Negative declared value entered', { field: 'declaredValueForCarriage', value });
                    Toast.fire({
                        icon: 'warning',
                        title: 'Declared value cannot be negative.'
                    });
                }
                data.DeclaredValue = value;
                console.log('Updated DeclaredValue:', data.DeclaredValue);
            });

            $('#shipFromCountryCode').on('change', function() {
                data.OriginCountry = $(this).val();
                console.log('Updated OriginCountry:', data.OriginCountry);
            });

            $('#shipFromProvinceState').on('change', function() {
                data.OriginCountry = $(this).val();
                console.log('Updated OriginCountry (Province):', data.OriginCountry);
            });

            $('#shipToProvinceState').on('change', function() {
                data.DestCountryCode = $(this).val();
                console.log('Updated DestCountryCode (Province):', data.DestCountryCode);
            });

            $('#insuranceCheckBox').on('change', function() {
                data.InsuranceRequired = $(this).is(':checked');
                console.log('Updated InsuranceRequired:', data.InsuranceRequired);
            });

            $('#documentType').on('change', function() {
                data.ServiceClass = $(this).val();
                console.log('Updated ServiceClass:', data.ServiceClass);
            });

            $('#serviceType').on('change', function() {
                $('input, select').removeClass('is-invalid');
                data.ServiceType = $(this).val();
                data.DestCountryCode = '';
                data.OriginCountry = '';
                console.log('ServiceType changed:', data.ServiceType);

                if (data.ServiceType === 'Local') {
                    $('#shipToProvinceStateDiv').show(100).removeClass('d-none');
                    $('#shipFromProvinceStateDiv').removeClass('d-none');
                    $('#shipToCountryCodeDiv').addClass('d-none');
                    $('#shipFromCountryCodeDiv').addClass('d-none');
                    $('#documentType').val('ExpSavero');
                    data.DeclaredValueCurr = 'KES';
                    data.ServiceClass = 'ExpSavero';
                    console.log('Switched to Local: Updated DeclaredValueCurr to KES, ServiceClass to ExpSavero');
                } else {
                    $('#shipToProvinceStateDiv').addClass('d-none');
                    $('#shipFromProvinceStateDiv').addClass('d-none');
                    $('#shipToCountryCodeDiv').removeClass('d-none');
                    $('#shipFromCountryCodeDiv').removeClass('d-none');
                    data.DeclaredValueCurr = 'USD';
                    console.log('Switched to Export: Updated DeclaredValueCurr to USD');
                }
            });

            /* Package Modal Handling */
            let total_inputs = 1;
            $('#newPackage').on('click', function() {
                total_inputs++;
                $('#defaultRow').removeClass("col-md-12 col-12").addClass("col-md-10 col-10");
                let new_pkg_id = 'packageDetails_' + total_inputs;
                $('#clonedPackageDetails').append(`
                    <div class="row pt-1" id="${new_pkg_id}">
                        <div class="col-md-10 col-10">
                            <div class="row">
                                <div class="col-md-3 col-3">
                                    <input type="text" name="package_length[]" class="form-control form-control-sm number_input">
                                </div>
                                <div class="col-md-3 col-3">
                                    <input type="text" name="package_width[]" class="form-control form-control-sm number_input">
                                </div>
                                <div class="col-md-3 col-3">
                                    <input type="text" name="package_height[]" class="form-control form-control-sm number_input">
                                </div>
                                <div class="col-md-3 col-3">
                                    <input type="text" name="package_weight[]" class="form-control form-control-sm number_input">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-2 text-left">
                            <a href="#" class="text-danger" id="trashInputs" del_code="${new_pkg_id}"><i class="fa fa-trash"></i></a>
                        </div>
                    </div>`);
                console.log('Added new package row:', new_pkg_id);
            });

            $(document).on("click", '#trashInputs', function() {
                let del_code = $(this).attr('del_code');
                $('#' + del_code).remove();
                console.log('Removed package row:', del_code);
                total_inputs--;
                if (total_inputs === 1) {
                    $('#defaultRow').removeClass("col-md-10 col-10").addClass("col-md-12 col-12");
                }
            });

            /* Package Form Submission */
            $('form[name="packages"]').on('submit', function(e) {
                e.preventDefault();
                let form_data = $(this).serializeArray();
                let package_height = $("input[name='package_height[]']").map(function() { return $(this).val(); }).get();
                let package_length = $("input[name='package_length[]']").map(function() { return $(this).val(); }).get();
                let package_width = $("input[name='package_width[]']").map(function() { return $(this).val(); }).get();
                let package_weight = $("input[name='package_weight[]']").map(function() { return $(this).val(); }).get();

                // Validate package inputs
                let valid = true;
                package_height.forEach((val, idx) => {
                    let l = parseFloat(package_length[idx]) || 0;
                    let w = parseFloat(package_width[idx]) || 0;
                    let h = parseFloat(val) || 0;
                    let wt = parseFloat(package_weight[idx]) || 0;
                    if (l <= 0 || w <= 0 || h <= 0 || wt <= 0) {
                        valid = false;
                        logError('Invalid package input', { index: idx, length: l, width: w, height: h, weight: wt });
                        Toast.fire({
                            icon: 'warning',
                            title: 'Package dimensions and weight must be positive numbers.'
                        });
                    }
                });

                if (!valid) return;

                let me_weight = 0;
                package_weight.forEach(function(num) {
                    me_weight += parseFloat(num) || 0;
                });

                let vol_weight = 0;
                let vol = package_height.map(function(h, index) {
                    let curMult = (parseFloat(h) || 0) * (parseFloat(package_length[index]) || 0) * (parseFloat(package_width[index]) || 0);
                    return parseFloat(curMult).toFixed(2);
                });
                vol.forEach(function(num) {
                    vol_weight += parseFloat(num) || 0;
                });

                data.WeightinKG = (me_weight > (vol_weight / 5000)) ? me_weight : (vol_weight / 5000);
                $('#package_weight').val(me_weight.toFixed(2));
                $('#chargeableWeight').val(parseFloat(data.WeightinKG).toFixed(2));
                $('#volumetricWeight').val(parseFloat(vol_weight / 5000).toFixed(2));
                console.log('Package calculations:', {
                    total_weight: me_weight.toFixed(2),
                    volumetric_weight: (vol_weight / 5000).toFixed(2),
                    chargeable_weight: data.WeightinKG.toFixed(2)
                });
                $('#addPackageModal').modal('hide');
            });

            /* Calculate Button */
            $('#submit').on('click', function(e) {
                e.preventDefault();
                let val = validation();
                if (val) {
                    start();
                    setTimeout(() => {
                        calculate();
                    }, 1000);
                } else {
                    logError('Form validation failed', data);
                    Toast.fire({
                        icon: 'warning',
                        title: 'Please correct the form errors before calculating.'
                    });
                }
            });

            /* Share Quote */
            $('#shareQuote').on('click', function() {
                data.orgCountry = $('#shipFromCountryCode option:selected').text().trim();
                data.dstCountry = $('#shipToCountryCode option:selected').text().trim();
                data.totCharge = $('.totalAmntroundTblDisp').text();

                if (!data.totCharge || !data.orgCountry || !data.dstCountry) {
                    logError('Share quote attempted without valid data', { totCharge: data.totCharge, orgCountry: data.orgCountry, dstCountry: data.dstCountry });
                    Toast.fire({
                        icon: 'warning',
                        title: 'Click Calculate before sending the quote.'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Customer Email Address',
                    input: 'email',
                    inputPlaceholder: 'Enter Customer email address',
                    showCancelButton: true,
                    cancelButtonColor: '#d33',
                    allowOutsideClick: false,
                    cancelButtonText: '<i class="fa fa-close"></i> Cancel !',
                    confirmButtonText: '<i class="fa fa-paper-plane"></i> Send Quote!',
                    confirmButtonAriaLabel: 'Send Quote!',
                    showLoaderOnConfirm: true,
                    allowOutsideClick: () => !Swal.isLoading(),
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#shareQuote').html('Sending Quote <i class="fa fa-spinner fa-spin"></i>');
                        $.ajax({
                            type: "GET",
                            data: { 'email': result.value, 'data': data },
                            url: 'send-quote',
                            success: function(response) {
                                $('#shareQuote').html('<span class="fa fa-envelope" style="font-size:24px; color: blue;"></span>');
                                if (response.status) {
                                    console.log('Quote sent successfully:', response);
                                    Swal.fire({
                                        title: 'Quote Sent!',
                                        text: 'Quote has been sent to the customer.',
                                        icon: 'success'
                                    });
                                } else {
                                    logError('Failed to send quote', response);
                                    Toast.fire({
                                        icon: 'warning',
                                        title: 'Failed to send quote. Please try again.'
                                    });
                                }
                            },
                            error: function(xhr, status, error) {
                                $('#shareQuote').html('<span class="fa fa-envelope" style="font-size:24px; color: blue;"></span>');
                                logError('AJAX error in send-quote', { status, error, response: xhr.responseText });
                                Toast.fire({
                                    icon: 'error',
                                    title: 'Network error while sending quote. Please try again.'
                                });
                            }
                        });
                    }
                }).catch((err) => {
                    logError('Error in share quote dialog', err);
                    Toast.fire({
                        icon: 'error',
                        title: 'Error opening email dialog.'
                    });
                });
            });

            /* UI Functions */
            function start() {
                $('#submit').attr('disabled', 'true').html('Calculating <i class="fa fa-spinner fa-spin"></i>');
                $('#pricingTable').addClass('d-none');
                $('#tableLoader').removeClass('d-none');
                console.log('Calculation started');
            }

            function stop() {
                $('#submit').removeAttr('disabled').html('<span class="h4">Calculate</span>');
                $('#pricingTable').removeClass('d-none');
                $('#tableLoader').addClass('d-none');
                console.log('Calculation stopped');
            }

            /* Validation */
            function validation() {
                let validation = true;
                let shipFromCountryCode = $('#shipFromCountryCode option:selected');
                let shipToCountryCode = $('#shipToCountryCode option:selected');
                let documentType = $('#documentType');
                let packageTypeVal = $('#packageType option:selected');
                let declaredValueForCarriageVal = $('#declaredValueForCarriage');

                if (!shipFromCountryCode.val()) {
                    validation = false;
                    $('#shipFromCountryCode').addClass('is-invalid');
                    logError('Ship From Country not selected');
                } else {
                    $('#shipFromCountryCode').removeClass('is-invalid');
                }

                if (!data.DestCountryCode) {
                    validation = false;
                    $('#shipToCountryCode').addClass('is-invalid');
                    $('#shipToProvinceState').addClass('is-invalid');
                    logError('Ship To Country/Province not selected');
                    Toast.fire({
                        icon: 'warning',
                        title: 'Please select Ship To Country or Province.'
                    });
                } else {
                    $('#shipToCountryCode').removeClass('is-invalid');
                    $('#shipToProvinceState').removeClass('is-invalid');
                }

                if (data.ServiceClass === 'ExpSaverL' && data.WeightinKG > 0.5) {
                    validation = false;
                    logError('Weight exceeds limit for ExpSaverL', { weight: data.WeightinKG });
                    Toast.fire({
                        icon: 'warning',
                        title: 'Weight should be less than 0.5 KGs for Letter.'
                    });
                }

                if (data.ServiceClass === 'ExpSaverD' && data.WeightinKG > 5) {
                    validation = false;
                    logError('Weight exceeds limit for ExpSaverD', { weight: data.WeightinKG });
                    Toast.fire({
                        icon: 'warning',
                        title: 'Weight should be less than 5 KGs for Document.'
                    });
                }

                if (!documentType.val()) {
                    validation = false;
                    documentType.addClass('is-invalid');
                    logError('Document Type not selected');
                } else {
                    documentType.removeClass('is-invalid');
                }

                if (!packageTypeVal.val()) {
                    validation = false;
                    packageTypeVal.addClass('is-invalid');
                    logError('Package Type not selected');
                } else {
                    packageTypeVal.removeClass('is-invalid');
                }

                if (parseFloat(declaredValueForCarriageVal.val()) < 0) {
                    validation = false;
                    declaredValueForCarriageVal.addClass('is-invalid');
                    logError('Negative Declared Value', { value: declaredValueForCarriageVal.val() });
                } else {
                    declaredValueForCarriageVal.removeClass('is-invalid');
                }

                return validation;
            }

            /* Calculate Rates */
            function calculate() {
                console.log('Sending rate calculation request:', data);
                $.ajax({
                    url: '/get-fitexpress-rates',
                    type: 'GET',
                    async: false,
                    data: data,
                    dataType: 'json',
                    success: function(response) {
                        calculations = response;
                        console.log('Rate calculation response:', response);

                        if (response.Status === "Failed") {
                            logError('Rate calculation failed', response);
                            Swal.fire({
                                title: response.Status,
                                text: response.Remark || 'Failed to fetch rates.',
                                icon: 'warning',
                                button: 'Okay'
                            });
                            stop();
                            return;
                        }

                        if (!Array.isArray(response)) {
                            logError('Unexpected response format', response);
                            Toast.fire({
                                icon: 'error',
                                title: 'Invalid response from server.'
                            });
                            stop();
                            return;
                        }

                        let html = "";
                        response.forEach(function(provider, index) {
                            if (!provider.ServiceProviderName || !provider.ServiceProviderCode || !provider.TotalPayable) {
                                logError('Invalid provider data', { index, provider });
                                return;
                            }
                            let providerDisplayName = `${provider.ServiceProviderName} (${provider.ServiceClass})`;
                            html += `
                                <div class="form-check d-flex align-items-center">
                                    <input class="form-check-input" type="radio" name="spchangePreferredProviderCode"
                                        value="${provider.ServiceProviderCode}"
                                        data-details='${JSON.stringify(provider)}'
                                        data-serviceclass="${provider.ServiceClass}"
                                        data-serviceproviderid="${provider.ServiceProviderID}">
                                    <label class="form-check-label font-weight-500">${providerDisplayName}</label>
                                    <div class="ml-auto">${provider.ChargCurr} ${formatCurrency(provider.TotalPayable)}</div>
                                </div>`;
                        });

                        if (html === "") {
                            logError('No valid providers in response', response);
                            Toast.fire({
                                icon: 'warning',
                                title: 'No rates available for the given inputs.'
                            });
                        } else {
                            $("#service-providers-rates").html(html);
                        }
                    },
                    error: function(xhr, status, error) {
                        logError('AJAX error in rate calculation', { status, error, response: xhr.responseText });
                        Toast.fire({
                            icon: 'error',
                            title: 'Failed to fetch rates. Please try again.'
                        });
                    },
                    complete: function() {
                        stop();
                    }
                });
            }

            /* Format Currency */
            function formatCurrency(total) {
                if (total < 0) {
                    total = Math.abs(total);
                    logError('Negative total in formatCurrency', { total });
                }
                return parseFloat(total, 10).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, "$1,").toString();
            }
        });
    </script>
@endsection
