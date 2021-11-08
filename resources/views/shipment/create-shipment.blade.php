@extends('layouts.app')

@section('styles')
    <link href="{{ asset('css/smart_wizard.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/smart_wizard_theme_arrows.min.css') }}" rel="stylesheet">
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

        #form-errors {
            border-color: red color: orange,
        }

    </style>

@endsection

@section('content')
    <div class="row">
        <div class="col-md-12 text-center">
            <span id="form-errors"></span>
        </div>
    </div>

    <div class="row mb-1">
        <div class="col">
            <span class="text-center">All Fields with <span style="color: red">*</span> Are Required</span>
            <button class="btn btn-danger btn-sm float-right" id="reset-btn" type="button">Reset Shipment</button>
            {{-- <button class="btn btn-info btn-sm float-right mr-1" id="reset-btn" type="button">Save Shipment</button> --}}
        </div>
    </div>
    <form id="shipment">
        <div id="smartwizard">
            <ul>
                <li><a href="#step-1" id="#step_1_res">Step 1<br /><small>Ship From</small></a></li>
                <li><a href="#step-2" id="#step-2">Step 2<br /><small>Ship To</small></a></li>
                <li><a href="#step-3" id="#step-3">Step 3<br /><small>Package Information</small></a></li>
                {{-- <li><a href="#step-4">Step 4<br /><small>Terms And Conditions</small></a></li> --}}
            </ul>
            <div class=" justify-content-center">
                <div id="step-1">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shippersAccountNumber">Shiper's UPS Account No.</label>
                                <input type="text"
                                    class="form-control form-control-sm @error('shippersAccountNumber') is-invalid @enderror"
                                    name="shippersAccountNumber" id="shippersAccountNumber" aria-label="Ship From Name"
                                    @if (Session::get('user_profile')->Role == 'AccountCustomer')
                                value="{{ Session::get('user_profile')->UPSAccount }}"
                                readonly="readonly"
                                @endif
                                placeholder="Shiper's UPS Account No.">
                                @error('shippersAccountNumber')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                <span id="msg_shiper_account_number" class="text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shippersVATNo">Shipper's V.A.T. No.</label>
                                <input type="text" class="form-control form-control-sm number_input" name="shippersVATNo"
                                    id="shippersVATNo" aria-label="Ship From Phone Number" placeholder="Shipper's VAT No">
                                <span id="msg_shippers_vat_no" class="text-danger"></span>
                                @error('shippersVATNo')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipFromName">Full Name or Company Name<span style="color: red">*</span></label>
                                <input type="text" value="{{ old('shipFromName') }}"
                                    class="form-control form-control-sm @error('shipFromName') is-invalid @enderror"
                                    name="shipFromName" id="shipFromName" aria-label="Ship From Name"
                                    placeholder="Full name or Company name" autofocus>
                                @error('shipFromName')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                <span id="msg_ship_from_name" class="text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipFromAttentionName">Attention Name</label>
                                <input type="text"
                                    class="form-control form-control-sm @error('shipFromAttentionName') is-invalid @enderror"
                                    name="shipFromAttentionName" id="shipFromAttentionName"
                                    aria-label="Ship From Attention Name" placeholder="Ship From Attention Name">
                                @error('shipFromAttentionName')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipFromPhoneNumber">Phone Number <span style="color: red">*</span></label>
                                <input type="text"
                                    class="form-control form-control-sm number_input @error('shipFromPhoneNumber') is-invalid @enderror"
                                    name="shipFromPhoneNumber" id="shipFromPhoneNumber" aria-label="Ship From Phone Number"
                                    placeholder="Ship From Phone Number">
                                <span id="msg_ship_from_phone" class="text-danger"></span>
                                @error('shipFromPhoneNumber')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipFromPostalCode">Postal Code <span style="color: red">*</span></label>
                                <input type="text"
                                    class="form-control form-control @error('shipFromPostalCode') is-invalid @enderror"
                                    name="shipFromPostalCode" id="shipFromPostalCode" aria-label="Ship From Postal Code"
                                    placeholder="Ship From Postal Code">
                                <span id="msg_ship_from_postal_code" class="text-danger"></span>
                                @error('shipFromPostalCode')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipFromCountryOrTerritory">Country or Territory<span
                                        style="color: red">*</span></label>
                                <select
                                    class="form-control form-control-sm @error('shipFromCountryOrTerritory') is-invalid @enderror"
                                    name="shipFromCountryOrTerritory" id="shipFromCountryOrTerritory"
                                    aria-label="Ship From Country or Territory">
                                    <option value="" selected disabled>Select Country or Territory</option>
                                    @forelse ($countries as $country)
                                        <option value="{{ json_encode([$country->CountryID, $country->CountryCode,$country->CountryName])}}">{{$country->CountryName}}</option>
                                    @empty
                                        <option value="" disabled>No Country Data</option>
                                    @endforelse
                                </select>
                                <span id="msg_ship_from_country_territory" class="text-danger"></span>
                                @error('shipFromCountryOrTerritory')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipFromCity">City <span style="color: red">*</span></label>
                                <input type="text"
                                    class="form-control form-control @error('shipFromCity') is-invalid @enderror"
                                    name="shipFromCity" id="shipFromCity" aria-label="Ship From City"
                                    placeholder="Ship From City">
                                <span id="msg_ship_from_city" class="text-danger"></span>
                                @error('shipFromCity')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipFromAddressLineOne">Address Line 1<span style="color: red">*</span></label>
                                <textarea
                                    class="form-control form-control-sm @error('shipFromAddressLineOne') is-invalid @enderror"
                                    name="shipFromAddressLineOne" id="shipFromAddressLineOne"
                                    aria-label="Ship From Address Line 1"
                                    placeholder="The Ship from street address including name and number"></textarea>
                                <span id="msg_ship_from_address_line_one" class="text-danger"></span>
                                @error('shipFromAddressLineOne')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipFromAddressLineTwo">Address Line 2</label>
                                <textarea
                                    class="form-control form-control-sm @error('shipFromAddressLineTwo') is-invalid @enderror"
                                    name="shipFromAddressLineTwo" id="shipFromAddressLineTwo"
                                    aria-label="Ship From Address Line"
                                    placeholder="Alternative Ship from street address including name and number "></textarea>
                                <span id="msg_ship_from_address_line_two" class="text-danger"></span>
                                @error('shipFromAddressLineTwo')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row pb-1">
                        <div class="col-md-12">
                            <label for="shipFromEmail">Ship From Email</label>
                            <input type="email"
                                class="form-control form-control-sm @error('shipFromEmail') is-invalid @enderror"
                                name="shipFromEmail" id="shipFromEmail" placeholder="Ship From Email">
                            <span id="msg_ship_from_email" class="text-danger"></span>
                            @error('shipFromEmail')
                                <span class="invalid-feedback">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div id="step-2">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="receiversAccountNumber">Receivers's UPS Account No.</label>
                                <input type="text" value="{{ old('receiversAccountNumber') }}"
                                    class="form-control form-control-sm @error('receiversAccountNumber') is-invalid @enderror"
                                    name="receiversAccountNumber" id="receiversAccountNumber" aria-label="Ship From Name"
                                    placeholder="Full name or Company name" autofocus>
                                @error('receiversAccountNumber')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                <span id="msg_receivers_account_number" class="text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="receiversVATNo">Receiver's V.A.T. No.</label>
                                <input type="text" class="form-control form-control-sm number_input" name="receiversVATNo"
                                    id="receiversVATNo" aria-label="Ship From Phone Number" placeholder="Receiver's VAT No">
                                <span id="msg_receivers_vat_no" class="text-danger"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipToName">Full Name or Company Name<span style="color: red">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="shipToName" id="shipToName"
                                    aria-label="Ship To Name" placeholder="Full name or Company name" autofocus>
                                <span id="msg_ship_to_name" class="text-danger"></span>
                                @error('shipToName')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipToAttentionName">Attention Name</label>
                                <input type="text" class="form-control form-control-sm" name="shipToAttentionName"
                                    id="shipToAttentionName" aria-label="Ship To Attention Name"
                                    placeholder="Ship To Attention Name">
                                <span id="msg_ship_to_attention_name" class="text-danger"></span>
                                @error('shipToAttentionName')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 " id="shipToCountryOrTerritoryCol">
                            <div class="form-group">
                                <label for="shipToCountryOrTerritory">Country or Territory<span
                                        style="color: red">*</span></label>
                                <select class="form-control form-control-sm" name="shipToCountryOrTerritory"
                                    id="shipToCountryOrTerritory" aria-label="Ship From Country or Territory">
                                    <option value="" selected disabled>Select Country or Territory</option>
                                    @forelse ($countries as $country)
                                        <option value="{{ json_encode([$country->CountryID, $country->CountryCode,$country->CountryName])}}">{{$country->CountryName}}</option>
                                    @empty
                                        <option value="" disabled>No Country Data</option>
                                    @endforelse
                                </select>
                                <span id="msg_ship_to_country_territory" class="text-danger"></span>
                                @error('shipToCountryOrTerritory')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6" id="shipToCityCol">
                            <div class="form-group">
                                <label for="shipToCity">City <span style="color: red">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="shipToCity" id="shipToCity"
                                    aria-label="Ship To City" placeholder="Ship To City">
                                <span id="msg_ship_to_city" class="text-danger"></span>
                                @error('shipToCity')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6 d-none" id="shipToProvinceCol">
                            <div class="form-group">
                                <label for="shipToProvince">Province <span style="color: red">*</span></label>
                                <select class="form-control form-control-sm" name="shipToProvince" id="shipToProvince"
                                    aria-label="Ship To City">
                                    <option value="" disabled selected>Select Province</option>
                                </select>
                                <span id="msg_ship_to_province" class="text-danger"></span>
                                @error('shipToProvince')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6 d-none" id="shipToStateCol">
                            <div class="form-group">
                                <label for="shipToState">State <span style="color: red">*</span></label>
                                <select class="form-control form-control-sm" name="shipToState" id="shipToState"
                                    aria-label="Ship To State">
                                    <option value="" disabled selected>Select State</option>
                                </select>
                                <span id="msg_ship_to_state" class="text-danger"></span>
                                @error('shipToState')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipToPhoneNumber">Phone Number <span style="color: red">*</span></label>
                                <input type="text" class="form-control form-control-sm number_input"
                                    name="shipToPhoneNumber" id="shipToPhoneNumber" aria-label="Ship From Phone Number"
                                    placeholder="Ship To Phone Number">
                                <span id="msg_ship_to_phone" class="text-danger"></span>
                                @error('shipToPhoneNumber')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6" id="shipToPostalCodeCol">
                            <div class="form-group">
                                <label for="shipToPostalCode">Postal Code <span style="color: red">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="shipToPostalCode"
                                    id="shipToPostalCode" aria-label="Ship From Postal Code"
                                    placeholder="Ship From Postal Code">
                                <span id="msg_ship_to_postal_code" class="text-danger"></span>
                                @error('shipToPostalCode')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6 d-none" id="shipToZipCodeCol">
                            <div class="form-group">
                                <label for="shipToZipCode">Zip Code <span style="color: red">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="shipToZipCode" id="shipToZipCode"
                                    aria-label="Ship To Zip Code" placeholder="Ship To Zip Code">
                                <span id="msg_ship_to_zip_code" class="text-danger"></span>
                                @error('shipToZipCode')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipToAddressLineOne">Address Line 1<span style="color: red">*</span></label>
                                <textarea class="form-control form-control-sm" name="shipToAddressLineOne"
                                    id="shipToAddressLineOne" aria-label="Ship From Address Line"
                                    placeholder="The Ship To street address including name and number "></textarea>
                                <span id="msg_ship_to_address_line_one" class="text-danger"></span>
                                @error('shipToAddressLineOne')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipToAddressLineTwo">Address Line 2</label>
                                <textarea class="form-control form-control-sm" name="shipToAddressLineTwo"
                                    id="shipToAddressLineTwo" aria-label="Ship From Address Line"
                                    placeholder="Alternative Ship To street address including name and number "></textarea>
                                <span id="msg_ship_to_address_line_two" class="text-danger"></span>
                                @error('shipToAddressLineTwo')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="shipToEmail">Receiver's Email</label>
                                <input type="email" class="form-control form-control-sm" name="shipToEmail"
                                    id="shipToEmail">
                            </div>
                        </div>
                    </div>  
                </div>
                <div id="step-3">
                    <div class="row ">
                        <div class="col-md-3">
                            <label for="packageType">Package Type<span style="color: red">*</span></label>
                            <select
                                class="form-control form-control-sm @error('packageType') is-invalid @enderror"
                                name="packageType" id="packageType" aria-label="Ship From Package Type">
                                <option value="02" selected>My Packaging</option>
                                <option value="01">UPS Express Envelope</option>
                                <option value="21" disabled>UPS Express Box</option>
                            </select>
                            @error('packageType')
                                <span class="invalid-feedback">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label for="packageWeight">Package Weight (kg)<span style="color: red">*</span></label>
                            <input type="text" class="form-control number_input" placeholder="Package Weight"
                                name="packageWeight" id="packageWeight" autofocus>
                            <span id="msg_package_weight" class="text-danger"></span>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="descriptionOfGoods">Description of goods</label>
                                <textarea name="descriptonOfGoods" id="descriptonOfGoods"
                                    class="form-control @error('descriptionOfGoods') is-invalid @enderror"></textarea>
                                @error('descriptionOfGoods')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6" id="package_dimension">
                            <label for="packageDimension">Package Dimention <span style="color: red">*</span></label>
                            <table>
                                <tr>
                                    <td>
                                        <label for="length">Length(cm)</label>
                                        <input type="text" class="form-control number_input" placeholder="Package Length"
                                            name="packageLength" id="packageLength">
                                        <span id="msg_package_length" class="text-danger"></span>
                                    </td>
                                    <td>
                                        <label for="width">Width(cm)</label>
                                        <input type="text" class="form-control number_input" placeholder="Package Widht"
                                            name="packageWidth" id="packageWidth">
                                        <span id="msg_package_width" class="text-danger"></span>
                                    </td>
                                    <td>
                                        <label for="height">Height(cm)</label>
                                        <input type="text" class="form-control number_input" placeholder="Package Height"
                                            name="packageHeight" id="packageHeight">
                                        <span id="msg_package_height" class="text-danger"></span>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group pt-4">
                                <label for="    ">Declared Value For Carriage <span style="color: red">*</span></label>
                                <input type="text" name="declaredValueForCarriage"
                                    class="form-control @error('declaredValueForCarriage')  is-invalid @enderror"
                                    id="declaredValueForCarriage" placeholder="Declared Value for carriage">
                                <span id="msg_declared_value_for_carriage" class="text-danger"></span>
                                @error('declaredValueForCarriage')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="volumetricWeight">Volumetric Weight</label>
                                <input type="text" readonly="readonly" name="volumetricWeight" id="volumetricWeight"
                                    class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="chargeableWeight">Chargeable Weight</label>
                                <input type="text" readonly="readonly" name="chargeableWeight" id="chargeableWeight"
                                    class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="referenceOne">Reference #1</label>
                                <input type="text" name="referenceOne" class="form-control" id="referenceOne"
                                    placeholder="Reference #1">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="referenceTwo">Reference #2</label>
                                <input type="text" name="referenceTwo" class="form-control" id="referenceTwo"
                                    placeholder="Reference #2">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 p-4">
                            <div class="form-check">
                                <label class="form-check-label text-center">
                                    <input class="checkbox" type="checkbox" class="form-control "
                                        name="termsAndConditions" id="termsAndConditions">
                                    The shipper aggrees to the UPS terms and Conditions sert out on the reverse of the
                                    shipper's
                                    Copy of the Waybill.
                                    Unless a greater value for carriage is declared on the waybill, the limit of liability
                                    specified under the Warsaw, lMontreal of CMR Conventions(if applicable) or
                                    set out in clause 9 of the Terms and Condition will apply. The time limit for making any
                                    claim are set out in clause 12.
                                    The shipper authorises UPS to act as forwarding agent fro the export control and customs
                                    purposes.
                                </label>
                            </div>
                            <span id="msg_package_of_same_size_and_weight" class="text-danger"></span>
                        </div>
                    </div>
                    <div class="row justify-content-center p-2" id="create_shipment">
                        <div class="col-md-4 text-center">
                            <button type="button" class="btn btn-info btn-inline shadow" id="create_shipment_btn"><i
                                    class="icon-plus"></i>
                                Create
                                Shipment</button>
                        </div>
                    </div>
                </div>
                {{-- <div id="step-4">
                    <div class="row">
                        <div class="col-md-12 p-4">
                            <div class="form-check">
                                <label class="form-check-label text-center">
                                    <input class="checkbox" type="checkbox" class="form-control "
                                        name="termsAndConditions" id="termsAndConditions">
                                    The shipper aggrees to the UPS terms and Conditions sert out on the reverse of the
                                    shipper's
                                    Copy of the Waybill.
                                    Unless a greater value for carriage is declared on the waybill, the limit of liability
                                    specified under the Warsaw, lMontreal of CMR Conventions(if applicable) or
                                    set out in clause 9 of the Terms and Condition will apply. The time limit for making any
                                    claim are set out in clause 12.
                                    The shipper authorises UPS to act as forwarding agent fro the export control and customs
                                    purposes.
                                </label>
                            </div>
                            <span id="msg_package_of_same_size_and_weight" class="text-danger"></span>
                        </div>
                    </div>
                    <div class="row justify-content-center m-2 p-2" id="create_shipment">
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-info btn-inline shadow"><i class="icon-plus"></i>
                                Create
                                Shipment</button>
                        </div>
                    </div>
                </div> --}}
            </div>

        </div>
    </form>
