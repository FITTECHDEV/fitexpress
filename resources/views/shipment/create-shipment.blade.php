@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-md-12 text-center">
            <span id="form-errors"></span>
        </div>
    </div>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="row mb-1">
        <div class="col">
            <span class="text-center">All Fields with <span style="color: red">*</span> Are Required</span>
            <button class="btn btn-warning btn-sm float-right" id="reset-btn" type="button">Reset Shipment</button>
            <a href="/shipment" class="btn btn-info btn-sm float-right mr-1">Home</a>

            {{-- <button class="btn btn-info btn-sm float-right mr-1" id="reset-btn" type="button">Save Shipment</button> --}}
        </div>
    </div>
    <form id="shipment" role="form" method="POST" action="{{ route('shipment.store') }}" enctype="multipart/form-data">
        @csrf
        <div id="smartwizard">
            <ul class="nav">
                <li class="nav-item">
                    <a href="#step-1" class="nav-link">
                        {{-- <i class="icofont-location-pin icon-md"></i> --}}
                        <img src="/images/icons/aeroplane_takeoff.png" class="img-fluid rounded-circle" width="50"
                            alt="Aeroplane Takeoff">
                        <br /><small>Ship From</small></a>
                </li>
                <li class="nav-item"><a href="#step-2" class="nav-link">
                        <img src="/images/icons/aeroplane_landing.png" class="img-fluid rounded-circle" width="50"
                            alt="Aeroplane Takeoff">
                        {{-- <i class="icofont-location-arrow icon-md"></i> --}}
                        <br /><small>Ship To</small></a></li>
                <li class="nav-item"><a href="#step-3" class="nav-link">
                        <img src="/images/icons/product_icon.png" class="img-fluid rounded-circle" width="50"
                            alt="Aeroplane Takeoff">
                        {{-- <i class="icofont-pmyackage icon-md"></i> --}}
                        <br /><small>Package Information</small></a></li>
                <li class="nav-item"><a href="#step-4" class="nav-link">
                        <img src="/images/icons/payment.png" class="img-fluid rounded-circle" width="50"
                            alt="Aeroplane Takeoff">
                        {{-- <i class="icofont-pay icon-md"></i> --}}
                        <br /><small>Payment Information</small></a></li>
            </ul>
            <div class="tab-content p-1">
                <div id="step-1" class="tab-pane" role="tabpanel" aria-labelledby="step-1">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="shippersAccountNumber">{{-- <i class="mdi mdi-credit-card icon-sm"></i> --}}
                                            Shiper's UPS Account No. </label>
                                        <input type="text"
                                            class="form-control form-control-sm @error('shippersAccountNumber') is-invalid @enderror"
                                            name="shippersAccountNumber" id="shippersAccountNumber"
                                            aria-label="Ship From Name"
                                            value="{{ old('shippersAccountNumber', Auth::user()->userProfile->ClientCode) }}"
                                            placeholder="Shiper's UPS Account No.">
                                        @error('shippersAccountNumber')
                                            <span class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        <span id="msg_shiper_account_number" class="text-danger text-sm"></span>
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label for="shippersVATNo">Shipper's V.A.T No.</label>
                                        <input type="text" class="form-control form-control-sm "
                                            value="{{ old('shippersVATNo') }}" name="shippersVATNo" id="shippersVATNo"
                                            aria-label="V.A.T Number" placeholder="Shipper's VAT No">
                                        <span id="msg_shippers_vat_no" class="text-danger text-sm"></span>
                                        @error('shippersVATNo')
                                            <span class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipFromCountryOrTerritory">Country or Territory<span
                                        style="color: red">*</span></label>
                                <br>
                                <input type="text" name="shipFromCountryOrTerritory" class="form-control form-control-sm"
                                    value="{{ $shipperCountry->CountryName }}" id="shipFromCountryOrTerritory" readonly
                                    aria-readonly="true">
                                <input type="hidden" name="shipFromCountryCode" id="shipFromCountryCode"
                                    value="{{ $shipperCountry->CountryCode }}">
                                <input type="hidden" name="shipFromCountryId" id="shipFromCountryId"
                                    value="{{ $shipperCountry->CountryID }}">
                                <span id="msg_ship_from_country_territory" class="text-danger text-sm"></span>
                                @error('shipFromCountryOrTerritory')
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
                                <label for="shipFromName">Company Name<span style="color: red">*</span></label>
                                <input type="text" value="{{ old('shipFromName') }}"
                                    class="form-control form-control-sm @error('shipFromName') is-invalid @enderror"
                                    name="shipFromName" id="shipFromName" aria-label="Ship From Name"
                                    placeholder="Full name or Company name" autofocus>
                                @error('shipFromName')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                <span id="msg_ship_from_name" class="text-danger text-sm"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipFromAttentionName">Attention Name</label>
                                <input type="text"
                                    class="form-control form-control-sm @error('shipFromAttentionName') is-invalid @enderror"
                                    value="{{ old('shipFromAttentionName') }}" name="shipFromAttentionName"
                                    id="shipFromAttentionName" aria-label="Ship From Attention Name"
                                    placeholder="Ship From Attention Name">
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
                                <label for="shipFromAddressLineOne">Address Line One
                                    <span style="color: red">*</span> <span id="addresslineOneCountVal"></span></label>
                                <input
                                    class="form-control form-control-sm @error('shipFromAddressLineOne') is-invalid @enderror"
                                    name="shipFromAddressLineOne" id="shipFromAddressLineOne"
                                    aria-label="Ship From Address Line 1" value="{{ old('shipFromAddressLineOne') }}"
                                    placeholder="The Ship from street address including name and number"
                                    onkeyup="countChar(this,30,'addresslineOneCountVal')">

                                <span id="msg_ship_from_address_line_one" class="text-danger text-sm"></span>
                                @error('shipFromAddressLineOne')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="shipFromEmail">Email </label>
                            <input type="email"
                                class="form-control form-control-sm @error('shipFromEmail') is-invalid @enderror"
                                value="{{ old('shipFromEmail') }}" name="shipFromEmail" id="shipFromEmail"
                                placeholder="Ship From Email">
                            <span id="msg_ship_from_email" class="text-danger text-sm"></span>
                            @error('shipFromEmail')
                                <span class="invalid-feedback">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipFromAddressLineTwo">Address Line Two <span
                                        id="addresslineTwoCountVal"></span></label>
                                <input
                                    class="form-control form-control-sm @error('shipFromAddressLineTwo') is-invalid @enderror"
                                    name="shipFromAddressLineTwo" id="shipFromAddressLineTwo"
                                    value="{{ old('shipFromAddressLineTwo') }}"
                                    placeholder="Alternative Ship from street address"
                                    onkeyup="countChar(this,30,'addresslineTwoCountVal')">
                                <span id="msg_ship_from_address_line_two" class="text-danger text-sm"></span>
                                @error('shipFromAddressLineTwo')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <div class="col-md-4">
                                    <label for="shipFromPhoneNumberCode">Code</label>
                                    <input type="text" class="form-control form-control-sm"
                                        value="{{ $shipperCountry->ISDCode }}" name="shipFromPhoneNumberCode"
                                        id="shipFromPhoneNumberCode" readonly aria-readonly="true">
                                    <!-- <select class="form-control form-control-sm" name="shipFromPhoneNumberCode" id="shipFromPhoneNumberCode">
                                                <option value=""></option>
                                            </select> -->
                                </div>
                                <div class="col-md-8">
                                    <label for="shipFromPhoneNumber">Phone Number <span style="color: red">*</span></label>
                                    <input type="text"
                                        class="form-control form-control-sm number_input @error('shipFromPhoneNumber') is-invalid @enderror"
                                        value="{{ old('shipFromPhoneNumber') }}" name="shipFromPhoneNumber"
                                        id="shipFromPhoneNumber" aria-label="Ship From Phone Number"
                                        placeholder="Ship From Phone Number">
                                    <span id="msg_ship_from_phone" class="text-danger text-sm"></span>
                                    @error('shipFromPhoneNumber')
                                        <span class="invalid-feedback">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    {{-- shipFromCity --}}
                                    <div class="form-group">
                                        <label for="shipFromCity">City <span style="color: red"
                                                id="shipFromCityRequired">*</span></label>
                                        <input type="text"
                                            class="form-control form-control-sm @error('shipFromCity') is-invalid @enderror"
                                            value="{{ old('shipFromCity') }}" name="shipFromCity" id="shipFromCity"
                                            aria-label="Ship From City" placeholder="Ship From City">
                                        <span id="msg_ship_from_city" class="text-danger text-sm"></span>
                                        @error('shipFromCity')
                                            <span class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="shipFromProvinceState">Province / State
                                            <i style="color: red" class="d-none"
                                                id="shipFromProvinceStateRequired">*</i>
                                        </label>

                                        <input type="text" name="shipFromProvinceState"
                                            class="form-control form-control-sm
                                                @error('shipFromProvinceState') is-invalid @enderror"
                                            value="{{ old('shipFromProvinceState') }}" id="shipFromProvinceState"
                                            placeholder="Ship From Province">

                                        <input type="hidden" name="shipFromProvinceStateID"
                                            value="{{ old('shipFromProvinceStateID') }}" id="shipFromProvinceStateID">
                                        <input type="hidden" name="shipFromProvinceStateCode"
                                            value="{{ old('shipFromProvinceStateCode') }}"
                                            id="shipFromProvinceStateCode">
                                        <span id="msg_ship_from_state_province" class="text-danger text-sm"></span>
                                        @error('shipFromProvinceState')
                                            <span class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="">
                                <div class="">
                                    <div class="form-group">
                                        <label for="shipFromPostalZipCode">Postal/Zip Code <span style="color: red"
                                                class="d-none" id="shipFromPostalZipCodeRequired">*</span></label>
                                        <input type="text"
                                            class="form-control form-control form-control-sm @error('shipFromPostalZipCode') is-invalid @enderror"
                                            value="{{ old('shipFromPostalZipCode') }}" name="shipFromPostalZipCode"
                                            id="shipFromPostalZipCode" aria-label="Ship From Postal Code"
                                            placeholder="Ship From Postal/Zip Code">
                                        <span id="msg_ship_from_postal_code" class="text-danger text-sm"></span>
                                        @error('shipFromPostalZipCode')
                                            <span class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                {{-- ship from zipcode
                                <div class="col-md-6 d-none" id="shipFromZipCodeCol">
                                    <div class="form-group">
                                        <label for="shipFromZipCode">Zip Code <span style="color: red">*</span></label>
                                        <input type="text" class="form-control form-control-sm" name="shipFromZipCode"
                                            id="shipFromZipCode" aria-label="Ship From Zip Code"
                                            placeholder="Ship From Zip Code">
                                        <span id="msg_ship_to_zip_code" class="text-danger text-sm"></span>
                                        @error('shipFromZipCode')
                                            <span class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div> --}}
                            </div>

                        </div>
                    </div>
                </div>
                <div id="step-2" class="tab-pane" role="tabpanel" aria-labelledby="step-2">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="receiversAccountNumber">Receivers's Account No.</label>
                                        <input type="text" value="{{ old('receiversAccountNumber') }}"
                                            class="form-control form-control-sm @error('receiversAccountNumber') is-invalid @enderror"
                                            name="receiversAccountNumber" id="receiversAccountNumber"
                                            aria-label="Ship From Name" placeholder="UPS Account No" autofocus>
                                        @error('receiversAccountNumber')
                                            <span class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        <span id="msg_receivers_account_number" class="text-danger text-sm"></span>
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label for="receiversVATNo">Receiver's V.A.T No.</label>
                                        <input type="text" class="form-control form-control-sm" name="receiversVATNo"
                                            value="{{ old('receiversVATNo') }}" id="receiversVATNo"
                                            aria-label="Ship From Phone Number" placeholder="Receiver's VAT No">
                                        <span id="msg_receivers_vat_no" class="text-danger text-sm"></span>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-6">
                            <div id="shipToCountryOrTerritoryCol">
                                <div class="form-group">
                                    <label for="shipToCountryOrTerritory">Country or Territory<span
                                            style="color: red">*</span></label>
                                    <select
                                        class="form-control form-control-sm @error('shipToCountryOrTerritory') is-invalid @enderror"
                                        name="shipToCountryOrTerritory" id="shipToCountryOrTerritory"
                                        aria-label="Ship From Country or Territory">
                                        <option value="" selected disabled>Select Country or Territory</option>
                                        @forelse ($countries as $country)
                                            <option value="{{ $country->CountryName }}" id="{{ $country->CountryID }}"
                                                code="{{ $country->CountCode }}" isd="{{ $country->ISDCode }}"
                                                @if (old('shipToCountryOrTerritory') == $country->CountryName) selected @endif>
                                                {{ $country->CountryName }}</option>
                                        @empty
                                            <option value="" disabled>No Country Data</option>
                                        @endforelse
                                    </select>
                                    <input type="hidden" name="shipToCountryID" id="shipToCountryID"
                                        value="{{ old('shipToCountryID') }}">
                                    <input type="hidden" name="shipToCountryCode" id="shipToCountryCode"
                                        value="{{ old('shipToCountryCode') }}">
                                    <span id="msg_ship_to_country_territory" class="text-danger text-sm"></span>
                                    @error('shipToCountryOrTerritory')
                                        <span class="invalid-feedback">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipToName">Full Name / Company Name<span style="color: red">*</span></label>
                                <input type="text"
                                    class="form-control form-control-sm @error('shipToName') is-invalid @enderror"
                                    name="shipToName" id="shipToName" value="{{ old('shipToName') }}"
                                    aria-label="Ship To Name" placeholder="Full name or Company name" autofocus>
                                <span id="msg_ship_to_name" class="text-danger text-sm"></span>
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
                                    value="{{ old('shipToAttentionName') }}" id="shipToAttentionName"
                                    aria-label="Ship To Attention Name" placeholder="Ship To Attention Name">
                                <span id="msg_ship_to_attention_name" class="text-danger text-sm"></span>
                                @error('shipToAttentionName')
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
                                <label for="shipToAddressLineOne">Address Line One<span style="color: red">*</span>
                                    <span id="ToAddresslineOneCountVal"></span></label>
                                <input
                                    class="form-control form-control-sm @error('shipToAddressLineOne') is-invalid @enderror"
                                    name="shipToAddressLineOne" value="{{ old('shipToAddressLineOne') }}"
                                    id="shipToAddressLineOne" aria-label="Ship From Address Line"
                                    placeholder="The Ship To street address including name and number "
                                    onkeyup="countChar(this,30,'ToAddresslineOneCountVal')">


                                <span id="msg_ship_to_address_line_one" class="text-danger text-sm"></span>
                                @error('shipToAddressLineOne')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipToEmail">Email </label>
                                <input type="email" class="form-control form-control-sm" name="shipToEmail"
                                    value="{{ old('shipToEmail') }}" id="shipToEmail">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipToAddressLineTwo">Address Line Two <span
                                        id="ToAddresslineTwoCountVal"></span></label>
                                <input class="form-control form-control-sm" name="shipToAddressLineTwo"
                                    value="{{ old('shipToAddressLineTwo') }}" id="shipToAddressLineTwo"
                                    aria-label="Ship To Address Line Two"
                                    placeholder="Alternative Ship To street address including name and number"
                                    onkeyup="countChar(this,30,'ToAddresslineTwoCountVal')">


                                <span id="msg_ship_to_address_line_two" class="text-danger text-sm"></span>
                                @error('shipToAddressLineTwo')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <div class="col-md-4">
                                    <label for="shipToPhoneNumberCode">Code</label>
                                    <select class="form-control form-control-sm" name="shipToPhoneNumberCode"
                                        id="shipToPhoneNumberCode">
                                    </select>
                                </div>
                                <div class="col-md-8">
                                    <label for="shipToPhoneNumber">Phone Number <span style="color: red">*</span></label>
                                    <input type="text" class="form-control form-control-sm number_input"
                                        value="{{ old('shipToPhoneNumber') }}" name="shipToPhoneNumber"
                                        id="shipToPhoneNumber" aria-label="Ship From Phone Number"
                                        placeholder="Ship To Phone Number">
                                    <span id="msg_ship_to_phone" class="text-danger text-sm"></span>
                                    @error('shipToPhoneNumber')
                                        <span class="invalid-feedback">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 ">
                            <div class="row">
                                <div class="col-md-6">
                                    {{-- shipToCity --}}
                                    <div id="shipToCityCol">
                                        <div class="form-group">
                                            <label for="shipToCity">City <span style="color: red"
                                                    id="shipToCityRequired">*</span></label>
                                            <input type="text" class="form-control form-control-sm" name="shipToCity"
                                                id="shipToCity" value="{{ old('shipToCity') }}" aria-label="Ship To City"
                                                placeholder="Ship To City">
                                            <span id="msg_ship_to_city" class="text-danger text-sm"></span>
                                            @error('shipToCity')
                                                <span class="invalid-feedback">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6" id="shipToProvinceStateCol">
                                    <div class="form-group">
                                        <label for="shipToProvinceState">Province / State <span style="color: red"
                                                class="d-none" id="shipToProvinceStateRequired">*</span></label>
                                        <input type="text" class="form-control form-control-sm"
                                            value="{{ old('shipToProvinceState') }}" name="shipToProvinceState"
                                            id="shipToProvinceState" placeholder="Province/State">
                                        <input type="hidden" name="shipToProvinceStateID"
                                            value="{{ old('shipToProvinceStateID') }}" id="shipToProvinceStateID">
                                        <input type="hidden" name="shipToProvinceStateCode"
                                            value="{{ old('shipToProvinceStateCode') }}" id="shipToProvinceStateCode">

                                        <span id="msg_ship_to_state_province" class="text-danger text-sm"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                {{-- ship to postal code --}}
                                <div class="col-md-12" id="shipToPostalZipCodeCol">
                                    <div class="form-group">
                                        <label for="shipToPostalZipCode">Postal/Zip Code <span style="color: #ff0000"
                                                class="d-none" id="shipToPostalZipCodeRequired">*</span></label>
                                        <input type="text" class="form-control form-control-sm" name="shipToPostalZipCode"
                                            value="{{ old('shipToPostalZipCode') }}" id="shipToPostalZipCode"
                                            aria-label="Ship To Postal/Zip Code" placeholder="Ship To Postal/Zip Code">
                                        <span id="msg_ship_to_postal_code" class="text-danger text-sm"></span>
                                        @error('shipToPostalZipCode')
                                            <span class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="step-3" class="tab-pane" role="tabpanel" aria-labelledby="step-3">
                    <div class="row">
                        <div class="col-md-6">
                            <!-- Shipment Description -->
                            <div class="row">
                                <label for="descriptionOfGoods" class="control-label col-md-4">Shipment
                                    Description
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="col-md-8">
                                    <input type="text" value="{{ old('descriptonOfGoods') }}" name="descriptonOfGoods"
                                        id="descriptonOfGoods"
                                        class="form-control form-control-sm @error('descriptionOfGoods') is-invalid @enderror">
                                    @error('descriptionOfGoods')
                                        <span class="invalid-feedback">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <!-- package info-->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card card-inverse-info">
                                        <div class="card-header fs-6 p-1">Package Details
                                            <div class="float-right">
                                                <a href="#" class="btn btn-sm btn-outline-info" id="addPackage">
                                                    <i class="icofont-plus-circle"></i> Add Package</a>
                                            </div>
                                        </div>
                                        <div class="card-body pt-1 pb-0">
                                            <fieldset class="package rounded">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <label for="packageType">Package Type<span
                                                                style="color: red">*</span></label>
                                                        <select
                                                            class=" form-control form-control-sm p-1 @error('packageType') is-invalid @enderror"
                                                            name="packageType" id="packageType">
                                                            Document Type
                                                            <option value="02"
                                                                @if (old('packageType') == '02') selected @endif>My
                                                                Packaging
                                                            </option>
                                                            <option value="01"
                                                                @if (old('packageType') == '01') selected @endif>UPS
                                                                Express
                                                                Envelope
                                                            </option>
                                                        </select>
                                                        <input type="hidden" name="packageTypeName" id="packageTypeName">
                                                        <span id="msg_package_type" class="text-danger text-sm"></span>
                                                        @error('packageType')
                                                            <span class="invalid-feedback">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="packageQuantity">Identical Quantity</label>
                                                        <input type="number" name="packageQuantity" id="packageQuantity"
                                                            min="1"
                                                            onkeyup="if((this.value < 0) || (this.value == 0)){this.value = ''}"
                                                            UOM value="{{ old('packageQuantity', 1) }}"
                                                            class="form-control form-control-sm text-right number_input">
                                                        <span id="msg_package_quantity" class="text-danger text-sm"></span>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="packageWeight" class="control-label">Package
                                                                Weight (KGS)</label>
                                                            <div class="">
                                                                <input type="text" min="0.50"
                                                                    class="form-control form-control-sm  text-right"
                                                                    value="{{ old('packageWeight', '0.5') }}"
                                                                    onchange="if((this.value < 0.50)){this.value = 0.50}"
                                                                    placeholder="Package Weight" name="packageWeight"
                                                                    id="packageWeight">
                                                                <span id="msg_package_weight"
                                                                    class="text-danger text-sm"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mt-0 pt-0">
                                                    <div class="col-md-4">
                                                        <label for="length">Length (CM)</label>
                                                        <input type="text"
                                                            class="form-control form-control-sm number_input  @error('packageLength') is-invalid @enderror num_input"
                                                            placeholder="Length" name="packageLength" id="packageLength"
                                                            min="1.00" value="{{ old('packageLength', 1.0) }}">
                                                        <span id="msg_package_length" class="text-danger text-sm"></span>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="width">Width (CM)</label>
                                                        <input type="text"
                                                            class="form-control form-control-sm number_input  @error('packageWidth') is-invalid @enderror num_input"
                                                            placeholder="Width" min="1.00"
                                                            value="{{ old('packageWidth', 1.0) }}" name="packageWidth"
                                                            id="packageWidth">
                                                        <span id="msg_package_width" class="text-danger text-sm"></span>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="height">Height (CM)</label>
                                                        <input type="text"
                                                            class="form-control form-control-sm number_input  @error('packageHeight') is-invalid @enderror num_input"
                                                            placeholder="Height" name="packageHeight" id="packageHeight"
                                                            min="1.00" value="{{ old('packageHeight', 1.0) }}">
                                                        <span id="msg_package_height" class="text-danger text-sm"></span>
                                                    </div>
                                                    {{-- <div class="col-md-3"> --}}
                                                    {{-- <label for="height">UOM <i class="icofont-info-circle" --}}
                                                    {{-- data-toggle="tooltip" --}}
                                                    {{-- title="Length Unit Of Measure"></i></label> --}}
                                                    {{-- <select name="uomDimension" id="uomDimension" --}}
                                                    {{-- class="form-control form-control-sm @error('uomDimension') is-invalid @enderror"> --}}
                                                    {{-- <option value="CM" selected>CM</option> --}}
                                                    {{-- <option value="M" disabled>M</option> --}}
                                                    {{-- </select> --}}
                                                    {{-- <span id="msg_package_height" --}}
                                                    {{-- class="text-danger text-sm"></span> --}}
                                                    {{-- </div> --}}
                                                </div>
                                                <div class="row">
                                                    {{-- <div class="col-md-4"> --}}
                                                    {{-- <div class="form-group"> --}}
                                                    {{-- <label for="uonWeight" class="control-label"> --}}
                                                    {{-- UOM <i class="icofont-info-circle" data-toggle="tooltip" --}}
                                                    {{-- title="Weight Unit Of Measure"></i> --}}
                                                    {{-- </label> --}}
                                                    {{-- <div class=""> --}}
                                                    {{-- <select name="uomWeight" id="uomWeight" --}}
                                                    {{-- class="form-control form-control-sm"> --}}
                                                    {{-- <option value="KG" selected>KG</option> --}}
                                                    {{-- <option value="T" disabled>Tonnes</option> --}}
                                                    {{-- </select> --}}
                                                    {{-- </div> --}}
                                                    {{-- </div> --}}
                                                    {{-- </div> --}}
                                                </div>
                                                <div class="row">
                                                    <div class="col col-md-4 ">
                                                        <label for="" style="font-size: 14px" class="pb-0 mb-0">Declared Value(USD)<span style="color: red" data-toggle="tooltip"  title="Value of Goods">*</span></label>
                                                        <label for="" style="font-size: 10px;" class="font-italic font-weight-bolder">Insurance Required
                                                            <input type="checkbox" name="insuranceCheckBox"
                                                                id="insuranceCheckBox" class=""></label>
                                                        <input type="text" name="declaredValueForCarriage"
                                                            class="form-control form-control-sm @error('declaredValueForCarriage') is-invalid @enderror number_input num_input"
                                                            value="{{ old('declaredValueForCarriage') }}"
                                                            id="declaredValueForCarriage" placeholder="Declared Value">
                                                        <span id="msg_declared_value_for_carriage"
                                                            class="text-danger text-sm"></span>
                                                        @error('declaredValueForCarriage')
                                                            <span class="invalid-feedback">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                    {{-- <div class="col-md-4"> --}}
                                                    {{-- <label for="declaredValueForCarriageCurr">Currency</label> --}}
                                                    {{-- <select name="declaredValueForCarriageCurr" --}}
                                                    {{-- id="declaredValueForCarriageCurr" --}}
                                                    {{-- class="form-control form-control-sm @error('declaredValueForCarriageCurr') is-invalid @enderror"> --}}
                                                    {{-- <option value="" disabled selected></option> --}}
                                                    {{-- @forelse ($currencies as $currency) --}}
                                                    {{-- <option value="{{ $currency->CurrencyCode }}" --}}
                                                    {{-- id="{{ $currency->CurrencyID }}" --}}
                                                    {{-- @if (old('declaredValueForCarriageCurr') == $currency->CurrencyCode) selected @endif> --}}
                                                    {{-- {{ $currency->CurrencyCode }}</option> --}}
                                                    {{-- @empty --}}
                                                    {{-- <option value="" disabled>No Currencies</option> --}}
                                                    {{-- @endforelse --}}
                                                    {{-- </select> --}}
                                                    {{-- <input type="hidden" --}}
                                                    {{-- value="{{ old('declaredValueForCarriageCurrID') }}" --}}
                                                    {{-- name="declaredValueForCarriageCurrID" --}}
                                                    {{-- id="declaredValueForCarriageCurrID"> --}}
                                                    {{-- </div> --}}
                                                    <input type="hidden" name="declaredValueForCarriageCurr" value="USD">
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="referenceOne" style="font-size: 14px" class="pb-0 mb-0">Reference #1(AWB NO.)</label>
                                                            <label for="" style="font-size: 10px;" class="font-italic font-weight-bolder">Barcoded <input type="checkbox" name="barcodeIndicator" id="barcodeIndicator" class=""></label>
                                                            <input type="text" name="referenceOne"
                                                                value="{{ old('referenceOne') }}"
                                                                class="form-control form-control-sm" id="referenceOne"
                                                                placeholder="Reference #1">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="referenceTwo" style="font-size: 14px" class="pb-0 mb-0">Reference #2(Other)</label> <br>
                                                            <label for="referenceTwo"> &nbsp;</label>
                                                            <input type="text" name="referenceTwo"
                                                                value="{{ old('referenceTwo') }}"
                                                                class="form-control form-control-sm " id="referenceTwo"
                                                                placeholder="Reference #2">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="volumetricWeight">Package Volumetric Weight</label>
                                                            <input type="text" readonly="readonly" name="volumetricWeight"
                                                                id="volumetricWeight"
                                                                value="{{ old('volumetricWeight') }}"
                                                                class="form-control form-control-sm @error('volumetricWeight') is-invalid @enderror text-right">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="chargeableWeight">Package Chargeable Weight</label>
                                                            <input type="text" readonly="readonly" name="chargeableWeight"
                                                                id="chargeableWeight" value="0.5"
                                                                class="form-control form-control-sm num_input @error('chargeableWeight') is-invalid @enderror">
                                                        </div>
                                                    </div>
                                                </div>
                                            </fieldset>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 pl-1">
                            {{-- <div class="row pb-1"> --}}
                            {{-- <div class="col-md-4"> --}}
                            {{-- <label class="">Document Type</label> --}}
                            {{-- <div class=""> --}}
                            {{-- <select --}}
                            {{-- class="form-control form-control-sm p-1 @error('documentType') is-invalid @enderror" --}}
                            {{-- name="documentType" id="documentType"> --}}
                            {{-- <option value="ExpSaverL" --}}
                            {{-- @if (old('documentType') == 'ExpSaverL') selected @endif> --}}
                            {{-- Letter --}}
                            {{-- </option> --}}
                            {{-- <option value="ExpSaverD" --}}
                            {{-- @if (old('documentType') == 'ExpSaverD') selected @endif> --}}
                            {{-- Document --}}
                            {{-- </option> --}}
                            {{-- <option value="ExpSaver" --}}
                            {{-- @if (old('documentType') == 'ExpSaver') selected @endif>Non --}}
                            {{-- - Document --}}
                            {{-- </option> --}}
                            {{-- <option value="ExpSaverLC" --}}
                            {{-- @if (old('documentType') == 'ExpSaverLC') selected @endif> --}}
                            {{-- Local --}}
                            {{-- </option> --}}
                            {{-- </select> --}}
                            {{-- </div> --}}
                            {{-- </div> --}}
                            {{-- <div class="col-md-3"> --}}
                            {{-- <label for="paymentTerms">Payment Terms</label> --}}
                            {{-- <div class=""> --}}
                            {{-- <select --}}
                            {{-- class="form-control form-control-sm  p-1 @error('paymentTerms') is-invalid @enderror" --}}
                            {{-- name="paymentTerms" id="paymentTerms"> --}}
                            {{-- <option value="P/P" selected>Freight Prepaid</option> --}}
                            {{--  --}}{{-- <option value="F/C">Freight Collect</option> --}}
                            {{--  --}}{{-- <option value="F/D">Free Domicile</option> --}}
                            {{-- </select> --}}
                            {{-- <input type="hidden" name="paymentTermsName" id="paymentTermsName"> --}}
                            {{-- </div> --}}
                            {{-- </div> --}}
                            {{-- </div> --}}
                            <div class="row mt-1">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header">Package(s)</div>
                                        <div class="card-body p-1" style="overflow-y: auto; height: 150px;">
                                            <div class="packages" id="displayPackages"></div>
                                        </div>
                                    </div>
                                    <div class="card card-info mt-2">
                                        <div class="card-header">
                                            <h3>Summary</h3>
                                        </div>
                                        <div class="card-body">
                                            <table class="table table-info table-sm table-bordered ">
                                                <thead>
                                                    <th>Packages</th>
                                                    <th>Package weight</th>
                                                    <th>Volume weight</th>
                                                    <th>Chargeable Weight</th>
                                                    <th>Declared Value</th>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td><span id="totalPackages"></span></td>
                                                        <td><span id="totalPackageWeight"></span></td>
                                                        <td><span id="totalVolumeWeight"></span></td>
                                                        <td><span id="totalChargeableWeight"></span></td>
                                                        <td><span id="totalDeclaredValue"></span></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="step-4" class="tab-pane" role="tabpanel" aria-labelledby="step-4">
                    {{-- outer row --}}
                    <div class="row">
                        {{-- left column --}}
                        <div class="col-md-6">
                            <input type="hidden" name="accountNo" id="accountNo" class="form-control form-control-sm"
                                readonly>
                            <input type="hidden" name="paymentTermsDisp" id="paymentTermsDisp"
                                class="form-control form-control-sm" readonly>
                            <input type="hidden" name="countryOfDestination" id="countryOfDestination"
                                class="form-control form-control-sm" readonly>
                            <input type="hidden" name="shipmentType" id="documentType" class="form-control form-control-sm"
                                readonly>
                            <input type="hidden" name="chgWeightDisp" id="chgWeightDisp"
                                class="form-control form-control-sm num_input" readonly='true'>
                            <input type="hidden" name="chgWeightVal" id="chgWeightVal" class="">
                            <input type="hidden" name="insurance" id="insurance"
                                class="form-control form-control-sm num_input" readonly>

                            <input type="hidden" class="form-control form-control-sm text-right" name="currency"
                                id="currency" readonly>
                            <input type="hidden" class="form-control form-control-sm text-right" name="paymentZone"
                                id="paymentZone" readonly>
                            <input type="hidden" class="form-control form-control-sm num_input" name="freight" id="freight"
                                readonly>
                            <input type="hidden" class="form-control form-control-sm num_input" name="fsc" id="fsc"
                                readonly>
                            <input type="hidden" class="form-control form-control-sm num_input text-right"
                                name="insuranceDisp" id="insuranceDisp" value="{{ old('insuranceDisp') }}" readonly>
                            <input type="hidden" class="form-control form-control-sm number_input num_input"
                                name="subTotal" id="subTotal" readonly>
                            <input type="hidden" class="form-control form-control-sm number_input num_input" name="vat"
                                id="vat" readonly>
                            <input type="hidden" class="form-control form-control-sm number_input num_input"
                                name="totalPayable" id="totalPayable" readonly>
                            <input type="hidden" class="form-control form-control-sm number_input num_input"
                                name="roundAmnt" id="roundAmnt" readonly>

                            {{-- transactionamount, netpayable --}}
                            <input type="hidden" class="form-control form-control-sm number_input num_input"
                                name="transactionAmount" id="transactionAmount" readonly>
                            <input type="hidden" class="form-control form-control-sm number_input num_input"
                                name="netAmountPayable" id="netAmountPayable" readonly>

                            <table class="table table-striped table-hover table-sm ">
                                <tr>
                                    <th>Account</th>
                                    <td id="accountNoDisp"></td>
                                </tr>
                                <tr>
                                    <th>Payment Terms</th>
                                    <td id="paymentTermsTblDisp"></td>
                                </tr>
                                <tr>
                                    <th>Zone</th>
                                    <td id="zoneTblDisp"></td>
                                </tr>
                                <tr>
                                    <th>Shipment Type</th>
                                    <td id="shipmentTblDisp"></td>
                                </tr>
                                <tr>
                                    <th>Chargeable Weight</th>
                                    <td id="chgWeightTblDisp"></td>
                                </tr>
                                <tr>
                                    <th>Declared Value</th>
                                    <td id="declaredValueTblDisp"></td>
                                </tr>
                                <tr>
                                    <th>Insurance Required</th>
                                    <td id="insuranceRequiredTblDisp"></td>
                                </tr>
                                <tr>
                                    <th>Destination Country</th>
                                    <td id="destinationCountryTblDisp"></td>
                                </tr>
                                <tr>
                                    <th>Payment Method</th>
                                    <td>
                                        <select name="paymentMethod" id="paymentMethod"
                                            class="form-control form-control-sm @error('paymentMethod') is-invalid @enderror">
                                            @if ($user->userProfile->AccountType != 'Agent')
                                                <option value="Account" @if (old('paymentMethod') == 'Account') selected @endif>
                                                    Account
                                                </option>
                                            @endif
                                            <option value="Cash" @if (old('paymentMethod') == 'Cash') selected @endif>
                                                Cash
                                            </option>
                                            <option value="Cheque" @if (old('paymentMethod') == 'Cheque') selected @endif>
                                                Cheque
                                            </option>
                                            <option value="M-Pesa" @if (old('paymentMethod') == 'M-Pesa') selected @endif>
                                                M-Pesa
                                            </option>
                                            <option value="Card" @if (old('paymentMethod') == 'Card') selected @endif>
                                                Card
                                            </option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Transaction ID</th>
                                    <td>
                                        <input type="text" class="form-control form-control-sm" name="transactionID"
                                            value="{{ old('transactionID') }}" id="transactionID" required>
                                    </td>
                                </tr>
                                <tr>
                                    <th for="" colspan="2">Attachment(s)</th>
                                </tr>
                                <tr>
                                    <td id="attachmentDiv" colspan="2">
                                        <div class="input-group hdtuto control-group lst increment">
                                            <input type="file" name="attachmentNames[]" class="myfrm form-control mr-1">
                                            <input type="text" name="attachmentDescription[]" class="myfrm form-control"
                                                placeholder="Description">
                                            <div class="input-group-btn">
                                                <button class="btn btn-success" type="button" style="width: 100px;">
                                                    <i class="fldemo fa fa-plus"></i>Add
                                                </button>
                                            </div>
                                        </div>
                                        <div class="clone d-none">
                                            <div class="hdtuto control-group lst input-group" style="margin-top:10px">
                                                <input type="file" name="attachmentNames[]"
                                                    class="myfrm form-control mr-1">
                                                <input type="text" name="attachmentDescription[]"
                                                    class="myfrm form-control" placeholder="Description">
                                                <div class="input-group-btn">
                                                    <button class="btn btn-danger" type="button" style="width: 100px;">
                                                        <i class="fldemo fa fa-minus"></i> Remove
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        {{-- /end of left column --}}
                        {{-- right column --}}
                        <div class="col-md-6">
                            <div class="pricing card-deck flex-column flex-md-row mb-3">
                                <div class="card card-pricing popular shadow text-center px-3 mb-4">
                                    <span
                                        class="h6 w-60 mx-auto px-4 py-1 rounded-bottom bg-primary text-white shadow-sm">Payment
                                        Summary In KES</span>
                                    <div class="card-body pt-0">
                                        <table class="table freight table-md">
                                            <tr>
                                                <td class="text-left">FREIGHT</td>
                                                <td>
                                                    {{-- <span class="text-muted float-left bilcurr"></span> --}}
                                                    <span class="float-right freightTblDisp"></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-left">FSC</td>
                                                <td>
                                                    {{-- <span class="text-muted float-left bilcurr"></span> --}}
                                                    <span class="float-right fscTblDisp"></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-left">INSURANCE</td>
                                                <td>
                                                    {{-- <span class="text-muted float-left bilcurr"></span> --}}
                                                    <span class="float-right insuranceVal"></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>SUB TOTAL</th>
                                                <td>
                                                    {{-- <span class="text-muted float-left bilcurr"></span> --}}
                                                    <span class="float-right font-weight-bold subTotalTblDisp"></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-left">VAT</td>
                                                <td>
                                                    {{-- <span class="text-muted float-left bilcurr"></span> --}}
                                                    <span class="float-right vatTblDisp"></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>TOTAL</th>
                                                <td>
                                                    {{-- <span class="font-weight-bold float-left bilcurr"></span> --}}
                                                    <span class="float-right font-weight-bold totalPayableTblDisp"></span>
                                                </td>
                                            </tr>
                                            <tr id="bankTr" class="d-none">
                                                <td class="text-left">TRANSACTION CHARGES <span id="cardRate"></span>
                                                </td>
                                                <td>
                                                    <span class="float-right  cardChargeTblDisp"></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-left">ROUND</td>
                                                <td>
                                                    <span class="float-right  roundTblDisp"></span>
                                                </td>
                                            </tr>

                                            <tr style="font-size:18px">
                                                <th style="font-size:18px">TOTAL AMOUNT PAYABLE</th>
                                                <td style="font-size:18px">
                                                    <b>KES</b> <span
                                                        class="float-right font-weight-bold totalAmntroundTblDisp"></span>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- end of right column --}}
                    </div>
                    {{-- /end of outer row --}}

                </div>
            </div>
        </div>
    </form>
