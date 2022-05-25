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
                            <div class="col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label for="shipFromCountryCode">Ship From Country</label>
                                    <br>
                                    <select class="custom-select" name="shipFromCountryCode" id="shipFromCountryCode">
                                        <option value="" selected disabled></option>
                                        @forelse ($countries as $country)
                                       {{-- <!-- $country->CountCode -->--}}
                                        <option value="{{$country->CountCode}}"
                                            @if(old('shipFromCountryCode',$country->CountCode) == 'KE') selected
                                            @endif>{{$country->CountryName}}</option>
                                        @empty
                                        <option value="" disabled>No Country Data</option>
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label for="shipToCountryCode">Ship To Country</label>
                                    <br>
                                    <select class="custom-select" name="shipToCountryCode" id="shipToCountryCode">
                                        <option value="" selected disabled></option>
                                        @forelse ($countries as $country)
                                        <option value="{{$country->CountCode}}" @if(old('shipToCountryCode')==$country->
                                            CountCode) selected @endif>{{$country->CountryName}}</option>
                                        @empty
                                        <option value="" disabled>No Country Data</option>
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-sm-6">
                                <label class="documentType">Document Type</label>
                                <select class="custom-select @error('documentType') is-invalid @enderror"
                                    name="documentType" id="documentType">
                                    <option value="ExpSaverL" @if(old("documentType")=="ExpSaverL" ) selected @endif>
                                        Letter</option>
                                    <option value="ExpSaverD" @if(old("documentType")=="ExpSaverD" ) selected @endif>
                                        Document</option>
                                    <option value="ExpSaver" @if(old("documentType")=="ExpSaver" ) selected @endif>
                                        Non - Document</option>
                                    <option value="ExpSaverLC" @if(old("documentType")=="ExpSaverLC" ) selected @endif>
                                        Local</option>
                                </select>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="form-group ">
                                    <label for="paymentTerms">Payment Terms</label>
                                    <select
                                        class="custom-select @error('paymentTerms') is-invalid @enderror"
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
                                <select class="custom-select form-control-sm @error('packageType') is-invalid @enderror"
                                    name="packageType" id="packageType">
                                    <option value="02" @if(old('packageType')=="02" ) selected @endif>My Packaging
                                    </option>
                                    <option value="01" @if(old('packageType')=="01" ) selected @endif>UPS Express Envelope </option>
                                    {{-- <option value="21" @if(old('packageType')=="21" ) selected @endif>UPS Express Box --}}
                                    </option>
                                </select>
                                <input type="hidden" name="packageTypeName" id="packageTypeName">
                                <span id="msg_package_type" class="text-danger text-sm"></span>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <label for="packageQuantity">Identical Packages</label>
                                    {{-- <span class="float-right btn btn-success btn-sm" data-toggle="tool-tip" title="Add Package" id="addPackage">
                                        <i class="fa fa-plus"></i>
                                    </span> --}}
                                <input type="number" name="packageQuantity" id="packageQuantity" min="1"
                                    onkeyup="if((this.value < 0) || (this.value == 0)){this.value = ''}"
                                    value="{{ old('packageQuantity', 1) }}"
                                    class="form-control form-control-md text-right number_input">
                                <span id="msg_package_quantity" class="text-danger text-sm"></span>
                            </div>
                        </div>
                        <div class="row" style="">
                            {{-- package dimension --}}
                            <div class="col-md-3 col-sm-6 ">
                                <label for="length">Length</label>
                                <input type="text"
                                    class="form-control form-control-sm number_input  @error('packageLength') is-invalid @enderror num_input"
                                    name="packageLength" id="packageLength" min="1.00" value="{{old('packageLength')}}">
                                <span id="msg_package_length" class="text-danger text-sm"></span>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label for="width">Width</label>
                                <input type="text"
                                    class="form-control form-control-sm number_input  @error('packageWidth') is-invalid @enderror num_input"
                                    min="1.00" value="{{old('packageWidth')}}" name="packageWidth" id="packageWidth">
                                <span id="msg_package_width" class="text-danger text-sm"></span>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label for="height">Height</label>
                                <input type="text"
                                    class="form-control form-control-sm number_input  @error('packageHeight') is-invalid @enderror num_input"
                                    name="packageHeight" id="packageHeight" min="1.00" value="{{old('packageHeight')}}">
                                <span id="msg_package_height" class="text-danger text-sm"></span>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label for="packageWeight">Package Weight </label>
                                        <input type="text" min="0.5" class="form-control form-control-sm  text-right number_input"
                                            value="{{ old('packageWeight', 0.50) }}"
                                            onchange="if((this.value < 0.50)){this.value = '0.50'}" name="packageWeight"
                                            id="packageWeight">
                                        <span id="msg_package_weight" class="text-danger text-sm"></span>
                                {{-- <label for="height">UOM <i class="icofont-info-circle" data-toggle="tooltip"
                                        title="Length Unit Of Measure"></i></label>
                                <select name="uomDimension" id="uomDimension"
                                    class="form-control form-control-sm @error('uomDimension') is-invalid @enderror">
                                    <option value="CM" selected>CM</option>
                                    <option value="M" disabled>M</option>
                                </select>
                                <span id="msg_package_height" class="text-danger text-sm"></span> --}}
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-sm-12">
                                <div class="row">
                                    <div class="col-md-6 col-sm-6">
                                        <label for="">Declared Value </label>
                                        <input type="text" name="declaredValueForCarriage"
                                            class="form-control form-control-sm @error('declaredValueForCarriage')  is-invalid @enderror number_input num_input"
                                            value="{{ old('declaredValueForCarriage', 0) }}" id="declaredValueForCarriage">
                                        <span id="msg_declared_value_for_carriage" class="text-danger text-sm"></span>
                                    </div>
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form-group">
                                            <div class="text-center">
                                                <label>Insurance Required </label>
                                                <input type="checkbox" name="insuranceCheckBox" id="insuranceCheckBox" class="checkbox style-2 ">
                                            </div>
                                        </div>
                                        {{-- <label for="uonWeight">UOM <i class="icofont-info-circle" data-toggle="tooltip"
                                                title="Weight Unit Of Measure"></i></label>
                                        <select name="uomWeight" id="uomWeight" class="form-control form-control-sm">
                                            <option value="KG" selected>KG</option>
                                            <option value="T" disabled>Tonnes</option>
                                        </select> --}}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="row">
                                    {{-- volumetric weight --}}
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form-group">
                                            <label for="volumetricWeight">Volumetric Weight</label>
                                            <input type="text" readonly="readonly" name="volumetricWeight"
                                                id="volumetricWeight" value="{{ old('volumetricWeight') }}"
                                                class="form-control form-control-sm @error('volumetricWeight') is-invalid @enderror text-right">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form-group">
                                            <label for="chargeableWeight">Chargeable Weight</label>
                                            <input type="text" readonly="readonly" name="chargeableWeight"
                                                id="chargeableWeight" value="0.5"
                                                class="form-control form-control-sm num_input @error('chargeableWeight') is-invalid @enderror">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-sm-6">
                                <div class="row">
                                    <div class="col-md-6 col-sm-6">

                                    </div>
                                    <div class="col-md-6 col-sm-6">
                                        {{-- <label for="declaredValueForCarriageCurr">Currency</label>
                                        <select name="declaredValueForCarriageCurr" id="declaredValueForCarriageCurr"
                                            class="form-control form-control-sm ">
                                            <option value="KES" selected="selected">KSH</option>
                                            <option value="USD">USD</option>
                                        </select> --}}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6">

                            </div>
                        </div>
                        <div class="row justify-content-center">
                            <div class="col col-lg-6 col-md-6 text-center ">
                                <button  class="btn btn-primary btn-block btn-md  mb-3 mt-2"
                                  id="submit" type="submit"><span class="h4">Calculate</span> </button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col col-sm-12 col-lg-6 col-md-6">
                    <div class="pricing card-deck flex-column  mb-3">
                        <div class="card card-pricing px-3 mb-4" style="">
                            <span class="h6 w-60 mx-auto px-4 py-1 rounded-bottom bg-primary text-white shadow-sm">Payment Summary In KES</span>
                            <div class="card-body pt-0 ">
                                <input type="hidden" name="shippersAccountNumber" id="shippersAccountNumber" value="{{ Auth::user()->userProfile->ClientCode }}">
                                <div id="pricingTable">
                                    <table class="table display table-hover table-sm" >
                                        <tr>
                                            <th>ACCOUNT</th>
                                            <td>
                                                <span class="float-right">{{ Auth::user()->userProfile->ClientCode }}</span>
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
                                                    <span class="float-right font-weight-bold totalAmntroundTblDisp"></span>
                                                </td>
                                            </tr>
                                    </table>
                                </div>
                                <div id="tableLoader" class="d-none">
                                    <img src="{{asset('images/loader_min.gif')}}" id="loader">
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
        $('.number_input').on('keydown keyup', function (e) {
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
    $(function(){
        let packages = [];
        /*get the packages*/
        /*form submission action*/
        /*Add package click function*/
        $('#addPackage').on('click', function(){
            alert('Am Working on this feature');
        });

        $('#submit').on('click',function(e){
            e.preventDefault();
             /*calculate*/
            $('#submit').attr('disabled', 'true').html('Calculating <i class="fa fa-spinner fa-spin"></i>');
            /*Hide the table*/
            $('#pricingTable').addClass('d-none');
            /*Show loader*/
            $('#tableLoader').removeClass('d-none');
            /*Validate*/
            let val = validation();
            if (val) {
                setTimeout(() => {
                    calculate();
                }, 3000);
            }
            setTimeout(() => {
                $('#submit').removeAttr('disabled').html('<span class="h4">Calculate</span>');
                 /*Show the table*/
                $('#pricingTable').removeClass('d-none');
                /*hide loader*/
                $('#tableLoader').addClass('d-none');
            }, 2000);
        });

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

            /* package quantity */
            if (packageQuantitytVal.val().length == 0) {
                validation = false;
                packageQuantitytVal.addClass('is-invalid');
                /*$('#msg_package_type').text('This Field is Required.');*/
            } else {
                packageQuantitytVal.removeClass('is-invalid');
                /*$('#msg_package_type').text('');*/
            }

            /* package length */
            if (packageLength.val().length <= 0) {
                validation = false;
                packageLength.addClass('is-invalid');
                /*$('#msg_package_type').text('This Field is Required.');*/
            } else {
                packageLength.removeClass('is-invalid');
                /*$('#msg_package_type').text('');*/
            }

            /* package width */
            if (packageWidth.val().length <= 0) {
                validation = false;
                packageWidth.addClass('is-invalid');
                /*$('#msg_package_type').text('This Field is Required.');*/
            } else {
                packageWidth.removeClass('is-invalid');
                /*$('#msg_package_type').text('');*/
            }

            if (packageHeight.val().length <= 0) {
                validation = false;
                packageHeight.addClass('is-invalid');
                /*$('#msg_package_type').text('This Field is Required.');*/
            } else {
                packageHeight.removeClass('is-invalid');
                /*$('#msg_package_type').text('');*/
            }

            /* package weight */
            if (packageWeightVal.val().length == 0) {
                validation = false;
                packageWeightVal.addClass('is-invalid');
                /*$('#msg_package_type').text('This Field is Required.');*/
            } else {
                packageWeightVal.removeClass('is-invalid');
                /*$('#msg_package_type').text('');*/
            }
            return validation;
        }



        /*Process contract details*/
        function calculate() {
            let status = true;
            /* Get Scm rates and charges*/
            let inc = $('#insuranceCheckBox').is(':checked') ? true : false;
            let val = ''; let curr = '';
            if (inc) {
               val = parseFloat($('#declaredValueForCarriage').val());
               curr = $('#declaredValueForCarriageCurr').val();
            }

            /* Get Scm rates and charges*/
            let data = {
                'ClientCode': $('#shippersAccountNumber').val(),
                'OriginCountry': $('#shipFromCountryCode').val(),
                'DestCountryCode': $('#shipToCountryCode').val(),
                'ServiceClass': $('#documentType').val(),
                'ServiceType': 'Export',
                'WeightinKG': parseFloat($('#chargeableWeight').val()),

                'DeclaredValue': val,
                'DeclaredValueCurr': 'USD',

                'ChargeType': 'Revenue',
                'FreightType': 'Prepaid',

                'InsuranceRequired' :  inc,
            };

            console.log(data)

                $.ajax({
                    url: '/get-ups-contracts',
                    type: 'get',
                    async: false,
                    data: data,
                    dataType: 'json',
                    success: function (response) {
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


                            let inc = $('#insuranceCheckBox').is(':checked') ? true : false ;

                            if (inc){
                                $('#insuranceDisp').val(response.INS);
                                $('#insurance').val(response.INS);
                                $('.insuranceVal').text(formatCurrency(response.INS));
                            }else {
                                $('#insuranceDisp').val(0.00);
                                $('#insurance').val(0.00);
                                $('.insuranceVal').text(formatCurrency(0.00));
                            }

                            $('#vat').val(response.VAT);
                            $('.vatTblDisp').text(formatCurrency(response.VAT));

                            let sub_total = parseFloat(response.Freight) + parseFloat(response.FSC) + parseFloat(response.INS) ?? 0.0;
                            /* + parseFloat($('#insuranceDisp').val());*/

                            $('#subTotal').val(sub_total);
                            $('.subTotalTblDisp').text(formatCurrency(sub_total));
                            console.log(sub_total)

                            let total_payable = parseFloat(response.VAT) + sub_total;
                            $('#totalPayable').val(total_payable);
                            $('.totalPayableTblDisp').text(formatCurrency(total_payable));
                            console.log(total_payable)

                            /** round */
                            let int_part = Math.trunc(total_payable); /** int part */
                            let round = 1 - Number((total_payable-int_part).toFixed(2)); /**to add*/

                            /** Total amount payable */
                            $('#roundAmnt').val(round);
                            $('.roundTblDisp').text(formatCurrency(round));
                            let totalVal = total_payable;
                            if (round < 1) {
                                totalVal = Number(totalVal+round).toFixed(2);
                            }
                            $('#totalAmnt').val(totalVal);
                            $('#totalPayable').val(totalVal);

                            $('.totalAmntroundTblDisp').text(formatCurrency(totalVal));

                            $('#paymentTermsDisp').val($('#paymentTerms option:selected').text());
                            $('#accountNo').val($('#shippersAccountNumber').val());
                            $('#accountNoDisp').text($('#shippersAccountNumber').val());
                            $('#countryOfDestination').val($('#shipToCountryOrTerritory').val());

                            $('#shipmentType').val($('#documentType option:selected').text());
                            $('#shipmentTblDisp').text($('#documentType option:selected').text());

                        }

                    }
                });

            return status;
        }

        /*Calculate Volumetric Weight*/
        let pkg_weight = 0;
        let pkg_qty = 0;
        let uomWeight = $('#uomWeight option:selected').val();
        $('#uomWeight').on('change', function(){
            uomWeight = $(this).val();
        });

        function volumetricWeight(l, w, h) {
            /*chargeale weight */
            pkg_weight = $('#packageWeight').val();
            pkg_qty = $('#packageQuantity').val();

            let vw = ((l * w * h) / 5000) * pkg_qty;

            let chargeable_weight = '';

            if (pkg_weight > vw) {
                chargeable_weight = pkg_weight;
            } else {
                chargeable_weight = vw;
            }

            $('#chargeableWeight').val(chargeable_weight);
            $('#chgWeightDisp').val(chargeable_weight);
            $('#chgWeightTblDisp').text(chargeable_weight+' '+uomWeight);
            $('#volumetricWeight').val( formatCurrency(vw));
            return true;
        }

        $('#chgWeightDisp').val($('#chargeableWeight').val());

        /*Get UOM */
        let uom = $('#uomDimension option:selected').val();
        $('#uomDimension').on('change', function () {
            upm = $(this).val();
        });

        /*Get length*/
        let length = $('#packageLength').val();
        $('#packageLength').on('change', function () {
            length = $(this).val();
            volumetricWeight(height, width, length);
        });

        /*Get width*/
        let width = $('#packageWidth').val();
        $('#packageWidth').on('change', function () {
            width = $(this).val();
            volumetricWeight(height, width, length);
        });

        /*Get height*/
        let height = $('#packageHeight').val();
        $('#packageHeight').on('change', function () {
            height = $(this).val();
            volumetricWeight(height, width, length);
        });

        /*recalculate on package weight change*/
        $('#packageWeight').on('change', function () {
            pkg_weight = $(this).val();
            volumetricWeight(height, width, length);
        });

        /*Recalculate for package quatity*/
        $('#packageQuantity').on('change', function () {
            volumetricWeight(height, width, length);
        });
        /*Format Currency*/
        function formatCurrency(total) {
            if(total < 0) {
                total = Math.abs(total);
            }
            return  parseFloat(total, 10).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, "$1,").toString();
        }
    });
</script>
@endsection
