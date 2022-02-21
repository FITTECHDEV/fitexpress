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
            <a href="/shipment" class="btn btn-info btn-sm float-right" >All Shipment</a>

            {{-- <button class="btn btn-info btn-sm float-right mr-1" id="reset-btn" type="button">Save Shipment</button> --}}
        </div>
    </div>
    <form id="shipment" role="form" method="POST" action="{{ route('shipment.store') }}">
        @csrf
        <div id="smartwizard">
            <ul class="nav">
                <li class="nav-item">
                    <a href="#step-1" class="nav-link">
                        {{-- <i class="icofont-location-pin icon-md"></i> --}}
                        <img src="/images/icons/aeroplane_takeoff.png" class="img-fluid rounded-circle" width="50px" alt="Aeroplane Takeoff">
                    <br/><small>Ship From</small></a>
                </li>
                <li class="nav-item"><a href="#step-2" class="nav-link">
                    <img src="/images/icons/aeroplane_landing.png" class="img-fluid rounded-circle" width="50px" alt="Aeroplane Takeoff">
                    {{-- <i class="icofont-location-arrow icon-md"></i> --}}
                    <br/><small>Ship To</small></a></li>
                <li class="nav-item"><a href="#step-3" class="nav-link">
                    <img src="/images/icons/product_icon.png" class="img-fluid rounded-circle" width="50px" alt="Aeroplane Takeoff">
                    {{-- <i class="icofont-package icon-md"></i> --}}
                    <br/><small>Package Information</small></a></li>
                <li class="nav-item"><a href="#step-4" class="nav-link">
                    <img src="/images/icons/payment.png" class="img-fluid rounded-circle" width="50px" alt="Aeroplane Takeoff">
                    {{-- <i class="icofont-pay icon-md"></i> --}}
                    <br/><small>Payment Information</small></a></li>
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
                                    name="shipFromAddressLineTwo" id="shipFromAddressLineTwo"
                                    placeholder="Alternative Ship from street address">{{ old('shipFromAddressLineTwo') }}</textarea>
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
                                        {{-- {{ dd($countries) }} --}}
                                        <select class="custom-select"  name="shipFromCountryOrTerritory" id="shipFromCountryOrTerritory">
                                            {{-- <option value="" selected disabled></option> --}}
                                            @forelse ($countries as $country)
                                                <option value="{{$country->CountryName}}"
                                                        id="{{  $country->CountryID }}" code="{{ $country->CountCode }}"
                                                        @if($country->CountCode == trim($user->OfficeCode)) selected @else disabled @endif>{{$country->CountryName}}</option>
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
                                        <label for="shipFromProvinceState">Province / State
                                            <i style="color: red" class="d-none" id="shipFromProvinceStateRequired">*</i>
                                        </label>

                                        <input type="text" name="shipFromProvinceState" class="form-control form-control-sm
                                                @error('shipFromProvinceState') is-invalid @enderror"
                                               value="{{ old('shipFromProvinceState') }}" id="shipFromProvinceState"
                                               placeholder="Ship From Province">

                                               <input type="hidden" name="shipFromProvinceStateID"
                                              value="{{ old('shipFromProvinceStateID') }}" id="shipFromProvinceStateID">
                                        <input type="hidden" name="shipFromProvinceStateCode"
                                               value="{{ old('shipFromProvinceStateCode') }}" id="shipFromProvinceStateCode">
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
                                          id="shipToAddressLineTwo" aria-label="Ship To Address Line Two"
                                          placeholder="Alternative Ship To street address including name and number ">{{ old('shipToAddressLineTwo') }}</textarea>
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
                                            <option value="" disabled selected></option>
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency->CurrencyCode }}" id="{{ $currency->CurrencyID }}" @if (old('declaredValueForCarriageCurr') == $currency->CurrencyCode) selected @endif>{{ $currency->CurrencyCode }}</option>
                                        @endforeach
                                        <input type="hidden" value="{{ old("declaredValueForCarriageCurrID")}}" name="declaredValueForCarriageCurrID" id="declaredValueForCarriageCurrID">
                                        {{-- <option value="KES" selected>KSH</option>
                                        <option value="USD" >USD</option> --}}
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
                                        <option value="02" @if(old('packageType') == "02") selected @endif>My Packaging</option>
                                        <option value="01" @if(old('packageType') == "01") selected @endif>UPS Express Envelope </option>
                                        <option value="21" @if(old('packageType') == "21") selected @endif>UPS Express Box</option>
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
                                    <label for="packageQuantity">Quantity</label>
                                    <input type="number" name="packageQuantity" id="packageQuantity"
                                            min="1"
                                            onkeyup="if((this.value < 0) || (this.value == 0)){this.value = ''}"
                                            value="{{ old('packageQuantity', 1) }}"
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
                            <label for="packageDimension" id="packageDimension">Package Dimention </label>
                            <div class="row">
                                <div class="col-md-3">
                                    <label for="length">Length</label>
                                    <input type="text"
                                           class="form-control form-control-sm number_input  @error('packageLength') is-invalid @enderror num_input"
                                           placeholder="Length"
                                           name="packageLength" id="packageLength" min="1.00" value="{{old('packageLength', 0.00)}}">
                                    <span id="msg_package_length" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-3">
                                    <label for="width">Width</label>
                                    <input type="text"
                                           class="form-control form-control-sm number_input  @error('packageWidth') is-invalid @enderror num_input"
                                           placeholder="Width" min="1.00" value="{{old('packageWidth', 0.00)}}"
                                           name="packageWidth" id="packageWidth"  >
                                    <span id="msg_package_width" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-3">
                                    <label for="height">Height</label>
                                    <input type="text"
                                           class="form-control form-control-sm number_input  @error('packageHeight') is-invalid @enderror num_input"
                                           placeholder="Height"
                                           name="packageHeight" id="packageHeight" min="1.00" value="{{old('packageHeight', 0.00)}}">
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
                                            <option value="ExpSaverL" @if(old("documentType") == "ExpSaverL") selected @endif>Letter</option>
                                            <option value="ExpSaverD" @if(old("documentType") == "ExpSaverD") selected @endif>Document</option>
                                            <option value="ExpSaver" @if(old("documentType") == "ExpSaver") selected @endif>Non - Document</option>
                                            <option value="ExpSaverLC" @if(old("documentType") == "ExpSaverLC") selected @endif>Local</option>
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
                                        <input type="hidden" name="paymentTermsName" id="paymentTermsName">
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
                                    <input type="text" min="0.5"
                                           class="form-control form-control-sm  text-right"
                                           value="{{ old('packageWeight', "0.00") }}"
                                           onchange="if((this.value < 0.50)){this.value = '0.50'}"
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
                                value="{{ old('volumetricWeight') }}"
                                       class="form-control form-control-sm @error('volumetricWeight') is-invalid @enderror text-right">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="chargeableWeight">Chargeable Weight</label>
                                <input type="text" readonly="readonly" name="chargeableWeight" id="chargeableWeight"
                                value="0.5" class="form-control form-control-sm num_input @error('chargeableWeight') is-invalid @enderror">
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
                    {{-- <div class="row"> --}}
                        {{-- left column  --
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
                                    <input type="text" name="chgWeightDisp" id="chgWeightDisp" value="{{ old('chgWeightDisp', 0.50) }}"
                                           class="form-control form-control-sm num_input" readonly='true'>
                                    <input type="hidden" name="chgWeightVal" value="{{ old('chgWeightVal', 0.50) }}" id="chgWeightVal" class="">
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
                                        <option value="Account" @if(old('paymentMethod') == 'Account') selected @endif>Account</option>
                                        <option value="Cash" @if(old('paymentMethod') == 'Cash') selected @endif>Cash</option>
                                        <option value="M-Pesa" @if(old('paymentMethod') == 'M-Pesa') selected @endif>M-Pesa</option>
                                        <option value="Card" @if(old('paymentMethod') == 'Card') selected @endif>Card</option>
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
                                    value="{{ old('transactionID') }}"
                                           id="transactionID" required>
                                </div>
                            </div>
                        </div>
                        {{-- /end of left column --}
                        {{-- right column --}
                        <div class="col-md-6">
                            {{-- <h3 class="text-center border-bottom">Payment Summary</h3> --}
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
                            <div class="form-group row justify-content-center">
                                <label for="totalPayable" class="col-label col-md-3">TOTAL PAYABLE</label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control form-control-sm number_input num_input"
                                           name="totalPayable" id="totalPayable" readonly>
                                    {{-- <button type="submit"
                                            class="btn btn-outline-success btn-sm shadow float-right mt-3"
                                            id="create_shipment_btn">
                                        <i class="icofont-truck-loaded"></i> Create Shipment
                                    </button> --}
                                </div>
                            </div>
                        </div>
                        {{-- end of right column --}
                    </div>
                    {{-- /end of outer row --}}
                      {{-- outer row --}}
                      <div class="row">
                        {{-- left column  --}}
                        <div class="col-md-6">
                            <input type="hidden" name="accountNo" id="accountNo"  class="form-control form-control-sm" readonly>
                            <input type="hidden" name="paymentTermsDisp" id="paymentTermsDisp" class="form-control form-control-sm" readonly>
                            <input type="hidden" name="countryOfDestination" id="countryOfDestination" class="form-control form-control-sm" readonly>
                            <input type="hidden" name="shipmentType" id="shipmentType" class="form-control form-control-sm" readonly>
                            <input type="hidden" name="chgWeightDisp" id="chgWeightDisp" class="form-control form-control-sm num_input" readonly='true'>
                            <input type="hidden" name="chgWeightVal" id="chgWeightVal" class="">
                            <input type="hidden" name="insurance" id="insurance" class="form-control form-control-sm num_input" readonly>

                            <input type="hidden" class="form-control form-control-sm text-right" name="currency" id="currency" readonly>
                            <input type="hidden" class="form-control form-control-sm text-right" name="paymentZone" id="paymentZone" readonly>
                            <input type="hidden" class="form-control form-control-sm num_input" name="freight" id="freight" readonly>
                            <input type="hidden" class="form-control form-control-sm num_input" name="fsc" id="fsc" readonly>
                            <input type="hidden" class="form-control form-control-sm num_input text-right" name="insuranceDisp" id="insuranceDisp" value="{{old('insuranceDisp')}}" readonly>
                            <input type="hidden" class="form-control form-control-sm number_input num_input" name="subTotal" id="subTotal" readonly>
                            <input type="hidden" class="form-control form-control-sm number_input num_input" name="vat" id="vat" readonly>
                            <input type="hidden" class="form-control form-control-sm number_input num_input" name="totalPayable" id="totalPayable" readonly>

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
                                    <td id="shipmentTblDisp">  </td>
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
                                    <td >
                                        <select name="paymentMethod" id="paymentMethod" class="form-control form-control-sm @error('paymentMethod') is-invalid @enderror">
                                            <option value="Account" @if(old('paymentMethod') == 'Account') selected @endif>Account</option>
                                            <option value="Cash" @if(old('paymentMethod') == 'Cash') selected @endif>Cash</option>
                                            <option value="M-Pesa" @if(old('paymentMethod') == 'M-Pesa') selected @endif>M-Pesa</option>
                                            <option value="Card" @if(old('paymentMethod') == 'Card') selected @endif>Card</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Transaction ID</th>
                                    <td>
                                        <input type="text" class="form-control form-control-sm" name="transactionID" value="{{ old('transactionID') }}" id="transactionID" required>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        {{-- /end of left column --}}
                        {{-- right column --}}
                        <div class="col-md-6">
                            <div class="pricing card-deck flex-column flex-md-row mb-3">
                                <div class="card card-pricing popular shadow text-center px-3 mb-4">
                                    <span class="h6 w-60 mx-auto px-4 py-1 rounded-bottom bg-primary text-white shadow-sm">Payment Summary</span>

                                    <div class="card-body pt-0">
                                        <table class="table freight">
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
                                                <span class="float-right insuranceVal"></span></td>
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
                                                <span class="float-right vatTblDisp"></span></td>
                                        </tr>
                                        <tr>
                                            <th>TOTAL</th>
                                            <td>
                                                <span class="font-weight-bold float-left bilcurr"></span>
                                                <span class="float-right font-weight-bold totalPayableTblDisp"></span></td>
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
        .freight th{
        text-align: left;
        }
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
    <script src="{{ asset('js/shipment/validate-shipment.js') }}"></script>
<script>
    $('#chargeableWeight').val($('#packageWeight').val());
</script>
@endsection