@endsection
@section('styles')
    <style>
        .freight th {
            text-align: left;
        }

        .num_input {
            text-align: right;
        }

        .scroll {
            max-height: 500px;
            overflow-y: auto;
        }

    </style>
    <link href="https://cdn.jsdelivr.net/npm/smartwizard@5/dist/css/smart_wizard_all.min.css" rel="stylesheet"
        type="text/css" />
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
@endsection
@section('scripts')
    <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/smartwizard@5/dist/js/jquery.smartWizard.min.js" type="text/javascript">
    </script>
    <script src="{{ asset('js/shipment/jquery.number.min.js') }}"></script>
    <script src="{{ asset('js/shipment/validate-shipment.js') }}"></script>

    <script>
        /*$('#chargeableWeight').val($('#packageWeight').val());*/

        /** MULTI PACKAGE MODULE*/
        $('#addPackage').click(function(e) {
            e.preventDefault();
            addPackage();
        });
        /**
         *

        /*calculate adn show package summary*/
        function packageSummary() {
            /*Get the total number of packages and sum of chargeable weight*/
            let totalPackages = packages.length;
            $.map(packages, function( val, i ) {
                totalChargeableWeight += parseFloat(val.chargeableWeight);
                totalVolumeWeight += parseFloat(val.volumetricWeight);
                totalDeclaredValue += parseFloat(val.declaredValueForCarriage);
                isInsured += parseFloat(val.insuranceCheckBox);
                totalVolume += parseFloat(val.packageVolume);
                totalPackageWeight += parseFloat(val.packageWeight);
            });

            $('#totalPackages').text(totalPackages);
            $('#totalChargeableWeight').text(Number(totalChargeableWeight).toFixed(2));
            $('#totalVolumeWeight').text(Number(totalVolumeWeight).toFixed(4));
            $('#totalPackageWeight').text(Number(totalPackageWeight).toFixed(2));
            $('#totalDeclaredValue').text(formatCurrency(totalDeclaredValue));

            $('#chgWeightTblDisp').text(Number(totalChargeableWeight).toFixed(2)+' KG');

            /*Add package summary to the packages array for revenue calculation*/
            package_summary = [];
            package_summary.push({
                'totalPackages': totalPackages,
                'totalPackageWeight': totalPackageWeight,
                'totalChargeableWeight': totalChargeableWeight,
                'totalVolumeWeight': totalVolumeWeight,
                'totalVolume': totalVolume,
                'totalDeclaredValue': totalDeclaredValue,
                'isInsured': isInsured > 0 ? 1 :0,
                'docType': getDocumentType(totalChargeableWeight),
            });
        }

        /* create pakage list */
        function createPackageUI(packageArray) {
            /*Remove everything from the package then add new array*/
            $('.packages').empty();
            packageArray.forEach(function(package, index, arr) {
                let packageDisp = `<fieldset class="package border m-1 p-0 rounded bg-gradient-light text-small fs-7">
                                            <div class="row">
                                                <div class="col col-md-5">
                                                    Size: <span id="packageSize">${package.packageLength}(L)${package.packageWidth}(W)${package.packageLength}(H)</span>
                                                </div>
                                                <div class="col col-md-3">
                                                    Weight: <span id="packageChgWeight">${package.chargeableWeight}(KG)</span>
                                                </div>
                                                <div class="col col-md-3">
                                                    <a href="#" id='${index}' onclick="editPackage('${index}')" class="editPackage btn btn-sm btn-outline-warning">
                                                        <i class="icofont-edit-alt"></i>
                                                    </a>
                                                    <a href="#"  id='${index}' onclick="deletePackage('${index}')" class="deletePackage btn btn-sm btn-outline-danger">
                                                        <i class="icofont-trash"></i>
                                                    </a>
                                                </div>
                                                </div></fieldset>`;
                $('#displayPackages').append(packageDisp);
            });
        }

        /*EDIT: package - pop from the array then push it back then reload the package*/
        function editPackage(pkg_id) {
            console.log('Editing');
            /*Get current package index*/
            let editPackage = packages[pkg_id];
            /*Repopulate the form*/
                $('#packageType').val(editPackage.packageType);
                $('#packageWeight').val(editPackage.packageWeight);
                $('#packageLength').val(editPackage.packageLength);
                $('#packpackageTypeageWidth').val(editPackage.packageWidth);
                $('#packageHeight').val(editPackage.packageHeight);
                $('#insuranceCheckBox').prop('checked', editPackage.insuranceCheckBox);
                $('#barcodeIndicator').prop('checked', editPackage.barcodeIndicator);
                $('#declaredValueForCarriage').val(editPackage.declaredValueForCarriage);
                $('#referenceOne').val(editPackage.referenceOne);
                $('#referenceTwo').val(editPackage.referenceTwo);
                $('#volumetricWeight').val(editPackage.volumetricWeight);
                $('#chargeableWeight').val(editPackage.chargeableWeight);

            /*Remove package from the array because it will be pushed again*/
            packages.splice(pkg_id, 1);
            /*Reload the packages*/
            createPackageUI(packages);

            packageSummary();
        }

        /*DELETE: PACKAGE - pop from the array*/
        function deletePackage(pkg_id) {

            let choice = confirm('Are you Sure ?');
            if (choice) {
                /*pop it from the array*/
                packages.splice(pkg_id, 1);
                /*Reload the packages*/
                createPackageUI(packages);
                clearPackageSummary();
                packageSummary();
            }
        }
        function clearPackageSummary(){
                totalChargeableWeight = 0;
                totalVolumeWeight=0;
                totalVolume =0;
                totalPackageWeight=0;
                totalDeclaredValue=0;
                isInsured = 0;

            /**Update package summary*/
            $('#totalPackages').text(0);
            $('#totalChargeableWeight').text('0.00');
            $('#totalVolumeWeight').text('0.0000');
            $('#totalPackageWeight').text('0.00');
            $('#totalDeclaredValue').text('0.00');
        }


        /*Package Type on change function*/
        $('#packageType').on('change', function() {

            /**set package type name on change*/
            let val = $(this).text();
            $('#packageTypeName').val(val);
            let packageType = $(this).val();
            /*Empty the package and the summary */
            packages = [];
            package_summary = [];
            /*Letter*/
            if (packageType == '01') {
                /*Hide add package*/
                $('#addPackage').hide(2000);

                /*disable quantity, length, width, height, default to zero*/
                $('#packageQuantity').val('1').attr('readonly', 'true');
                $('#packageLength').val('0.0').attr('readonly', 'true');
                $('#packageWidth').val('0.0').attr('readonly', 'true');
                $('#packageHeight').val('0.0').attr('readonly', 'true');
                $('#packageWeight').val('0.5');
                $('#volumetricWeight').val('0.0');
                $('#chargeableWeight').val('0.5');
                $('#chgWeightTblDisp').text('0.5 KGS');
            } else {
                $('#addPackage').show();

                $('#packageQuantity').val('1').removeAttr('readonly');
                $('#packageLength').val('1.0').removeAttr('readonly');
                $('#packageWidth').val('1.0').removeAttr('readonly');
                $('#packageHeight').val('1.0').removeAttr('readonly');
                $('#packageWeight').val('0.5');
                $('#volumetricWeight').val('0.0');
                $('#chargeableWeight').val('0.5');
                $('#chgWeightTblDisp').text('0.5 KGS');
            }
            /**empty the shown packages */
            $('#displayPackages').empty();

            clearPackageSummary();

            console.log(packages);
            console.log(package_summary);

        });

        /*Append packages*/
        $('form').on('submit', function(){
            let stringPackages = JSON.stringify(packages);
            let string_package_summary = JSON.stringify(package_summary);
            $("<input>").attr({
            'type':'hidden',
            'name':'packages'
            }).val(stringPackages).appendTo(this);

            $("<input>").attr({
                'type':'hidden',
                'name':'packageSummary'
            }).val(string_package_summary).appendTo(this);


        });

        /**? get user's bank charges*/
        let bank_charges = `{{ $user->bankCharges() }}`;

        $('#paymentMethod').on('change', function() {
            /*Clear the transaction id val*/
            $('#transactionID').val('');
            /*Get the transaction more choice*/
            choice = $(this).val();
            if (choice == "Card") {
                processTransactionCharges();
            } else {
                reverseTransactionCharges();
            }
        });


        let init = 1;
        let max_fields = 3;
        $(".btn-success").click(function() {
            var lsthmtl = $(".clone").html();
            if (init < max_fields) {
                $(".increment").after(lsthmtl);
                init++;
            } else {
                alert('Maximum File Attachment Reached.');
            }
        });

        $("body").on("click", ".btn-danger", function() {
            $(this).parents(".hdtuto").remove();
            init--;
        });

        $(".tab-content").css("overflow", "visible"); /**/
        $("#step-3").css("overflow", "visible"); /**/
    </script>
@endsection