@endsection

@section('scripts')
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
    <script>
        $(document).ready(function() {

            $('#shipToCountryOrTerritory').on('change', function(e){
                e.preventDefault();
                var data = jQuery.parseJSON( $(this).val());
                switch (data[1]) {
                    /* show province postalcode city */
                    case 'CA':
                    /*reduce country and city inputs*/
                    $('#shipToCountryOrTerritoryCol, #shipToCityCol').removeClass('col-md-6').addClass('col-md-3');
                    /*display province*/
                    $('#shipToProvinceCol').removeClass('d-none');
                    $('#shipToStateCol').addClass('d-none');

                    /*fetch Add provinces*//*attach provinces to the select*/
                    $.ajax({
                            url: '{{ route("getProvinceState")}}',
                            type: 'POST',
                            data: {
                                'CountryID' : data[0],
                                '_token' : '{{ csrf_token() }}'
                            },
                            success: function(response) {
                             var export_data = [];
                                  /**/ var province_option ='';
                                $.each(response, function(k , v) {
                                    export_data.push([v.StateID, v.StateCode, v.StateName]);
                                    province_option += '<option value='+export_data+'>'+v.StateName+'</option>';
                                });
                              /*   console.log(export_data); */
                                $('#shipToProvince').append(province_option);
                            },
                            error: function (xmlHttpRequest, textStatus, errorThrown) {
                                /* console.log(errorThrown);*/
                            }
                        });
                        break;
                    case 'US':
                    $('#shipToCountryOrTerritoryCol, #shipToCityCol').removeClass('col-md-6').addClass('col-md-3');
                    $('#shipToProvinceCol').addClass('d-none');
                    /* remove postal code add zipcode */
                    $('#shipToPostalCodeCol').addClass('d-none');
                    $('#shipToZipCodeCol').removeClass('d-none');
                    $('#shipToStateCol').removeClass('d-none');
                        /*fetch Add states*//*attach provinces to the select*/
                        $.ajax({
                            url: '{{ route("getProvinceState")}}',
                            type: 'POST',
                            data: {
                                'CountryID' : data[0],
                                '_token' : '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                var export_data = [];
                                  /**/ var province_option ='';
                                $.each(response, function(k , v) {
                                    export_data.push([v.StateID, v.StateCode, v.StateName]);
                                    province_option += '<option value='+export_data+'>'+v.StateName+'</option>';
                                });
                                $('#shipToState').append(province_option);
                            },
                            error: function (xmlHttpRequest, textStatus, errorThrown) {
                                /* console.log(errorThrown);*/
                            }
                        });


                        break;
                    default:
                    $('#shipToCountryOrTerritoryCol, #shipToCityCol').removeClass('col-md-3').addClass('col-md-6');
                    $('#shipToProvinceCol').addClass('d-none');
                    $('#shipToStateCol').addClass('d-none');
                    $('#shipToZipCodeCol').addClass('d-none');
                    $('#shipToPostalCodeCol').removeClass('d-none');
                        break;
                }
            });



            var typingTimer; /*timer identifier*/
            var doneTypingInterval = 3000; /*time in ms, 5 second for example*/
            var $input = $('#shippersAccountNumber');

            $input.on('keyup', function() {
                clearTimeout(typingTimer);
                if ($(this).val() != '') {
                    typingTimer = setTimeout(() => {
                        doneTyping($(this).val());
                    }, doneTypingInterval);
                }

            });

            $input.on('keydown', function() {
                clearTimeout(typingTimer);
            });

            function doneTyping(value) {
                console.log(value);
                $.ajax({
                    type: 'get',
                    url: '{{ route('getShipper') }}',
                    data: {
                        'search': value
                    },
                    success: function(data) {
                        if (data[0].Status === 'Failed') {
                            /* $("#msg_shiper_account_number").html(data[0].Status);*/
                            $("#msg_shiper_account_number").html('Account Not Found');
                            console.log(data[0]);
                        } else if (data[0].Status === 'Success') {
                            /*$("#msg_shiper_account_number").removeClass('text-danger').addClass('text-success').html(data[0].Status);*/
                            $("#msg_shiper_account_number").removeClass('text-danger').addClass(
                                'text-success').html('OK !');
                            console.log(data[0]);
                            /* populate the values to the inputs */
                            $('#shipFromName').val(data[0].PartyName);
                            $('#shipFromAddressLineOne')[0].value=data[0].AddressLine1;
                            $('#shipFromAddressLineTwo').val(data[0].AddressLine2);
                            $('#shipFromPhoneNumber')[0].value=data[0].PhoneNumber;
                            $('#shipFromCity').val(data[0].City);


                            if (data[0].Email != null) {
                                $('#shipFromEmail').val(data[0].Email);
                            }
                            $('#shipFromCountryOrTerritory').val(data[0].CountryCode);
                            $('#shipFromPostalCode').val(data[0].Pin);
                            $('#shipFromAttentionName').val(data[0].FirstName);
                            /**shippersVATNo

                             */
                        }
                    },
                    error: function(error) {
                        console.log('error');
                    }
                });
            }

            $('#create_shipment').hide();
            $('#termsAndConditions').change(function() {
                if ($(this).is(":checked")) {

                    $('#create_shipment').show(1000);
                } else {
                    $('#create_shipment').hide(500);
                }
            });
            /* hide l w h for letters
            // $('#packageType').on('change', function() {
            //     var package_type = $(this).val();
            //     if (package_type == 01) {
            //         $('#no_of_identical_packages').hide(2000);
            //         $('#package_of_same_size_and_weight').hide(2000);
            //         $('#package_dimension').hide(2000);
            //     } else {
            //         $('#no_of_identical_packages').show(1000);
            //         $('#package_of_same_size_and_weight').show(2000);
            //         $('#package_dimension').show(1000);
            //     }
            // });*/

            /* FETCHING DATA FROM JSON FILE*/
            $.getJSON("../files/country.json", function(data) {
                var code = '';
                /* ITERATING THROUGH OBJECTS*/
                $.each(data, function(key, value) {
                    code += '<option value=' + value.code + '>';
                    code += value.name + '(';
                    code += value.code + ')</option>';
                });
               /* $('#shipFromCountryOrTerritory').append(code);
                $('#shipToCountryOrTerritory').append(code);*/
            });
        });
    </script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/jquery.smartWizard.min.js">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/js-cookie@3.0.1/dist/js.cookie.min.js"></script>
    <script>
        $(document).ready(function() {

            $('#form-errors').hide();
            /* Submit the form*/
            $("#create_shipment_btn").on('click', function(e) {
                var form_data = $('form').serializeArray();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: '{{ route('shipment.store') }}',
                    type: 'POST',
                    dataType: 'json',
                    data: form_data,
                    success: function(response) {
                        if (response.success) {
                            $('#form-errors').hide();
                            $('#reset-btn').click();
                            swal("Success!", JSON.parse(JSON.stringify(response.success)), "success");
                            /* $('#smartwizard').smartWizard("reset");*/

                        } else {
                            /*$('.loader').hide();*/
                            $('#smartwizard').smartWizard("reset");
                            swal("Something went wrong!", JSON.parse(JSON.stringify(response
                                .error)), "error");
                            console.log("response " + JSON.parse(JSON.stringify(response)));
                        }
                    },
                    /* beforeSend: function() {
                         $('.loader').show();
                     },
                     complete: function() {
                         $('.loader').hide();
                     },*/
                    error: function(response) {
                        console.log(response);
                        $('.loader').hide();

                        $('#smartwizard').smartWizard("reset");

                        if (response.responseJSON.message) {
                            $('#form-errors').show();
                            swal("Check the data again!", response.responseJSON.message,
                                "error");
                            $('#form-errors').html("<span class='alert alert-danger'>" +
                                response.responseJSON.message + "</span>");
                        }
                        if (response.responseJSON.errors.shipToZipCode) {
                            $("#msg_ship_to_zip_code").html(response.responseJSON
                                .errors
                                .shipToZipCode);
                        } else {
                            $("#msg_ship_to_zip_code").html("");
                        }
                        if (response.responseJSON.errors.shipToState) {
                            $("#msg_ship_to_state").html(response.responseJSON
                                .errors
                                .shipToState);
                        } else {
                            $("#msg_ship_to_state").html("");
                        }
                        if (response.responseJSON.errors.shipToProvince) {
                            $("#msg_ship_to_province").html(response.responseJSON
                                .errors
                                .shipToProvince);
                        } else {
                            $("#msg_ship_to_province").html("");
                        }
                        if (response.responseJSON.errors.declaredValueForCarriage) {
                            $("#msg_declared_value_for_carriage").html(response.responseJSON
                                .errors
                                .declaredValueForCarriage);
                        } else {
                            $("#msg_declared_value_for_carriage").html("");
                        }
                        if(response.responseJSON.errors.shipToAttentionName) {
                            $("#msg_ship_to_attention_name").html(response.responseJSON
                                .errors.shipToAttentionName);
                        } else {
                            $("#msg_ship_to_attention_name").html("");
                        }
                        if (response.responseJSON.errors.receiversVATNo) {
                            $("#msg_receivers_vat_no").html(response.responseJSON.errors
                                .receiversVATNo);
                        } else {
                            $("#msg_receivers_vat_no").html("");
                        }
                        if (response.responseJSON.errors.shippersVATNo) {
                            $("#msg_shippers_vat_no").html(response.responseJSON.errors
                                .shippersVATNo);
                        } else {
                            $("#msg_shippers_vat_no").html("");
                        }
                        if (response.responseJSON.errors.shipFromEmail) {
                            $("#msg_ship_from_email").html(response.responseJSON.errors
                                .shipFromEmail);
                        } else {
                            $("#msg_ship_from_email").html("");
                        }
                        if (response.responseJSON.errors.packageWeight) {
                            $("#msg_package_weight").html(response.responseJSON.errors
                                .packageWeight);
                        } else {
                            $("#msg_package_weight").html("");
                        }
                        if (response.responseJSON.errors.shipperAccountNumber) {
                            $("#msg_shiper_account_number").html(response.responseJSON.errors
                                .shipperAccountNumber);
                        } else {
                            $("#msg_shiper_account_number").html("");
                        }
                        if (response.responseJSON.errors.receiversAccountNumber) {
                            $("#msg_receivers_account_number").html(response.responseJSON.errors
                                .receiversAccountNumber);
                        } else {
                            $("#msg_receivers_account_number").html("");
                        }
                        if (response.responseJSON.errors.shipToPostalCode) {
                            $("#msg_ship_to_postal_code").html(response.responseJSON.errors
                                .shipToPostalCode);
                        } else {
                            $("#msg_ship_to_postal_code").html("");
                        }
                        if (response.responseJSON.errors.shipFromPostalCode) {
                            $("#msg_ship_from_postal_code").html(response.responseJSON.errors
                                .shipFromPostalCode);
                        } else {
                            $("#msg_ship_from_postal_code").html("");
                        }
                        if (response.responseJSON.errors.packageLength) {
                            $("#msg_package_length").html(response.responseJSON.errors
                                .packageLength);
                        } else {
                            $("#msg_package_length").html("");
                        }
                        if (response.responseJSON.errors.packageWidth) {
                            $("#msg_package_width").html(response.responseJSON.errors
                                .packageWidth);
                        } else {
                            $("#msg_package_width").html("");
                        }
                        if (response.responseJSON.errors.packageHeight) {
                            $("#msg_package_height").html(response.responseJSON.errors
                                .packageHeight);
                        } else {
                            $("#msg_package_height").html();
                        }
                        if (response.responseJSON.errors.shipFromName) {
                            $("#msg_ship_from_name").html(response.responseJSON.errors
                                .shipFromName);
                        } else {
                            $("#msg_ship_from_name").html("");
                        }
                        if (response.responseJSON.errors.shipFromCountryOrTerritory) {
                            $("#msg_ship_from_country_territory").html(response.responseJSON
                                .errors.shipFromCountryOrTerritory);
                        } else {
                            $("#msg_ship_from_country_territory").html();
                        }
                        if (response.responseJSON.errors.shipFromPhoneNumber) {
                            $("#msg_ship_from_phone").html(response.responseJSON.errors
                                .shipFromPhoneNumber);
                        } else {
                            $("#msg_ship_from_phone").html("");
                        }
                        if (response.responseJSON.errors.shipFromAddressLineOne) {
                            $("#msg_ship_from_address_line_one").html(response.responseJSON
                                .errors
                                .shipFromAddressLineOne);
                        } else {
                            $("#msg_ship_from_address_line_one").html("");
                        }
                        if (response.responseJSON.errors.shipFromAddressLineTwo) {
                            $("#msg_ship_from_address_line_two").html(response.responseJSON
                                .errors
                                .shipFromAddressLineTwo);
                        } else {
                            $("#msg_ship_from_address_line_two").html("");
                        }
                        if (response.responseJSON.errors.shipFromCity) {
                            $("#msg_ship_from_city").html(response.responseJSON.errors
                                .shipFromCity);
                        } else {
                            $("#msg_ship_from_city").html("");
                        }
                        if (response.responseJSON.errors.shipToName) {
                            $("#msg_ship_to_name").html(response.responseJSON.errors
                                .shipToName);
                        } else {
                            $("#msg_ship_to_name").html("");
                        }
                        /* if (response.responseJSON.errors.serviceLevel) {
                        /*     $("#msg_service_level").html(response.responseJSON.errors.serviceLevel);
                        /* } else {
                        /*     $("#msg_service_level").html("");
                        /* }*/
                        if (response.responseJSON.errors.shipToCountryOrTerritory) {
                            $("#msg_ship_to_country_territory").html(response.responseJSON
                                .errors.shipToCountryOrTerritory);
                        } else {
                            $("#msg_ship_to_country_territory").html("");
                        }
                        if (response.responseJSON.errors.shipToPhoneNumber) {
                            $("#msg_ship_to_phone").html(response.responseJSON.errors
                                .shipToPhoneNumber);
                        } else {
                            $("#msg_ship_to_phone").html("");
                        }
                        if (response.responseJSON.errors.shipToAddressLineOne) {
                            $("#msg_ship_to_address_line_one").html(response.responseJSON.errors
                                .shipToAddressLineOne);
                        } else {
                            $("#msg_ship_to_address_line_one").html("");
                        }
                        if (response.responseJSON.errors.shipToAddressLineTwo) {
                            $("#msg_ship_to_address_line_two").html(response.responseJSON.errors
                                .shipToAddressLineTwo);
                        } else {
                            $("#msg_ship_to_address_line_two").html("");
                        }
                        if (response.responseJSON.errors.shipToCity) {
                            $("#msg_ship_to_city").html(response.responseJSON.errors
                            .shipToCity);
                        } else {
                            $("#msg_ship_to_city").html();
                        }
                    }
                });
            });

            $('#smartwizard').smartWizard({
                selected: 0,
                /* Initial selected step, 0 = first step*/
                theme: 'arrows',
                /* theme for the wizard, related css need to include for other than default theme*/
                justified: true,
                /* Nav menu justification. true/false*/
                darkMode: false,
                /* Enable/disable Dark Mode if the theme supports. true/false*/
                autoAdjustHeight: true,
                /* Automatically adjust content height*/
                cycleSteps: false,
                /* Allows to cycle the navigation of steps*/
                backButtonSupport: true,
                /* Enable the back button support*/
                enableURLhash: true,
                /* Enable selection of the step based on url hash*/
                transition: {
                    animation: 'slide-vertical',
                    /* Effect on navigation, none/fade/slide-horizontal/slide-vertical/slide-swing*/
                    speed: '400',
                    /* Transion animation speed*/
                    easing: '' /* Transition animation easing. Not supported without a jQuery easing plugin*/
                },
                toolbarSettings: {
                    toolbarPosition: 'bottom',
                    /* none, top, bottom, both*/
                    toolbarButtonPosition: 'center',
                    /* left, right, center*/
                    showNextButton: true,
                    /* show/hide a Next button*/
                    showPreviousButton: true,
                    /* show/hide a Previous button*/
                    toolbarExtraButtons: [
                        /* btnFinish*/
                    ] /* Extra buttons to show on toolbar, array of jQuery input/buttons elements*/
                },
                anchorSettings: {
                    anchorClickable: true,
                    /* Enable/Disable anchor navigation*/
                    enableAllAnchors: false,
                    /* Activates all anchors clickable all times*/
                    markDoneStep: true,
                    /* Add done state on navigation*/
                    markAllPreviousStepsAsDone: true,
                    /* When a step selected by url hash, all previous steps are marked done*/
                    removeDoneStepOnNavigateBack: false,
                    /* While navigate back done step after active step will be cleared*/
                    enableAnchorOnDoneStep: true /* Enable/Disable the done steps navigation*/
                },
                keyboardSettings: {
                    keyNavigation: false,
                    /* Enable/Disable keyboard navigation(left and right keys are used if enabled)*/
                    keyLeft: [37],
                    /* Left key code*/
                    keyRight: [39] /* Right key code*/
                },
                lang: {
                    /* Language variables for button*/
                    next: 'Next',
                    previous: 'Previous'
                },
                disabledSteps: [],
                /* Array Steps disabled*/
                errorSteps: [],
                /* Highlight step with errors*/
                hiddenSteps: [],
                /* Hidden steps*/
                goToStep: function(stepNum) {
                    this._showStep(stepNum);
                }
            });

            $('.submit').hide();

            /* Regular Expression to Check for Alphabets.*/
            var regExp = new RegExp('[a-zA-Z]'),
                inputVal = '';

            $('.number_input').on('keydown keyup', function(e) {

                var value = $(this).val();

                /* Do not allow alphabets to be entered.*/
                if (regExp.test(value)) {
                    $(this).val(inputVal);
                } else {
                    inputVal = value;
                }

            }); /* End of 'keydown keyup' method.*/

            /* External Button Events*/
            $("#reset-btn").on("click", function() {
                /* var rtn = confirm("Resetting this form will clear all the data. \nAre your sure ??");
                /* if (rtn) {
                /* Reset wizard*/
                $('#smartwizard').smartWizard("reset");
                $('.submit').hide();
                $('#shipment')[0].reset();
                return true;
                /* }
                /* return false;*/
            });

            /* remember the selected value*/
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
