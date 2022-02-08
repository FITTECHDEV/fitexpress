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
            {{-- <button class="btn btn-info btn-sm float-right mr-1" id="reset-btn" type="button">Save Shipment</button> --}}
        </div>
    </div>
    <form id="shipment" role="form" method="POST" action="{{ route('shipment.store') }}">
        @csrf
        <div id="smartwizard">
            <ul class="nav">
                <li class="nav-item"><a href="#step-1" class="nav-link">Step 1 <i
                            class="icofont-location-pin icon-md"></i><br/><small>Ship From</small></a></li>
                <li class="nav-item"><a href="#step-2" class="nav-link">Step 2 <i
                            class="icofont-location-arrow icon-md"></i><br/><small>Ship To</small></a></li>
                <li class="nav-item"><a href="#step-3" class="nav-link">Step 3 <i
                            class="icofont-package icon-md"></i><br/><small>Package Information</small></a></li>
                <li class="nav-item"><a href="#step-4" class="nav-link">Step 4 <i
                            class="icofont-pay icon-md"></i><br/><small>Payment Information</small></a></li>
            </ul>
            <div class="tab-content">
                <div id="step-1" class="tab-pane" role="tabpanel" aria-labelledby="step-1">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label
                                            for="shippersAccountNumber">{{-- <i class="mdi mdi-credit-card icon-sm"></i> --}}
                                            Shiper's UPS Account No. </label>
                                        <input type="text"
                                               class="form-control form-control-sm @error('shippersAccountNumber') is-invalid @enderror"
                                               name="shippersAccountNumber" id="shippersAccountNumber"
                                               aria-label="Ship From Name"
                                               value="{{ old('shippersAccountNumber', Auth::user()->userProfile->ClientCode ) }}"
                                               placeholder="Shiper's UPS Account No.">
                                        @error('shippersAccountNumber')
                                        <span class="invalid-feedback">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                        @enderror
                                        <span id="msg_shiper_account_number" class="text-danger text-sm"></span>
                                    </div>
                                </div>
                                {{--                                <div class="col-md-5">--}}
                                {{--                                    <div class="form-group">--}}
                                {{--                                        <label for="account">Account</label>--}}
                                {{--                                        <select name="account" id="account" class="custom-select ">--}}
                                {{--                                            <option value="0">Default</option>--}}
                                {{--                                            <option value="1">New</option>--}}
                                {{--                                            --}}{{-- <option value="2">Search Account</option> --}}
                                {{--                                        </select>--}}
                                {{--                                    </div>--}}
                                {{--                                </div>--}}
                            </div>

                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shippersVATNo">Shipper's V.A.T No.</label>
                                <input type="text" class="form-control form-control-sm "
                                       value="{{ old('shippersVATNo') }}" name="shippersVATNo"
                                       id="shippersVATNo" aria-label="V.A.T Number"
                                       placeholder="Shipper's VAT No">
                                <span id="msg_shippers_vat_no" class="text-danger text-sm"></span>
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
                                <label for="shipFromName">{{-- <i class="icofont-ui-user"></i> --}} Full Name
                                    or {{-- <i class="mdi mdi-city icon-sm"></i> --}}Company Name<span
                                        style="color: red">*</span></label>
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
                                       value="{{ old('shipFromAttentionName') }}"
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
                                <label for="shipFromAddressLineOne">Address Line 1<span
                                        style="color: red">*</span></label>
                                <textarea
                                    class="form-control form-control-sm @error('shipFromAddressLineOne') is-invalid @enderror"
                                    name="shipFromAddressLineOne" id="shipFromAddressLineOne"
                                    aria-label="Ship From Address Line 1"
                                    placeholder="The Ship from street address including name and number">{{ old('shipFromAddressLineOne') }}</textarea>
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
                                   value="{{ old('shipFromEmail') }}"
                                   name="shipFromEmail" id="shipFromEmail" placeholder="Ship From Email">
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
                                <label for="shipFromAddressLineTwo">Address Line 2</label>
                                <textarea
                                    class="form-control form-control-sm @error('shipFromAddressLineTwo') is-invalid @enderror"
                                    value="{{ old('shipFromAddressLineTwo') }}"
                                    name="shipFromAddressLineTwo" id="shipFromAddressLineTwo"
                                    aria-label="Ship From Address Line"
                                    placeholder="Alternative Ship from street address including name and number "></textarea>
                                <span id="msg_ship_from_address_line_two" class="text-danger text-sm"></span>
                                @error('shipFromAddressLineTwo')
                                <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipFromPhoneNumber">Phone Number <span style="color: red">*</span></label>
                                <input type="text"
                                       class="form-control form-control-sm number_input @error('shipFromPhoneNumber') is-invalid @enderror"
                                       value="{{ old('shipFromPhoneNumber') }}"
                                       name="shipFromPhoneNumber" id="shipFromPhoneNumber"
                                       aria-label="Ship From Phone Number"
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
                    <div class="row">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="shipFromCountryOrTerritory">Country or Territory<span
                                                style="color: red">*</span></label>
                                        <br>
                                        <select class="custom-select"
                                                name="shipFromCountryOrTerritory"
                                                id="shipFromCountryOrTerritory">
                                            <option value="" selected disabled></option>
                                            @forelse ($countries as $country)
                                                <option value="{{$country->CountryName}}"
                                                        id="{{  $country->CountryID }}" code="{{ $country->CountCode }}"
                                                        @if(old('shipFromCountryOrTerritory') == $country->CountryName) selected @endif>{{$country->CountryName}}</option>
                                            @empty
                                                <option value="" disabled>No Country Data</option>
                                            @endforelse
                                        </select>
                                        <input type="hidden" name="shipFromCountryCode" id="shipFromCountryCode"
                                               value="{{ old('shipFromCountryCode') }}">
                                        <input type="hidden" name="shipFromCountryId" id="shipFromCountryId"
                                               value="{{ old('shipFromCountryId') }}">
                                        <span id="msg_ship_from_country_territory" class="text-danger text-sm"></span>
                                        @error('shipFromCountryOrTerritory')
                                        <span class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="shipFromProvinceState">Province / State <i style="color: red"
                                                                                               class="d-none"
                                                                                               id="shipFromProvinceStateRequired">*</i></label>
                                        <input type="text"
                                               class="form-control form-control form-control-sm @error('shipFromProvinceState') is-invalid @enderror"
                                               value="{{ old('shipFromProvinceState') }}"
                                               name="shipFromProvinceState" id="shipFromProvinceState"
                                               aria-label="Ship From Province"
                                               placeholder="Ship From Province">
                                        <input type="hidden" name="shipFromProvinceStateID"
                                               value="{{ old('shipFromProvinceStateID') }}"
                                               id="shipFromProvinceStateID">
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
                            <div class="row">
                                {{-- shipFromCity --}}
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="shipFromCity">City <span style="color: red"
                                                                             id="shipFromCityRequired">*</span></label>
                                        <input type="text"
                                               class="form-control form-control-sm @error('shipFromCity') is-invalid @enderror"
                                               value="{{ old('shipFromCity') }}"
                                               name="shipFromCity" id="shipFromCity" aria-label="Ship From City"
                                               placeholder="Ship From City">
                                        <span id="msg_ship_from_city" class="text-danger text-sm"></span>
                                        @error('shipFromCity')
                                        <span class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                {{-- ship from state
                                <div class="col-md-6 d-none" id="shipToStateCol">
                                    <div class="form-group">
                                        <label for="shipFromState">State <span style="color: red" class="d-none" id="shipFromStateRequired">*</span></label>
                                        <select class="form-control form-control-sm" name="shipFromState" id="shipFromState"
                                            aria-label="Ship From State">
                                            <option value="" disabled selected>Select State</option>
                                        </select>
                                        <span id="msg_ship_to_state" class="text-danger text-sm"></span>
                                        @error('shipFromState')
                                            <span class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>--}}
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="shipFromPostalZipCode">Postal/Zip Code <span style="color: red"
                                                                                                 class="d-none"
                                                                                                 id="shipFromPostalZipCodeRequired">*</span></label>
                                        <input type="text"
                                               class="form-control form-control form-control-sm @error('shipFromPostalZipCode') is-invalid @enderror"
                                               value="{{ old('shipFromPostalZipCode') }}"
                                               name="shipFromPostalZipCode" id="shipFromPostalZipCode"
                                               aria-label="Ship From Postal Code"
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
                            <div class="form-group">
                                <label for="receiversAccountNumber">Receivers's UPS Account No.</label>
                                <input type="text" value="{{ old('receiversAccountNumber') }}"
                                       class="form-control form-control-sm @error('receiversAccountNumber') is-invalid @enderror"
                                       name="receiversAccountNumber" id="receiversAccountNumber"
                                       aria-label="Ship From Name"
                                       placeholder="Full name or Company name" autofocus>
                                @error('receiversAccountNumber')
                                <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                <span id="msg_receivers_account_number" class="text-danger text-sm"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="receiversVATNo">Receiver's V.A.T No.</label>
                                <input type="text" class="form-control form-control-sm"
                                       name="receiversVATNo"
                                       value="{{ old('receiversVATNo') }}"
                                       id="receiversVATNo" aria-label="Ship From Phone Number"
                                       placeholder="Receiver's VAT No">
                                <span id="msg_receivers_vat_no" class="text-danger text-sm"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipToName">Full Name / Company Name<span
                                        style="color: red">*</span></label>
                                <input type="text" class="form-control form-control-sm @error('shipToName')
                                    is-invalid @enderror" name="shipToName" id="shipToName"
                                       value="{{ old('shipToName') }}"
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
                                       value="{{ old('shipToAttentionName') }}"
                                       id="shipToAttentionName" aria-label="Ship To Attention Name"
                                       placeholder="Ship To Attention Name">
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
                                <label for="shipToAddressLineOne">Address Line 1<span
                                        style="color: red">*</span></label>
                                <textarea class="form-control form-control-sm @error('shipToAddressLineOne')
                                    is-invalid @enderror" name="shipToAddressLineOne"
                                          id="shipToAddressLineOne" aria-label="Ship From Address Line"
                                          placeholder="The Ship To street address including name and number ">{{ old('shipToAddressLineOne') }}</textarea>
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
                                       value="{{ old('shipToEmail') }}"
                                       id="shipToEmail">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipToAddressLineTwo">Address Line 2</label>
                                <textarea class="form-control form-control-sm" name="shipToAddressLineTwo"
                                          value="{{ old('shipToAddressLineTwo') }}"
                                          id="shipToAddressLineTwo" aria-label="Ship From Address Line"
                                          placeholder="Alternative Ship To street address including name and number "></textarea>
                                <span id="msg_ship_to_address_line_two" class="text-danger text-sm"></span>
                                @error('shipToAddressLineTwo')
                                <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipToPhoneNumber">Phone Number <span style="color: red">*</span></label>
                                <input type="text" class="form-control form-control-sm number_input"
                                       value="{{ old('shipToPhoneNumber') }}"
                                       name="shipToPhoneNumber" id="shipToPhoneNumber"
                                       aria-label="Ship From Phone Number"
                                       placeholder="Ship To Phone Number">
                                <span id="msg_ship_to_phone" class="text-danger text-sm"></span>
                                @error('shipToPhoneNumber')
                                <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- <div class="col-md-6 d-none" id="shipToZipCodeCol">
                            <div class="form-group">
                                <label for="shipToZipCode">Zip Code <span style="color: red">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="shipToZipCode" id="shipToZipCode"
                                       value="{{ old('shipToZipCode') }}"
                                       aria-label="Ship To Zip Code" placeholder="Ship To Zip Code">
                                <span id="msg_ship_to_zip_code" class="text-danger text-sm"></span>
                                @error('shipToZipCode')
                                <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div> --}}
                    </div>
                    <div class="row">
                        <div class="col-md-6 ">
                            <div class="row">
                                <div class="col-md-6">
                                    <div id="shipToCountryOrTerritoryCol">
                                        <div class="form-group">
                                            <label for="shipToCountryOrTerritory">Country or Territory<span
                                                    style="color: red">*</span></label>
                                            <select class="custom-select form-control-sm"
                                                    name="shipToCountryOrTerritory"
                                                    id="shipToCountryOrTerritory"
                                                    aria-label="Ship From Country or Territory">
                                                <option value="" selected disabled>Select Country or Territory</option>
                                                @forelse ($countries as $country)
                                                    <option value="{{$country->CountryName}}"
                                                            id="{{$country->CountryID }}"
                                                            code="{{$country->CountCode }}"
                                                            @if(old('shipToCountryOrTerritory') == $country->CountryName) selected @endif>{{$country->CountryName}}</option>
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
                                <div class="col-md-6" id="shipToProvinceStateCol">
                                    <div class="form-group">
                                        <label for="shipToProvinceState">Province / State <span style="color: red"
                                                                                                class="d-none"
                                                                                                id="shipToProvinceStateRequired">*</span></label>
                                        <input type="text" class="form-control form-control-sm"
                                               value="{{ old('shipToProvinceState') }}"
                                               name="shipToProvinceState" id="shipToProvinceState"
                                               placeholder="Province/State">
                                        <input type="hidden" name="shipToProvinceStateID"
                                               value="{{ old('shipFromID') }}" id="shipToProvinceStateID">
                                        <input type="hidden" name="shipToProvinceStateCode"
                                               value="{{ old('shipFromCode') }}" id="shipToProvinceStateCode">
                                        {{-- <select class="form-control form-control-sm" name="shipToProvinceState" id="shipToProvinceState"
                                            aria-label="Ship To City">
                                            <option value="" disabled selected>Select Province</option>
                                        </select>
                                        <span id="msg_ship_to_province" class="text-danger text-sm"></span>
                                        @error('shipToProvinceState')
                                            <span class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror --}}
                                        <span id="msg_ship_to_state_province" class="text-danger text-sm"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                {{-- shipToCity --}}
                                <div class="col-md-6">
                                    <div id="shipToCityCol">
                                        <div class="form-group">
                                            <label for="shipToCity">City <span style="color: red"
                                                                               id="shipToCityRequired">*</span></label>
                                            <input type="text" class="form-control form-control-sm" name="shipToCity"
                                                   id="shipToCity"
                                                   value="{{ old('shipToCity') }}"
                                                   aria-label="Ship To City" placeholder="Ship To City">
                                            <span id="msg_ship_to_city" class="text-danger text-sm"></span>
                                            @error('shipToCity')
                                            <span class="invalid-feedback">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                {{-- ship to state
                                <div class="col-md-6 d-none" id="shipToStateCol">
                                    <div class="form-group">
                                        <label for="shipToState">State <span style="color: red">*</span></label>
                                        <select class="form-control form-control-sm" name="shipToState" id="shipToState"
                                            aria-label="Ship To State">
                                            <option value="" disabled selected>Select State</option>
                                        </select>
                                        <span id="msg_ship_to_state" class="text-danger text-sm"></span>
                                        @error('shipToState')
                                            <span class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>--}}
                                {{-- ship to postal code --}}
                                <div class="col-md-6" id="shipToPostalZipCodeCol">
                                    <div class="form-group">
                                        <label for="shipToPostalZipCode">Postal/Zip Code <span style="color: red"
                                                                                               class="d-none"
                                                                                               id="shipToPostalZipCodeRequired">*</span></label>
                                        <input type="text" class="form-control form-control-sm"
                                               name="shipToPostalZipCode"
                                               value="{{ old('shipToPostalZipCode') }}"
                                               id="shipToPostalZipCode" aria-label="Ship To Postal/Zip Code"
                                               placeholder="Ship To Postal/Zip Code">
                                        <span id="msg_ship_to_postal_code" class="text-danger text-sm"></span>
                                        @error('shipToPostalZipCode')
                                        <span class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                {{-- ship to zipcode
                                <div class="col-md-6 d-none" id="shipToZipCodeCol">
                                    <div class="form-group">
                                        <label for="shipToZipCode">Zip Code <span style="color: red">*</span></label>
                                        <input type="text" class="form-control form-control-sm" name="shipToZipCode"
                                            id="shipToZipCode" aria-label="Ship To Zip Code"
                                            placeholder="Ship To Postal Code">
                                        <span id="msg_ship_to_postal_code" class="text-danger text-sm"></span>
                                        @error('shipToZipCode')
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
                <div id="step-3" class="tab-pane" role="tabpanel" aria-labelledby="step-3">
                    <div class="row ">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="descriptionOfGoods">Description of goods <span class="text-danger">*</span></label>
                                <textarea name="descriptonOfGoods" id="descriptonOfGoods"
                                          class="form-control form-control-sm @error('descriptionOfGoods') is-invalid @enderror ">{{ old('descriptonOfGoods') }}</textarea>
                                @error('descriptionOfGoods')
                                <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- declared value for carriage --}}
                        <div class="col-md-6">
                            <div class="form-group row">
                                <div class="col-md-6"><label for="">Declared Value <span style="color: red">*</span><i
                                            data-toggle="tooltip" title="" class="icofont-info-circle"
                                            data-original-title="Declared Value of Carriage"></i></label>
                                    <input type="text" name="declaredValueForCarriage"
                                           class="form-control form-control-sm @error('declaredValueForCarriage')  is-invalid @enderror number_input num_input"
                                           value="{{ old('declaredValueForCarriage') }}"
                                           id="declaredValueForCarriage" placeholder="Declared Value for carriage">
                                    <span id="msg_declared_value_for_carriage" class="text-danger text-sm"></span>
                                    @error('declaredValueForCarriage')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror</div>
                                <div class="col-md-6">
                                    <label for="declaredValueForCarriageCurr">Currency</label>
                                    <select name="declaredValueForCarriageCurr" id="declaredValueForCarriageCurr"
                                            class="form-control form-control-sm @error('declaredValueForCarriageCurr') is-invalid @enderror">
                                        <option value="KES" selected>KSH</option>
                                        <option value="USD" disabled>USD</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        {{-- package type --}}
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-8">
                                    <label for="packageType">Package Type<span style="color: red">*</span></label>
                                    <select
                                        class="custom-select form-control-sm @error('packageType') is-invalid @enderror"
                                        name="packageType" id="packageType">
                                        <option value="02" selected>My Packaging</option>
                                        <option value="01" @if(old('packageType') == "01") selected @endif>UPS Express
                                            Envelope
                                        </option>
                                        <option value="21" disabled>UPS Express Box</option>
                                    </select>
                                    <span id="msg_package_type" class="text-danger text-sm"></span>
                                    @error('packageType')
                                    <span class="invalid-feedback">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="packageQuantity">Quantity</label>
                                    <input type="text" name="packageQuantity" id="packageQuantity" min="1" value="1"
                                           class="form-control form-control-sm text-right number_input">
                                    <span id="msg_package_quantity" class="text-danger text-sm"></span>

                                </div>
                            </div>

                        </div>
                        <div class="col-md-6 col">
                            <div class="form-group row">
                                <label for="insuranceCheckBox" class="form-label control-label col-md-6 col">Insurance
                                    Required</label>
                                <div class="col-md-6 col">
                                    <input type="checkbox" name="insuranceCheckBox" id="insuranceCheckBox"
                                           class="form-check-input control-md">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        {{-- package dimension --}}
                        <div class="col-md-6" id="package_dimension">
                            <label for="packageDimension">Package Dimention </label>
                            <div class="row">
                                <div class="col-md-3">
                                    <label for="length">Length</label>
                                    <input type="text"
                                           class="form-control form-control-sm number_input  @error('packageLength') is-invalid @enderror num_input"
                                           placeholder="Length"
                                           name="packageLength" id="packageLength" value="{{old('packageLength')}}">
                                    <span id="msg_package_length" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-3">
                                    <label for="width">Width</label>
                                    <input type="text"
                                           class="form-control form-control-sm number_input  @error('packageWidth') is-invalid @enderror num_input"
                                           placeholder="Width" value="{{old('packageWidth')}}"
                                           name="packageWidth" id="packageWidth">
                                    <span id="msg_package_width" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-3">
                                    <label for="height">Height</label>
                                    <input type="text"
                                           class="form-control form-control-sm number_input  @error('packageHeight') is-invalid @enderror num_input"
                                           placeholder="Height"
                                           name="packageHeight" id="packageHeight" value="{{old('packageHeight')}}">
                                    <span id="msg_package_height" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-3">
                                    <label for="height">UOM <i class="icofont-info-circle" data-toggle="tooltip"
                                                               title="Length Unit Of Measure"></i></label>
                                    <select name="uomDimension" id="uomDimension"
                                            class="form-control form-control-sm @error('uomDimension') is-invalid @enderror">
                                        <option value="CM" selected>CM</option>
                                        <option value="M" disabled>M</option>
                                    </select>
                                    <span id="msg_package_height" class="text-danger text-sm"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="">
                                <div class="form-group row">
                                    <div class="col-md-3">Document Type</div>
                                    <div class="col-md-9">
                                        <select
                                            class="form-control form-control-sm @error('documentType') is-invalid @enderror"
                                            name="documentType" id="documentType">
                                            <option value="ExpSaverL">Letter</option>
                                            <option value="ExpSaverD">Document</option>
                                            <option value="ExpSaver">Non - Document</option>
                                            <option value="ExpSaver">Local</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="">
                                <div class="form-group row">
                                    <div class="col-md-3">
                                        <label for="paymentTerms">Payment Terms</label></div>
                                    <div class="col-md-9">
                                        <select
                                            class="form-control form-control-sm @error('paymentTerms') is-invalid @enderror"
                                            name="paymentTerms" id="paymentTerms">
                                            <option value="P/P">Freight Prepaid</option>
                                            <option value="F/C">Freight Collect</option>
                                            <option value="F/D">Free Domicile</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        {{-- package weight --}}
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-9">
                                    <label for="packageWeight">Package Weight </label>
                                    <input type="number" min="0.5" value="0.5"
                                           class="form-control form-control-sm  text-right"
                                           value="{{ old('packageWeight') }}"
                                           placeholder="Package Weight"
                                           name="packageWeight" id="packageWeight">
                                    <span id="msg_package_weight" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-3">
                                    <label for="uonWeight">UOM <i class="icofont-info-circle" data-toggle="tooltip"
                                                                  title="Weight Unit Of Measure"></i></label>
                                    <select name="uomWeight" id="uomWeight" class="form-control form-control-sm">
                                        <option value="KG" selected>KG</option>
                                        <option value="T" disabled>Tonnes</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        {{-- reference 1 --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="referenceOne">Reference #1</label>
                                <input type="text" name="referenceOne" value="{{ old('referenceOne') }}"
                                       class="form-control form-control-sm" id="referenceOne"
                                       placeholder="Reference #1">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        {{-- volumetric weight --}}
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="volumetricWeight">Volumetric Weight</label>
                                <input type="text" readonly="readonly" name="volumetricWeight" id="volumetricWeight"
                                       class="form-control form-control-sm @error('volumetricWeight') is-invalid @enderror">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="chargeableWeight">Chargeable Weight</label>
                                <input type="text" readonly="readonly" name="chargeableWeight" id="chargeableWeight"
                                       class="form-control form-control-sm num_input @error('chargeableWeight') is-invalid @enderror">
                            </div>
                        </div>
                        {{-- reference 2 --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="referenceTwo">Reference #2</label>
                                <input type="text" name="referenceTwo" value="{{ old('referenceTwo') }}"
                                       class="form-control form-control-sm " id="referenceTwo"
                                       placeholder="Reference #2">
                            </div>
                        </div>
                    </div>
                </div>
                <div id="step-4" class="tab-pane" role="tabpanel" aria-labelledby="step-4">
                    {{-- outer row --}}
                    <div class="row">
                        {{-- left column  --}}
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="accountNo" class="control-label col-md-4">Account No.</label>
                                <div class="col-md-8">
                                    <input type="text" name="accountNo" id="accountNo"
                                           class="form-control form-control-sm" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="paymentTermsDisp" class="control-label col-md-4">Payment Terms</label>
                                <div class="col-md-8">
                                    <input type="text" name="paymentTermsDisp" id="paymentTermsDisp"
                                           class="form-control form-control-sm" readonly>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="countryOfDestination" class="col-md-4 control-label">Destination
                                    Country</label>
                                <div class="col-md-8">
                                    <input type="text" name="countryOfDestination" id="countryOfDestination"
                                           class="form-control form-control-sm" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="shipmentType" class="col-md-4 cotrol-label">Shipment Type</label>
                                <div class="col-md-8">
                                    <input type="text" name="shipmentType" id="shipmentType"
                                           class="form-control form-control-sm" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="chgWeight" class="control-label col-md-4">Chg. Weight</label>
                                <div class="col-md-8">
                                    <input type="text" name="chgWeightDisp" id="chgWeightDisp"
                                           class="form-control form-control-sm num_input" readonly='true'>
                                    <input type="hidden" name="chgWeightVal" id="chgWeightVal" class="">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="insurance" class="col-md-4">Insurance</label>
                                <div class="col-md-8">
                                    <input type="text" name="insurance" id="insurance"
                                           class="form-control form-control-sm num_input" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="paymentMethod" class="control-label col-md-4">Payment Method</label>
                                <div class="col-md-8">
                                    <select name="paymentMethod" id="paymentMethod"
                                            class="form-control form-control-sm @error('paymentMethod') is-invalid @enderror">
                                        <option value="Account" selected>Account</option>
                                        <option value="Cash">Cash</option>
                                        <option value="M-Pesa">M-Pesa</option>
                                        <option value="Card">Card</option>
                                    </select>
                                    @error('paymentMethod')
                                    <span class="invalid-feedback">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="transactionID" class="control-label col-md-4">Transaction ID</label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control form-control-sm" name="transactionID"
                                           id="transactionID" required>
                                </div>
                            </div>
                        </div>
                        {{-- /end of left column --}}
                        {{-- right column --}}
                        <div class="col-md-6">
                            {{-- <h3 class="text-center border-bottom">Payment Summary</h3> --}}
                            <div class="form-group row justify-content-center">
                                <label for="currency" class="col-label col-md-3">Currency</label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control form-control-sm text-right" name="currency"
                                           id="currency" readonly>
                                </div>
                            </div>
                            <div class="form-group row justify-content-center">
                                <label for="paymentZone" class="col-label col-md-3">Zone</label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control form-control-sm text-right" name="paymentZone"
                                           id="paymentZone" readonly>
                                </div>
                            </div>
                            <div class="form-group row justify-content-center">
                                <label for="freight" class="col-label col-md-3">Freight</label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control form-control-sm num_input" name="freight"
                                           id="freight" readonly>
                                </div>
                            </div>
                            <div class="form-group row justify-content-center">
                                <label for="fsc" class="col-label col-md-3">FSC</label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control form-control-sm num_input" name="fsc"
                                           id="fsc" readonly>
                                </div>
                            </div>
                            <div class="form-group row justify-content-center">
                                <label for="insuranceDisp" class="col-label col-md-3">Insurance</label>
                                <div class="col-md-8 ">
                                    <input type="text" class="form-control form-control-sm num_input text-right"
                                           name="insuranceDisp" id="insuranceDisp" value="{{old('insuranceDisp')}}" readonly>
                                </div>
                            </div>
                            {{--                            <hr class="">--}}
                            <div class="form-group row justify-content-center">
                                <label for="subTotal" class="col-label col-md-3">Sub Total</label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control form-control-sm number_input num_input"
                                           name="subTotal" id="subTotal" readonly>
                                </div>
                            </div>
                            <div class="form-group row justify-content-center">
                                <label for="vat" class="col-label col-md-3">VAT <i class="icofont-info-circle"
                                                                                   data-toggle="tooltip"
                                                                                   title="Value Added Tax"></i></label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control form-control-sm number_input num_input"
                                           name="vat" id="vat" readonly>
                                </div>
                            </div>
                            {{--                            <hr class="">--}}
                            <div class="form-group row justify-content-center">
                                <label for="totalPayable" class="col-label col-md-3">TOTAL PAYABLE</label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control form-control-sm number_input num_input"
                                           name="totalPayable" id="totalPayable" readonly>
                                    <button type="submit"
                                            class="btn btn-outline-success btn-sm shadow float-right mt-3"
                                            id="create_shipment_btn">
                                        <i class="icofont-truck-loaded"></i> Create Shipment
                                    </button>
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
    {{-- <link href="{{ asset('css/smart_wizard.min.css') }}" rel="stylesheet"> --}}
    {{-- <link href="{{ asset('css/smart_wizard_theme_arrows.min.css') }}" rel="stylesheet"> --}}
    {{-- <style>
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

    </style> --}}
    <style>
        .num_input {
            text-align: right;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/smartwizard@5/dist/css/smart_wizard_all.min.css" rel="stylesheet"
          type="text/css"/>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
@endsection
@section('scripts')
    <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    {{--    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>--}}
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    {{-- <script type="text/javascript" src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/jquery.smartWizard.min.js"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/smartwizard@5/dist/js/jquery.smartWizard.min.js"
            type="text/javascript"></script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/js-cookie@3.0.1/dist/js.cookie.min.js"></script> --}}
    {{-- <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script> --}}

    <script src="{{ asset('js/shipment/jquery.number.min.js') }}"></script>
    <script language="javascript">
        $(document).ready(function () {
            /*Number input formatter*/
            document.querySelector('.number_input').addEventListener('focus', function (evt) {
                evt.target.select();
                if ('ontouchstart' in window) {
                    setTimeout(function () {
                        evt.target.setSelectionRange(0, 9999);
                    }, 1);
                }
            }, true);
            $('.num_input').number(true, 2);

            /*Finish Button*/
            let btnFinish = $('<button></button>').text('Save').addClass('btn btn-info').on('click', function (e) {
                e.preventDefault();
                console.log($('form').serializeArray());
            });
            /*Complete Button*/
            let btnComplete = $('<button></button>').text('Complete').addClass('btn btn-danger').on('click', function (e) {
                e.preventDefault();
                $('form').submit();
            });
            /*Toggle finish and complete buttons*/
            btnFinish.hide();
            btnComplete.hide();
            /*Prevent enter key press on the form */
            $(window).keydown(function (event) {
                if (event.keyCode == 13) {
                    event.preventDefault();
                    return false;
                }
            });

            /* smartwiz initialization */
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
                enableURLhash: false,
                /* Enable selection of the step based on url hash*/
                transition: {
                    animation: 'slide-swing',
                    /* Effect on navigation, none/fade/slide-horizontal/slide-vertical/slide-swing*/
                    speed: '600',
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
                        btnFinish,
                        btnComplete
                    ] /* Extra buttons to show on toolbar, array of jQuery input/buttons elements*/
                },
                anchorSettings: {
                    anchorClickable: true,
                    /* Enable/Disable anchor navigation*/
                    enableAllAnchors: true,
                    /* Activates all anchors clickable all times*/
                    markDoneStep: true,
                    /* Add done state on navigation*/
                    markAllPreviousStepsAsDone: true,
                    /* When a step selected by url hash, all previous steps are marked done*/
                    removeDoneStepOnNavigateBack: true,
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
                goToStep: function (stepNum) {
                    this._showStep(stepNum);
                }
            });


            /* Initialize the leaveStep event*/
            $("#smartwizard").on("leaveStep", function (e, anchorObject, currentStepIndex, nextStepIndex, stepDirection) {
                if (((currentStepIndex == 0 && stepDirection === 'forward'))) {
                    let validStepOne = validateStepOne();
                    if (!validStepOne) {
                        return false;
                    }
                }
                if (((currentStepIndex == 1 && stepDirection === 'forward'))) {
                    let validStepTwo = validateStepTwo();
                    if (!validStepTwo) {
                        return false;
                    }
                }

                if (currentStepIndex == 2 && stepDirection === 'forward') {
                    let validStepThree = validateStepThree();
                    let process_contract = processContract();
                    if (!validStepThree && process_contract) {
                        toggleCompleteBtn(false);
                        return false;
                    }else{
                        toggleCompleteBtn(true);
                    }
                }
                /*Show the loader*/
                $('#smartwizard').smartWizard("loader", "show");
                return true;
            });

            function toggleCompleteBtn(check){
                if (check){
                    btnComplete.show();
                }else{
                    btnComplete.hide();
                }
            }

            function processContract() {
                let status = true;
                /* Get Scm rates and charges*/
                let data = {
                    'ClientCode': $('#shippersAccountNumber').val(),
                    'OriginCountry': $('#shipFromCountryCode').val(),
                    'DestCountryCode': $('#shipToCountryCode').val(),
                    'ServiceClass': $('#documentType').val(),
                    'ServiceType': 'Export',
                    'WeightinKG': $('#chargeableWeight').val(),
                    'DeclaredValue': $('#declaredValueForCarriage').val(),
                    'DeclaredValueCurr': $('#declaredValueForCarriageCurr').val(),
                    'ChargeType': 'Revenue',
                    'FreightType': 'Prepaid',
                };
                $.ajax({
                    url: '{{ route('shipment.getUpsContracts') }}',
                    type: 'get',
                    async: false,
                    data: data,
                    dataType: 'json',
                    success: function (response) {
                        if (response[0].Status === 'Failed') {
                            status = false;
                            swal({
                                title: response[0].Status,
                                text: response[0].Status_Remark,
                                icon: "warning",
                                button: "Okay",
                                dangerMode: true,
                            });
                        } else {
                            console.log(response[0]);
                            $('#paymentZone').val(response[0].Zone);

                            $('#freight').val(response[0].Freight);
                            $('#fsc').val(response[0].FSC_Amt);
                            let inc = $('#insuranceCheckBox').is(':checked');
                            console.log(inc);
                            if (inc){
                                $('#insuranceDisp').val(response[0].InS_Amt);
                                $('#insurance').val(response[0].InS_Amt);
                            }else {
                                $('#insuranceDisp').val(0.00);
                                $('#insurance').val(0.00);
                            }

                            $('#vat').val(response[0].VAT_Amt);
                            let sub_total = parseFloat(response[0].Freight) + parseFloat(response[0].FSC_Amt) + parseFloat($('#insuranceDisp').val());
                            $('#subTotal').val(sub_total);
                            let total_payable = parseFloat(response[0].VAT_Amt) + sub_total;
                            $('#totalPayable').val(total_payable);

                            $('#paymentTermsDisp').val($('#paymentTerms option:selected').text());
                            $('#accountNo').val($('#shippersAccountNumber').val());
                            $('#countryOfDestination').val($('#shipToCountryOrTerritory').val());
                            $('#shipmentType').val($('#packageType option:selected').text());
                        }
                    }
                });
                return status;
            }

            /* Initialize the showStep event*/
            $("#smartwizard").on("showStep", function (e, anchorObject, stepIndex, stepDirection) {
                /* hide the loader*/
                $('#smartwizard').smartWizard("loader", "hide");
            });

            /*Validate step one*/
            function validateStepOne(step = null) {
                /*Variable declaration*/
                let validation = true;
                let shipFromNameVal = $('#shipFromName');
                let shipFromAddressLineOneVal = $('#shipFromAddressLineOne');
                /* let shipFromCountryOrTerritoryVal = $('#shipFromCountryOrTerritory option:selected');*/
                let shipFromCityVal = $('#shipFromCity');
                let shipFromProvinceStateVal = $('#shipFromProvinceState');
                let shipFromPostalZipCodeVal = $('#shipFromPostalZipCode');
                let shipFromPhoneNumberVal = $('#shipFromPhoneNumber');
                /*Ship from country or territory validation*/
                if ($('#shipFromCountryOrTerritory option:selected').val().length <= 0) {
                    validation = false;
                    $('#shipFromCountryOrTerritory').addClass('is-invalid');
                    /*$('#msg_ship_from_country_territory').text('This Field is Required.'); */
                } else {
                    /*validation = true;*/
                    $('#shipFromCountryOrTerritory').removeClass('is-invalid');
                    /*$('#msg_ship_from_country_territory').text('');*/
                }

                /*/*Ship FromName validation*/
                if (shipFromNameVal.val() == '') {
                    validation = false;
                    shipFromNameVal.addClass('is-invalid');
                    /*$('#msg_ship_from_name').text('This Field is Required.');*/
                } else {
                    /*validation = true;*/
                    shipFromNameVal.removeClass('is-invalid');
                    /*$('#msg_ship_from_name').text('');*/
                }

                /*Ship from AddressLine1 validation*/
                if (shipFromAddressLineOneVal.val() == '') {
                    validation = false;
                    shipFromAddressLineOneVal.addClass('is-invalid');
                    /*$('#msg_ship_from_address_line_one').text('This Field is Required.');*/
                } else {
                    shipFromAddressLineOneVal.removeClass('is-invalid');
                    /*validation = true;
                    $('#msg_ship_from_address_line_one').text('');*/
                }

                /*Ship from city validation*/
                if (shipFromCityVal.val() == '') {
                    validation = false;
                    shipFromCityVal.addClass('is-invalid');
                    /*$('#msg_ship_from_city').text('This Field is Required.');*/
                } else {
                    /*validation = true;*/
                    shipFromCityVal.removeClass('is-invalid');
                    /*$('#msg_ship_from_city').text('');*/
                }
                /*Ship from province/state validation*/
                let attr = shipFromProvinceStateVal.attr('required');
                if (shipFromProvinceStateVal.val() == '' && (typeof (attr) !== 'undefined' && attr !== false)) {
                    validation = false;
                    shipFromProvinceStateVal.addClass('is-invalid');
                    /* $('#msg_ship_from_state_province').text('This Field is Required.');*/
                } else {
                    /*validation = true;*/
                    shipFromProvinceStateVal.removeClass('is-invalid');
                    /*$('#msg_ship_from_state_province').text('');*/
                }

                /*Ship from postal or state code validation*/
                let attrCode = shipFromPostalZipCodeVal.attr('required');
                if (shipFromPostalZipCodeVal.val() == '' && (typeof (attrCode) !== 'undefined' && attrCode !== false)) {
                    validation = false;
                    shipFromPostalZipCodeVal.addClass('is-invalid');
                    /*$('#msg_ship_from_postal_code').text('This Field is Required.');*/
                } else {
                    shipFromPostalZipCodeVal.removeClass('is-invalid');
                    /*validation = true;*/
                    /*$('#msg_ship_from_postal_code').text('');*/
                }
                /*Ship from phoneno validation*/
                if (shipFromPhoneNumberVal.val() == '') {
                    validation = false;
                    shipFromPhoneNumberVal.addClass('is-invalid');
                    /* $('#msg_ship_from_phone').text('This Field is Required.');*/
                } else {
                    shipFromPhoneNumberVal.removeClass('is-invalid');
                    /*validation = true;*/
                    /*$('#msg_ship_from_phone').text('');*/
                }

                return validation;
            }

            /*Validate step two */
            function validateStepTwo(step = null) {
                /*Variable declaration*/
                let validation = true;
                let shipToNameVal = $('#shipToName');
                let shipToAddressLineOneVal = $('#shipToAddressLineOne');
                /*let shipToCountryOrTerritoryVal = $('#shipToCountryOrTerritory option:selected');*/
                let shipToCityVal = $('#shipToCity');
                let shipToProvinceStateVal = $('#shipToProvinceState');
                let shipToPostalZipCodeVal = $('#shipToPostalZipCode');
                let shipToPhoneNumberVal = $('#shipToPhoneNumber');

                /*Ship ToName validation*/
                if (shipToNameVal.val() == '') {
                    validation = false;
                    shipToNameVal.addClass('is-invalid');
                    /*$('#msg_ship_to_name').text('This Field is Required.');*/
                } else {

                    shipToNameVal.removeClass('is-invalid');
                    /*validation = true;$('#msg_ship_to_name').text('');*/
                }

                /*Ship To AddressLine1 validation*/
                if (shipToAddressLineOneVal.val() == '') {
                    validation = false;
                    shipToAddressLineOneVal.addClass('is-invalid');
                    /*$('#msg_ship_to_address_line_one').text('This Field is Required.');*/
                } else {

                    shipToAddressLineOneVal.removeClass('is-invalid');
                    /*validation = true;$('#msg_ship_to_address_line_one').text('');*/
                }

                /*Ship To country or territory validation*/
                if ($('#shipToCountryOrTerritory option:selected').val().length == 0) {
                    validation = false;
                    $('#shipToCountryOrTerritory').addClass('is-invalid');
                    /*$('#msg_ship_to_country_territory').text('This Field is Required.');*/
                } else {

                    $('#shipToCountryOrTerritory').removeClass('is-invalid');
                    /*validation = true;$('#msg_ship_to_country_territory').text('');*/
                }

                /*Ship To city validation*/
                if (shipToCityVal.val() == '') {
                    validation = false;
                    shipToCityVal.addClass('is-invalid');
                    /*$('#msg_ship_to_city').text('This Field is Required.');*/
                } else {

                    shipToCityVal.removeClass('is-invalid');
                    /* validation = true;$('#msg_ship_to_city').text('');*/
                }
                /*Ship To province/state validation*/
                let attr = shipToProvinceStateVal.attr('required');
                if (shipToProvinceStateVal.val() == '' && (typeof (attr) !== 'undefined' && attr !== false)) {
                    validation = false;
                    shipToProvinceStateVal.addClass('is-invalid');
                    /*$('#msg_ship_to_state_province').text('This Field is Required.');*/
                } else {

                    shipToProvinceStateVal.removeClass('is-invalid');
                    /*validation = true;$('#msg_ship_to_state_province').text('');*/
                }

                /*Ship To postal or state code validation*/
                let attrCode = shipToPostalZipCodeVal.attr('required');
                if (shipToPostalZipCodeVal.val() == '' && (typeof (attr) !== 'undefined' && attrCode !== false)) {
                    validation = false;
                    shipToPostalZipCodeVal.addClass('is-invalid');
                    /*$('#msg_ship_to_postal_code').text('This Field is Required.');*/
                } else {

                    shipToPostalZipCodeVal.removeClass('is-invalid');
                    /*validation = true;$('#msg_ship_to_postal_code').text('');*/
                }
                /*Ship to phoneno validation*/
                if (shipToPhoneNumberVal.val() == '') {
                    validation = false;
                    shipToPhoneNumberVal.addClass('is-invalid');
                    /*$('#msg_ship_to_phone').text('This Field is Required.');*/
                } else {

                    shipToPhoneNumberVal.removeClass('is-invalid');
                    /*validation = true;$('#msg_ship_to_phone').text('');*/
                }

                return validation;
            }

            /*validate step three*/
            function validateStepThree(step = null) {
                let validation = false;
                let packageTypeVal = $('#packageType option:selected');
                let packageWeightVal = $('#packageWeight');
                let declaredValueForCarriageVal = $('#declaredValueForCarriage');
                let descriptionOfGoods = $('#descriptonOfGoods');
                let documentType = $('#documentType');
                let paymentTerms = $('#paymentTerms');

                /* Payment Terms */
                if (paymentTerms.val().length == 0) {
                    validation = false;
                    paymentTerms.addClass('is-invalid');
                    /*$('#msg_package_type').text('This Field is Required.');*/
                } else {
                    validation = true;
                    paymentTerms.removeClass('is-invalid');
                    /*$('#msg_package_type').text('');*/
                }
                /* Document type*/
                if (documentType.val().length == 0) {
                    validation = false;
                    documentType.addClass('is-invalid');
                    /*$('#msg_package_type').text('This Field is Required.');*/
                } else {
                    validation = true;
                    documentType.removeClass('is-invalid');
                    /*$('#msg_package_type').text('');*/
                }

                /* description of goods validation*/
                if (descriptionOfGoods.val().length == 0) {
                    validation = false;
                    descriptionOfGoods.addClass('is-invalid');
                    /*$('#msg_package_type').text('This Field is Required.');*/
                } else {
                    validation = true;
                    descriptionOfGoods.removeClass('is-invalid');
                    /*$('#msg_package_type').text('');*/
                }
                /*Ship packageType validation*/
                if (packageTypeVal.val().length == 0) {
                    validation = false;
                    packageTypeVal.addClass('is-invalid');
                    /*$('#msg_package_type').text('This Field is Required.');*/
                } else {
                    validation = true;
                    packageTypeVal.removeClass('is-invalid');
                    /*$('#msg_package_type').text('');*/
                }

                /*Ship packageWeight validation
                if (packageWeightVal.val() == '') {
                    validation = false;
                    packageWeightVal.addClass('is-invalid');*/
                /*$('#msg_package_weight').text('This Field is Required.');
            }else{
                validation = true;
                packageWeightVal.removeClass('is-invalid');*/
                /*$('#msg_package_weight').text('');
            }*/
                /*Ship declared value of return validation*/
                if (declaredValueForCarriageVal.val() == '') {
                    validation = false;
                    declaredValueForCarriageVal.addClass('is-invalid');
                    /*$('#msg_declared_value_for_carriage').text('This Field is Required.');*/
                } else {
                    validation = true;
                    declaredValueForCarriageVal.removeClass('is-invalid');
                    /*$('#msg_declared_value_for_carriage').text('');*/
                }

                return validation;
            }

            /*Calculate Volumetric Weight*/
            let pkg_weight = 0;
            function volumetricWeight(l, w, h) {
                let vw = (l * w * h) / 5000;
                /*chargeale weight */
                pkg_weight = $('#packageWeight').val();
                let chargeable_weight = '';

                if (pkg_weight > vw) {
                    chargeable_weight = pkg_weight;
                } else {
                    chargeable_weight = vw;
                }

                $('#chargeableWeight').val(chargeable_weight);
                $('#chgWeightDisp').val(chargeable_weight);
                $('#volumetricWeight').val(vw);

                return true;
            }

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

            volumetricWeight(height, width, length);


            /* Initialize the step Content event*/
            $("#smartwizard").on("stepContent", function (e, anchorObject, stepIndex, stepDirection) {
            });

            /*Init country codes for required states and or provinces*/
            let requiredStateProvinceArray = ['CA', 'US', 'IN'];
            let shipFromCountryCode = '';
            /*ShipFrom Country on Change event*/
            $('#shipFromCountryOrTerritory').on('change', function () {
                shipFromCountryCode = $('#shipFromCountryOrTerritory option:selected').attr('code');
                let id = $('#shipFromCountryOrTerritory option:selected').attr('id');
                /*Update code and id value*/
                $('#shipFromCountryCode').val(shipFromCountryCode);
                $('#shipFromCountryId').val(id);
                /*Clear the province and postal Code*/
                $('#shipFromProvinceState').val('');
                $('#shipFromProvinceStateID').val('');
                $('#shipFromPostalZipCode').val('');

                if (jQuery.inArray(shipFromCountryCode, requiredStateProvinceArray) >= 0) {
                    /*show the required asteric on province/Status*/
                    toggleStateProvince($('#shipFromProvinceStateRequired'), $('#shipFromProvinceState'));
                    toggleStateProvince($('#shipFromPostalZipCodeRequired'), $('#shipFromPostalZipCode'));
                    console.info('Postal code required.');
                } else {
                    console.info('Postal Code Not Required.');
                    $('#shipFromProvinceStateRequired').addClass('d-none');
                    $('#shipFromPostalZipCodeRequired').addClass('d-none');
                    $('#shipFromProvinceState').removeAttr('required');
                    $('#shipFromPostalZipCode').removeAttr('required');
                }
            });

            /*ShipTo Country on Change event*/
            let shipToCountryCode = '';
            $('#shipToCountryOrTerritory').on('change', function () {
                shipToCountryCode = $('#shipToCountryOrTerritory option:selected').attr('code');
                let id = $('#shipToCountryOrTerritory option:selected').attr('id');

                $('#shipToCountryID').val(id);
                $('#shipToCountryCode').val(shipToCountryCode);

                /*Clear the province and postal Code*/
                $('#shipFromProvinceState').val('');
                $('#shipFromProvinceStateID').val('');
                $('#shipFromPostalZipCode').val('');

                if (jQuery.inArray(shipToCountryCode, requiredStateProvinceArray) >= 0) {
                    /*show the required asteric on province/Status*/
                    toggleStateProvince($('#shipToProvinceStateRequired'), $('#shipToProvinceState'));
                    toggleStateProvince($('#shipToPostalZipCodeRequired'), $('#shipToPostalZipCode'));
                } else {
                    $('#shipToProvinceStateRequired').addClass('d-none');
                    $('#shipToPostalZipCodeRequired').addClass('d-none');
                    $('#shipToProvinceState').removeAttr('required');
                    $('#shipToPostalZipCode').removeAttr('required');
                }
            });

            /*find ship from cities in that county (CA, IN, US) and procinces*/
            $("#shipFromProvinceState").autocomplete({
                source: function (request, response) {
                    return $.get("/get-province-state", {
                        'country_code': shipFromCountryCode, /*Country code*/
                        'query': request.term,
                        "_token": "{{ csrf_token() }}",
                    }, function (data) {
                        response(data);
                    });
                },
                select: function (event, ui) {
                    /* Set selection*/
                    $('#shipFromProvinceState').val(ui.item.label); /* display the selected text*/
                    $('#shipFromProvinceStateID').val(ui.item.value);
                    $('#shipFromProvinceStateCode').val(ui.item.code);
                    return false;
                },
                focus: function (event, ui) {
                    $('#shipFromProvinceState').val(ui.item.label); /* display the selected text*/
                    $('#shipFromProvinceStateID').val(ui.item.value);
                    $('#shipFromProvinceStateCode').val(ui.item.code);
                    return false;
                },
            });

            /*find ship to cities in that county (CA, IN, US) and procinces*/
            $("#shipToProvinceState").autocomplete({
                source: function (request, response) {
                    return $.get("/get-province-state", {
                        'country_code': shipToCountryCode, /*Country code*/
                        'query': request.term,
                        "_token": "{{ csrf_token() }}",
                    }, function (data) {
                        response(data);
                    });
                },
                select: function (event, ui) {
                    /* Set selection*/
                    $('#shipToProvinceState').val(ui.item.label); /* display the selected text*/
                    $('#shipToProvinceStateID').val(ui.item.value);
                    $('#shipToProvinceStateCode').val(ui.item.code);
                    return false;
                },
                focus: function (event, ui) {
                    $('#shipToProvinceState').val(ui.item.label); /* display the selected text*/
                    $('#shipToProvinceStateID').val(ui.item.value);
                    $('#shipToProvinceStateCode').val(ui.item.code);
                    return false;
                },
            });

            /*validateprovince and city*/
            function toggleStateProvince(element, input) {
                if (element.hasClass('d-none')) {
                    element.removeClass('d-none');
                    input.attr('required', true);
                }
            }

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

            /* Reset Button Event*/
            $("#reset-btn").on("click", function () {
                swal({
                    title: "Are you sure ??",
                    text: "Resetting this form will clear all the data",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                    .then((willDelete) => {
                        if (willDelete) {
                            $('#smartwizard').smartWizard("reset");
                            $('.submit').hide();
                            $('#shipment')[0].reset();
                        } else {

                        }
                    });
            });

            /*Form Submission*/
            $('#form-errors').hide();

            $("#shippersAccountNumber").autocomplete({
                minLength: 2,
                source: function (request, response) {
                    return $.get("/getShipper", {
                        'query': request.term,
                        "_token": "{{ csrf_token() }}",
                    }, function (data) {
                        response(data);
                    });
                },
                select: function (event, ui) {
                    swal({
                        title: "Are you sure ??",
                        text: "This will clear  shipper's input information",
                        icon: "warning",
                        buttons: true,
                        dangerMode: true,
                    }).then((allowClear) => {
                        if (allowClear) {
                            /* Set selection*/
                            $('#shippersAccountNumber').val(ui.item.Code);
                            $('#shipFromName').val(ui.item.Name);
                            $('#shipFromAddressLineOne').val(ui.item.Address_Line1);
                            $('#shipFromAddressLineTwo').val(ui.item.Address_Line2);
                            $('#shipFromAttentionName').val(ui.item.FirstName + ' ' + ui.item.LastName);
                            $('#shipFromPhoneNumber').val(ui.item.PhoneNo);
                            $('#shipFromProvinceStateCode').val(ui.item.State_Code);
                            $('#shipFromProvinceState').val(ui.item.State_Name);
                            $('#shipFromCity').val(ui.item.Address_City);
                            $('#shipFromPostalZipCode').val(ui.item.Address_Pin);
                            /*$('#').val(ui.item.Address_State);*/
                            $('#shipFromCountryOrTerritory').val(ui.item.Country_Name);
                            $('#shipFromCountryCode').val(ui.item.Country_Code);
                            $('#shipFromCountryId').val(ui.item.Address_CountryId);
                            $('#shipFromEmail').val(ui.item.Email);
                            return false;
                        }
                    });

                },
                focus: function (event, ui) {
                    /* Set selection
                   $('#shippersAccountNumber').val(ui.item.Code);
                   $('#shipFromName').val(ui.item.Name);
                   $('#shipFromAddressLineOne').val(ui.item.Address_Line1);
                   $('#shipFromAddressLineTwo').val(ui.item.Address_Line2);
                   $('#shipFromAttentionName').val(ui.item.FirstName+' '+ui.item.LastName);
                   $('#shipFromPhoneNumber').val(ui.item.PhoneNo);
                   $('#shipFromProvinceStateCode').val(ui.item.State_Code);
                   $('#shipFromProvinceState').val(ui.item.State_Name);
                   $('#shipFromCity').val(ui.item.Address_City);
                   $('#shipFromPostalZipCode').val(ui.item.Address_Pin);*/
                    /*$('#').val(ui.item.Address_State);
                    $('#shipFromCountryOrTerritory').val(ui.item.Country_Name);
                    $('#shipFromCountryCode').val(ui.item.Country_Code);
                    $('#shipFromCountryId').val(ui.item.Address_CountryId);
                    $('#shipFromEmail').val(ui.item.Email);*/

                    return false;
                },
            });

            /*set currency*/
            $('#currency').val($('#declaredValueForCarriageCurr').val());
            $('#declaredValueForCarriageCurr').on('change', function () {
                $('#currency').val($(this).val());
            });

            /*Account on change */
            $('#account').on('change', function () {
                swal({
                    title: "Are you sure ??",
                    text: "This will clear  shipper's input information",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                }).then((allowClear) => {
                    if (allowClear) {
                        $('#shippersAccountNumber').val('');
                        $('#shipFromName').val('');
                        $('#shipFromAddressLineOne').val('');
                        $('#shipFromAddressLineTwo').val('');
                        $('#shipFromAttentionName').val('');
                        $('#shipFromPhoneNumber').val('');
                        $('#shipFromProvinceStateCode').val('');
                        $('#shipFromProvinceState').val('');
                        $('#shipFromCity').val('');
                        $('#shipFromPostalZipCode').val('');
                        $('#shipFromCountryOrTerritory').val('');
                        $('#shipFromCountryCode').val('');
                        $('#shipFromCountryId').val('');
                        $('#shipFromEmail').val('');
                    } else {
                        $(this).val(0);
                    }
                });
            });

            $('form').on('submit', function (e) {
                /* e.preventDefault();*/
                $('.overlay').show();
            });
        });

    </script>
@endsection










