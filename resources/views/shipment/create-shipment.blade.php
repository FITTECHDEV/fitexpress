@extends('layouts.app')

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
    <link href="https://cdn.jsdelivr.net/npm/smartwizard@5/dist/css/smart_wizard_all.min.css" rel="stylesheet" type="text/css" />
@endsection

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
            <button class="btn btn-danger btn-sm float-right" id="reset-btn" type="button">Reset Shipment</button>
            {{-- <button class="btn btn-info btn-sm float-right mr-1" id="reset-btn" type="button">Save Shipment</button> --}}
        </div>
    </div>
    <form id="shipment" role="form" method="POST" action="{{ route('shipment.store') }}">
        @csrf
        <div id="smartwizard">
            <ul class="nav">
                <li class="nav-item"><a href="#step-1" class="nav-link">Step 1  <i class="icofont-location-pin icon-md"></i><br /><small>Ship From</small></a></li>
                <li class="nav-item"><a href="#step-2" class="nav-link">Step 2 <i class="icofont-location-arrow icon-md"></i><br /><small>Ship To</small></a></li>
                <li class="nav-item"><a href="#step-3" class="nav-link">Step 3 <i class="icofont-package icon-md"></i><br /><small>Package Information</small></a></li>
                <li class="nav-item"><a href="#step-4" class="nav-link">Step 4 <i class="icofont-pay icon-md"></i><br /><small>Payment Information</small></a></li>
            </ul>
            <div class="tab-content">
                <div id="step-1" class="tab-pane" role="tabpanel" aria-labelledby="step-1">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shippersAccountNumber">{{-- <i class="mdi mdi-credit-card icon-sm"></i> --}} Shiper's UPS Account No. </label>
                                <input type="text"
                                       class="form-control form-control-sm @error('shippersAccountNumber') is-invalid @enderror"
                                       name="shippersAccountNumber" id="shippersAccountNumber" aria-label="Ship From Name"
                                       @if (Auth::user('user_profile')->Role == 'AccountCustomer')
                                       value="{{ Auth::user('user_profile')->UPSAccount }}"
                                       readonly="readonly"
                                       @else
                                       value="{{ old('shippersAccountNumber') }}"
                                       @endif
                                       placeholder="Shiper's UPS Account No.">
                                @error('shippersAccountNumber')
                                <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                <span id="msg_shiper_account_number" class="text-danger text-sm"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shippersVATNo">Shipper's V.A.T. No.</label>
                                <input type="text" class="form-control form-control-sm number_input"
                                       value="{{ old('shippersVATNo') }}" name="shippersVATNo"
                                       id="shippersVATNo" aria-label="Ship From Phone Number" placeholder="Shipper's VAT No">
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
                                <label for="shipFromName">{{-- <i class="icofont-ui-user"></i> --}} Full Name or {{-- <i class="mdi mdi-city icon-sm"></i> --}}Company Name<span style="color: red">*</span></label>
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
                                <input type="text" class="form-control form-control-sm @error('shipFromAttentionName') is-invalid @enderror"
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
                                <label for="shipFromAddressLineOne">Address Line 1<span style="color: red">*</span></label>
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
                            <label for="shipFromEmail">Ship From Email</label>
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
                                       name="shipFromPhoneNumber" id="shipFromPhoneNumber" aria-label="Ship From Phone Number"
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
                                        <label for="shipFromCountryOrTerritory">Country or Territory<span style="color: red">*</span></label>
                                        <br>

                                        <select class=""
                                                name="shipFromCountryOrTerritory"
                                                id="shipFromCountryOrTerritory">
                                            <option value="" selected disabled></option>
                                            @forelse ($countries as $country)
                                                <option value="{{$country->CountryName}}" id="{{  $country->CountryID }}" code="{{  $country->CountryCode }}" @if(old('shipFromCountryOrTerritory') == $country->CountryName) selected @endif>{{$country->CountryName}}</option>
                                            @empty
                                                <option value="" disabled>No Country Data</option>
                                            @endforelse
                                        </select>
                                        <input type="hidden" name="shipFromCountryCode" id="shipFromCountryCode" value="{{ old('shipFromCountryCode') }}">
                                        <input type="hidden" name="shipFromCountryId" id="shipFromCountryId" value="{{ old('shipFromCountryId') }}">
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
                                        <label for="shipFromCity">City <span style="color: red">*</span></label>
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
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="shipFromProvince">Province / State <i style="color: red" class="d-none" id="shipToProvinceRequired">*</i></label>
                                        <input type="text"
                                               class="form-control form-control form-control-sm @error('shipFromProvince') is-invalid @enderror"
                                               value="{{ old('shipFromProvince') }}"
                                               name="shipFromProvince" id="shipFromProvince" aria-label="Ship From Province"
                                               placeholder="Ship From Province">
                                        <span id="msg_ship_from_state_province" class="text-danger text-sm"></span>
                                        @error('shipFromProvince')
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
                                        <label for="shipFromPostalCode">Postal/Zip Code <span style="color: red" class="d-none" id="shipFromPostalCodeRequired">*</span></label>
                                        <input type="text"
                                               class="form-control form-control form-control-sm @error('shipFromPostalCode') is-invalid @enderror"
                                               value="{{ old('shipFromPostalCode') }}"
                                               name="shipFromPostalCode" id="shipFromPostalCode" aria-label="Ship From Postal Code"
                                               placeholder="Ship From Postal/Zip Code">
                                        <span id="msg_ship_from_postal_code" class="text-danger text-sm"></span>
                                        @error('shipFromPostalCode')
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
                                       name="receiversAccountNumber" id="receiversAccountNumber" aria-label="Ship From Name"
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
                                <label for="receiversVATNo">Receiver's V.A.T. No.</label>
                                <input type="text" class="form-control form-control-sm number_input" name="receiversVATNo"
                                       value="{{ old('receiversVATNo') }}"
                                       id="receiversVATNo" aria-label="Ship From Phone Number" placeholder="Receiver's VAT No">
                                <span id="msg_receivers_vat_no" class="text-danger text-sm"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipToName">Full Name or Company Name<span style="color: red">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="shipToName" id="shipToName"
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
                                <label for="shipToAddressLineOne">Address Line 1<span style="color: red">*</span></label>
                                <textarea class="form-control form-control-sm" name="shipToAddressLineOne"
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
                                <label for="shipToEmail">Receiver's Email</label>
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
                                       name="shipToPhoneNumber" id="shipToPhoneNumber" aria-label="Ship From Phone Number"
                                       placeholder="Ship To Phone Number">
                                <span id="msg_ship_to_phone" class="text-danger text-sm"></span>
                                @error('shipToPhoneNumber')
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
                                       value="{{ old('shipToZipCode') }}"
                                       aria-label="Ship To Zip Code" placeholder="Ship To Zip Code">
                                <span id="msg_ship_to_zip_code" class="text-danger text-sm"></span>
                                @error('shipToZipCode')
                                <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 " >
                            <div class="row">
                                <div class="col-md-6">
                                    <div id="shipToCountryOrTerritoryCol">
                                        <div class="form-group">
                                            <label for="shipToCountryOrTerritory">Country or Territory<span style="color: red" >*</span></label>
                                            <select class="custom-select form-control-sm" name="shipToCountryOrTerritory"
                                                    id="shipToCountryOrTerritory" aria-label="Ship From Country or Territory">
                                                <option value="" selected disabled>Select Country or Territory</option>
                                                @forelse ($countries as $country)
                                                    <option value="{{$country->CountryName}}" id="{{$country->CountryID }}" code="{{ $country->CountryCode }}" @if(old('shipToCountryOrTerritory') == $country->CountryName) selected @endif>{{$country->CountryName}}</option>
                                                @empty
                                                    <option value="" disabled>No Country Data</option>
                                                @endforelse
                                            </select>
                                            <input type="hidden" name="shipToCountryName" id="shipToCountryName">
                                            <input type="hidden" name="shipToCountryCode" id="shipToCountryCode">
                                            <span id="msg_ship_to_country_territory" class="text-danger text-sm"></span>
                                            @error('shipToCountryOrTerritory')
                                            <span class="invalid-feedback">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div id="shipToCityCol">
                                        <div class="form-group">
                                            <label for="shipToCity">City <span style="color: red">*</span></label>
                                            <input type="text" class="form-control form-control-sm" name="shipToCity" id="shipToCity"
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
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6"  id="shipToProvinceCol">
                                    <div class="form-group">
                                        <label for="shipToProvince">Province / State<span style="color: red" class="d-none" id="shipToProvinceStateRequired">*</span></label>
                                        <input type="text" class="form-control form-control-sm"
                                               value="{{ old('shipToProvince') }}"
                                               name="shipToProvince" id="shipToProvince" placeholder="Ship To Province">
                                        {{-- <select class="form-control form-control-sm" name="shipToProvince" id="shipToProvince"
                                            aria-label="Ship To City">
                                            <option value="" disabled selected>Select Province</option>
                                        </select>
                                        <span id="msg_ship_to_province" class="text-danger text-sm"></span>
                                        @error('shipToProvince')
                                            <span class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror --}}
                                        <span id="msg_ship_to_state_province" class="text-danger text-sm"></span>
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
                                <div class="col-md-6" id="shipToPostalCodeCol">
                                    <div class="form-group">
                                        <label for="shipToPostalCode">Postal/Zip Code <span style="color: red" class="d-none" id="shipToPostalCodeRequired">*</span></label>
                                        <input type="text" class="form-control form-control-sm" name="shipToPostalCode"
                                               value="{{ old('shipToPostalCode') }}"
                                               id="shipToPostalCode" aria-label="Ship To Postal/Zip Code"
                                               placeholder="Ship To Postal/Zip Code">
                                        <span id="msg_ship_to_postal_code" class="text-danger text-sm"></span>
                                        @error('shipToPostalCode')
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
                                <label for="descriptionOfGoods">Description of goods</label>
                                <textarea name="descriptonOfGoods" id="descriptonOfGoods"
                                          class="form-control form-control-sm @error('descriptionOfGoods') is-invalid @enderror">{{ old('descriptonOfGoods') }}</textarea>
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
                                <div class="col-md-6"><label for="">Declared Value  <span style="color: red">*</span><i data-toggle="tooltip" title="" class="icofont-info-circle" data-original-title="Declared Value of Carriage"></i></label>
                                    <input type="text" name="declaredValueForCarriage"
                                           class="form-control form-control-sm @error('declaredValueForCarriage')  is-invalid @enderror number_input"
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
                                        <option value="KSH" selected>KSH</option>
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
                                    <select class="custom-select form-control-sm @error('packageType') is-invalid @enderror"
                                            name="packageType" id="packageType">
                                        <option value="02" selected>My Packaging</option>
                                        <option value="01" @if(old('packageType') == "01") selected @endif>UPS Express Envelope</option>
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
                                    <input type="number" name="packageQuantity" id="packageQuantity" min="1" value="1" class="form-control form-control-sm">
                                    <span id="msg_package_quantity" class="text-danger text-sm"></span>

                                </div>
                            </div>

                        </div>
                        <div class="col-md-6 col">
                            <div class="form-group row">
                                <label for="insuranceCheckBox" class="form-label control-label col-md-6 col">Insurance Required</label>
                                <div class="col-md-6 col">
                                    <input type="checkbox" name="insuranceCheckBox" id="insuranceCheckBox" class="form-check-input control-md">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        {{-- package dimension --}}
                        <div class="col-md-6" id="package_dimension">
                            <label for="packageDimension">Package Dimention <span style="color: red">*</span></label>
                            <div class="row">
                                <div class="col-md-3">
                                    <label for="length">Length</label>
                                    <input type="text" class="form-control form-control-sm number_input  @error('length') is-invalid @enderror" placeholder="Length"
                                           name="packageLength" id="packageLength">
                                    <span id="msg_package_length" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-3">
                                    <label for="width">Width</label>
                                    <input type="text" class="form-control form-control-sm number_input  @error('width') is-invalid @enderror"
                                           placeholder="Width"
                                           name="packageWidth" id="packageWidth">
                                    <span id="msg_package_width" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-3">
                                    <label for="height">Height</label>
                                    <input type="text" class="form-control form-control-sm number_input  @error('height') is-invalid @enderror" placeholder="Height"
                                           name="packageHeight" id="packageHeight">
                                    <span id="msg_package_height" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-3">
                                    <label for="height">UOM <i class="icofont-info-circle" data-toggle="tooltip" title="Length Unit Of Measure"></i></label>
                                    <select name="uomDimension" id="uomDimension"
                                            class="form-control form-control-sm @error('uomDimension') is-invalid @enderror">
                                        <option value="CM" selected >CM</option>
                                        <option value="M"  disabled>M</option>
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
                                        <select class="form-control form-control-sm" name="documentType" id="documentType">
                                            <option value=""></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="">
                                <div class="form-group row">
                                    <div class="col-md-3">
                                        <label for="paymentTerms">Payment Terms</label>  </div>
                                    <div class="col-md-9">
                                        <select class="form-control form-control-sm" name="paymentTerms" id="paymentTerms">
                                            <option value=""></option>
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
                                    <label for="packageWeight">Package Weight <span style="color: red">*</span></label>
                                    <input type="text" class="form-control form-control-sm number_input"
                                           value="{{ old('packageWeight') }}"
                                           placeholder="Package Weight"
                                           name="packageWeight" id="packageWeight">
                                    <span id="msg_package_weight" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-3">
                                    <label for="uonWeight">UOM <i class="icofont-info-circle" data-toggle="tooltip" title="Weight Unit Of Measure"></i></label>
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
                                <input type="text" name="referenceOne" class="form-control form-control-sm" id="referenceOne"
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
                                       class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="chargeableWeight">Chargeable Weight</label>
                                <input type="text" readonly="readonly" name="chargeableWeight" id="chargeableWeight"
                                       class="form-control form-control-sm">
                            </div>
                        </div>
                        {{-- reference 2 --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="referenceTwo">Reference #2</label>
                                <input type="text" name="referenceTwo" class="form-control form-control-sm" id="referenceTwo"
                                       placeholder="Reference #2">
                            </div>
                        </div>
                    </div>
                </div>
                <div id="step-4" class="tab-pane" role="tabpanel" aria-labelledby="step-4">
                    {{-- outer row --}}
                    <div class="row">
                        {{-- left column  --}}
                        <div class="col	col-sm-6 col-md-6 col-lg-12 col-xl-6 text-center">
                            <h3 class="text-center border-bottom">Payment Summary</h3>
                            <div class="form-group row justify-content-center">
                                <label for="currency" class="col-label col-md-3">Currency</label>
                                <div class="col-md-8">
                                    <input type="text" class="" name="currency" value="KSH" disabled>
                                </div>
                            </div>
                            <div class="form-group row justify-content-center">
                                <label for="paymentZone" class="col-label col-md-3">Zone</label>
                                <div class="col-md-8">
                                    <input type="text" class="" name="paymentZone" id="paymentZone" disabled>
                                </div>
                            </div>
                            <div class="form-group row justify-content-center">
                                <label for="freight" class="col-label col-md-3">Freight</label>
                                <div class="col-md-8">
                                    <input type="text" class="" name="freight" id="freight" disabled>
                                </div>
                            </div>
                            <div class="form-group row justify-content-center">
                                <label for="fsc" class="col-label col-md-3">FSC</label>
                                <div class="col-md-8">
                                    <input type="text" class="" name="fsc" id="fsc" disabled>
                                </div>
                            </div>
                            <div class="form-group row justify-content-center">
                                <label for="insurance" class="col-label col-md-3">Insurance</label>
                                <div class="col-md-8 ">
                                    <input type="text" class="" name="insurance" id="insurance" disabled>
                                </div>
                            </div>
                            <hr class="">
                            <div class="form-group row justify-content-center">
                                <label for="subTotal" class="col-label col-md-3">Sub Total</label>
                                <div class="col-md-8">
                                    <input type="text" class="" name="subTotal" id="subTotal" disabled>
                                </div>
                            </div>
                            <div class="form-group row justify-content-center">
                                <label for="vat" class="col-label col-md-3">VAT <i class="icofont-info-circle" data-toggle="tooltip" title="Value Added Tax"></i></label>
                                <div class="col-md-8">
                                    <input type="text" class="" name="vat" id="vat" disabled>
                                </div>
                            </div>
                            <hr class="">
                            <div class="form-group row justify-content-center">
                                <label for="totalPayable" class="col-label col-md-3">TOTAL PAYABLE</label>
                                <div class="col-md-8">
                                    <input type="text" class="" name="totalPayable" id="totalPayable" disabled>

                                </div>
                            </div>
                        </div>
                        {{-- /end of left column --}}
                        {{-- right column --}}
                        <div class="col	col-sm-6 col-md-6 col-lg-12 col-xl-6">
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="accountNo" class="">Account No.</label>
                                    <div class="">
                                        <input type="text" name="accountNo" id="accountNo" class="" disabled>
                                    </div>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="payment">Payment</label>
                                    <div class="">
                                        <input type="text" name="accountNo" id="accountNo" class="" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="countryOfDestination">Country Of Destination.</label>
                                    <div class="">
                                        <input type="text" name="countryOfDestination" id="countryOfDestination" class="" disabled>
                                    </div>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="shipmentType">Shipment Type</label>
                                    <div class="">
                                        <input type="text" name="shipmentType" id="shipmentType" class="" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="chgWeight">Chg. Weight</label>
                                    <div class="">
                                        <input type="text" name="chgWeight" id="chgWeight" class="" disabled>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="insurance">Insurance</label>
                                    <div class="">
                                        <input type="text" name="insurance" id="insurance" class="" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="row justify-content-center">
                                <div class="col	col-sm-12 col-md-12 col-lg-12 col-xl-8">
                                    <label for="paymentMethod">Payment Method</label>
                                    <select name="paymentMethod" id="paymentMethod" class="form-control form-control-sm">
                                        <option value="Cash">Cash</option>
                                        <option value="M-Pesa">M-Pesa</option>
                                        <option value="Card">Card</option>
                                    </select>
                                    <label for="transactionID">Transaction ID</label>
                                    <input type="text" class="form-control form-control-sm" name="transactionID" id="transactionID">

                                    <button type="submit" class="btn btn-outline-success btn-inline btn-md shadow  mt-4" id="create_shipment_btn">
                                        <i class="icofont-truck-loaded"></i> Create Shipment</button>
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
    style
@endsection
@section('scripts')
    {{-- <script type="text/javascript" src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/jquery.smartWizard.min.js"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/smartwizard@5/dist/js/jquery.smartWizard.min.js" type="text/javascript"></script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/js-cookie@3.0.1/dist/js.cookie.min.js"></script> --}}
    {{-- <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script> --}}
    <script>
        $(document).ready(function() {
            $('#shipFromCountryOrTerritory').select2({
                dropdownAutoWidth : true,
                width: 'auto'
            });

            /*Finish button*/
            let btnFinish = $('<button></button>').text('Finish').addClass('btn btn-info').on('click', function(){

            });
            btnFinish.hide();
            /*Prevent enter key */
            $(window).keydown(function(event){
                if(event.keyCode == 13) {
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
                enableURLhash: true,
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
                        btnFinish
                    ] /* Extra buttons to show on toolbar, array of jQuery input/buttons elements*/
                },
                anchorSettings: {
                    anchorClickable: false,
                    /* Enable/Disable anchor navigation*/
                    enableAllAnchors: false,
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
                goToStep: function(stepNum) {
                    this._showStep(stepNum);
                }
            });

            /* Initialize the leaveStep event*/
            $("#smartwizard").on("leaveStep", function(e, anchorObject, currentStepIndex, nextStepIndex, stepDirection) {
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

                if (((currentStepIndex == 2 && stepDirection === 'forward'))) {
                    let validStepThree = validateStepThree();
                    if (!validStepThree) {
                        return false;
                    }
                }
                /*Show the loader*/
                $('#smartwizard').smartWizard("loader", "show");
                return true;
            });
            /* Initialize the showStep event*/
            $("#smartwizard").on("showStep", function(e, anchorObject, stepIndex, stepDirection) {
                /*Validate step one
                console.log([stepIndex, stepDirection]);*/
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
                let shipFromProvinceVal = $('#shipFromProvince');
                let shipFromPostalCodeVal = $('#shipFromPostalCode');
                let shipFromPhoneNumberVal = $('#shipFromPhoneNumber');
                /*Ship from country or territory validation*/
                if ($('#shipFromCountryOrTerritory option:selected').val().length <= 0 ) {
                    validation = false;
                    $('#shipFromCountryOrTerritory').addClass('is-invalid');
                    /*$('#msg_ship_from_country_territory').text('This Field is Required.'); */
                }else{
                    /*validation = true;*/
                    $('#shipFromCountryOrTerritory').removeClass('is-invalid');
                    /*$('#msg_ship_from_country_territory').text('');*/
                }

                /*/*Ship FromName validation*/
                if (shipFromNameVal.val() == '') {
                    validation = false;
                    shipFromNameVal.addClass('is-invalid');
                    /*$('#msg_ship_from_name').text('This Field is Required.');*/
                }else{
                    /*validation = true;*/
                    shipFromNameVal.removeClass('is-invalid');
                    /*$('#msg_ship_from_name').text('');*/
                }

                /*Ship from AddressLine1 validation*/
                if (shipFromAddressLineOneVal.val() == '') {
                    validation = false;
                    shipFromAddressLineOneVal.addClass('is-invalid');
                    /*$('#msg_ship_from_address_line_one').text('This Field is Required.');*/
                }else{
                    shipFromAddressLineOneVal.removeClass('is-invalid');
                    /*validation = true;
                    $('#msg_ship_from_address_line_one').text('');*/
                }

                /*Ship from city validation*/
                if (shipFromCityVal.val() == '') {
                    validation = false;
                    shipFromCityVal.addClass('is-invalid');
                    /*$('#msg_ship_from_city').text('This Field is Required.');*/
                }else{
                    /*validation = true;*/
                    shipFromCityVal.removeClass('is-invalid');
                    /*$('#msg_ship_from_city').text('');*/
                }
                /*Ship from province/state validation*/
                let attr = shipFromProvinceVal.attr('required');
                if (shipFromProvinceVal.val() == '' && (typeof(attr) !== 'undefined' && attr !== false)) {
                    validation = false;
                    shipFromProvinceVal.addClass('is-invalid');
                    /* $('#msg_ship_from_state_province').text('This Field is Required.');*/
                }else{
                    /*validation = true;*/
                    shipFromProvinceVal.removeClass('is-invalid');
                    /*$('#msg_ship_from_state_province').text('');*/
                }

                /*Ship from postal or state code validation*/
                let attrCode = shipFromPostalCodeVal.attr('required');
                if (shipFromPostalCodeVal.val() == '' && (typeof(attr) !== 'undefined' && attrCode !== false)) {
                    validation = false;
                    shipFromPostalCodeVal.addClass('is-invalid');
                    /*$('#msg_ship_from_postal_code').text('This Field is Required.');*/
                }else{
                    shipFromPostalCodeVal.removeClass('is-invalid');
                    /*validation = true;*/
                    /*$('#msg_ship_from_postal_code').text('');*/
                }
                /*Ship from phoneno validation*/
                if (shipFromPhoneNumberVal.val() == '') {
                    validation = false;
                    shipFromPhoneNumberVal.addClass('is-invalid');
                    /* $('#msg_ship_from_phone').text('This Field is Required.');*/
                }else{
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
                let shipToProvinceVal = $('#shipToProvince');
                let shipToPostalCodeVal = $('#shipToPostalCode');
                let shipToPhoneNumberVal =  $('#shipToPhoneNumber');

                /*Ship ToName validation*/
                if (shipToNameVal.val() == '') {
                    validation = false;
                    shipToNameVal.addClass('is-invalid');
                    /*$('#msg_ship_to_name').text('This Field is Required.');*/
                }else{

                    shipToNameVal.removeClass('is-invalid');
                    /*validation = true;$('#msg_ship_to_name').text('');*/
                }

                /*Ship To AddressLine1 validation*/
                if (shipToAddressLineOneVal.val() == '') {
                    validation = false;
                    shipToAddressLineOneVal.addClass('is-invalid');
                    /*$('#msg_ship_to_address_line_one').text('This Field is Required.');*/
                }else{

                    shipToAddressLineOneVal.removeClass('is-invalid');
                    /*validation = true;$('#msg_ship_to_address_line_one').text('');*/
                }

                /*Ship To country or territory validation*/
                if ($('#shipToCountryOrTerritory option:selected').val().length == 0) {
                    validation = false;
                    $('#shipToCountryOrTerritory').addClass('is-invalid');
                    /*$('#msg_ship_to_country_territory').text('This Field is Required.');*/
                }else{

                    $('#shipToCountryOrTerritory').removeClass('is-invalid');
                    /*validation = true;$('#msg_ship_to_country_territory').text('');*/
                }

                /*Ship To city validation*/
                if (shipToCityVal.val() == '') {
                    validation = false;
                    shipToCityVal.addClass('is-invalid');
                    /*$('#msg_ship_to_city').text('This Field is Required.');*/
                }else{

                    shipToCityVal.removeClass('is-invalid');
                    /* validation = true;$('#msg_ship_to_city').text('');*/
                }
                /*Ship To province/state validation*/
                let attr = shipToProvinceVal.attr('required');
                if (shipToProvinceVal.val() == '' && (typeof(attr) !== 'undefined' && attr !== false)) {
                    validation = false;
                    shipToProvinceVal.addClass('is-invalid');
                    /*$('#msg_ship_to_state_province').text('This Field is Required.');*/
                }else{

                    shipToProvinceVal.removeClass('is-invalid');
                    /*validation = true;$('#msg_ship_to_state_province').text('');*/
                }

                /*Ship To postal or state code validation*/
                let attrCode = shipToPostalCodeVal.attr('required');
                if (shipToPostalCodeVal.val() == '' && (typeof(attr) !== 'undefined' && attrCode !== false)) {
                    validation = false;
                    shipToPostalCodeVal.addClass('is-invalid');
                    /*$('#msg_ship_to_postal_code').text('This Field is Required.');*/
                }else{

                    shipToPostalCodeVal.removeClass('is-invalid');
                    /*validation = true;$('#msg_ship_to_postal_code').text('');*/
                }
                /*Ship to phoneno validation*/
                if (shipToPhoneNumberVal.val() == '') {
                    validation = false;
                    shipToPhoneNumberVal.addClass('is-invalid');
                    /*$('#msg_ship_to_phone').text('This Field is Required.');*/
                }else{

                    shipToPhoneNumberVal.removeClass('is-invalid');
                    /*validation = true;$('#msg_ship_to_phone').text('');*/
                }

                return validation;
            }
            /*validate step three*/
            function validateStepThree(step = null) {
                let validation = false;
                let packageTypeVal = $('#packageType option:selected');
                let packageWeightVal =$('#packageWeight');
                let declaredValueForCarriageVal =$('#declaredValueForCarriage');

                /*Ship packageType validation*/
                if (packageTypeVal.val(),length == 0) {
                    validation = false;
                    packageTypeVal.addClass('is-invalid');
                    /*$('#msg_package_type').text('This Field is Required.');*/
                }else{
                    validation = true;
                    packageTypeVal.removeClass('is-invalid');
                    /*$('#msg_package_type').text('');*/
                }

                /*Ship packageWeight validation*/
                if (packageWeightVal.val() == '') {
                    validation = false;
                    packageWeightVal.addClass('is-invalid');
                    /*$('#msg_package_weight').text('This Field is Required.');*/
                }else{
                    validation = true;
                    packageWeightVal.removeClass('is-invalid');
                    /*$('#msg_package_weight').text('');*/
                }
                /*Ship declared value of return validation*/
                if (declaredValueForCarriageVal.val() == '') {
                    validation = false;
                    declaredValueForCarriageVal.addClass('is-invalid');
                    /*$('#msg_declared_value_for_carriage').text('This Field is Required.');*/
                }else{
                    validation = true;
                    declaredValueForCarriageVal.removeClass('is-invalid');
                    /*$('#msg_declared_value_for_carriage').text('');*/
                }

                return validation;
            }


            /* Initialize the step Content event*/
            $("#smartwizard").on("stepContent", function(e, anchorObject, stepIndex, stepDirection) {

            });
            /*Init country codes for required states and or provinces*/
            let requiredStateProvinceArray = [ 'CA', 'US', 'IN'];
            /*ShipFrom Country on Change event*/
            $('#shipFromCountryOrTerritory').on('change',function(){
                let code = $('#shipFromCountryOrTerritory option:selected').attr('code');
                let id = $('#shipFromCountryOrTerritory option:selected').attr('id');
                /* console.log([code,id, $(this).val()]);*/
                /*Update code and id value*/
                $('#shipFromCountryCode').val(code);
                $('#shipFromCountryId').val(id);


                if (jQuery.inArray(code, requiredStateProvinceArray) >= 0) {
                    /*show the required asteric on province/Status */
                    toggleStateProvince($('#shipToProvinceRequired'), $('#shipFromProvince'));
                    toggleStateProvince($('#shipFromPostalCodeRequired'), $('#shipFromPostalCode'));
                }else{
                    $('#shipToProvinceRequired').addClass('d-none');
                    $('#shipFromPostalCodeRequired').addClass('d-none');
                    $('#shipFromProvince').removeAttr('required');
                    $('#shipFromPostalCode').removeAttr('required');
                }
            });

            /*ShipTo Country on Change event*/
            $('#shipToCountryOrTerritory').on('change',function(){
                let code = $('#shipToCountryOrTerritory option:selected').attr('code');
                let id = $('#shipToCountryOrTerritory option:selected').attr('id');

                $('shipToCountryName').val(id);
                $('shipToCountryCode').val(code);

                if (jQuery.inArray(code, requiredStateProvinceArray) >= 0) {
                    /*show the required asteric on province/Status */
                    toggleStateProvince($('#shipToProvinceStateRequired'),$('#shipToProvince'));
                    toggleStateProvince($('#shipToPostalCodeRequired'),$('#shipToPostalCode'));
                }else{
                    $('#shipToProvinceStateRequired').addClass('d-none');
                    $('#shipToPostalCodeRequired').addClass('d-none');
                    $('#shipToProvince').removeAttr('required');
                    $('#shipToPostalCode').removeAttr('required');
                }
            });

            function toggleStateProvince(element, input) {
                if (element.hasClass('d-none')) {
                    element.removeClass('d-none');
                    input.attr('required', true);
                }
            }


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

            /* Reset Button Event*/
            $("#reset-btn").on("click", function() {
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


        });
    </script>

    <script>
        $(document).ready(function() {
            /* $('.submit').hide();*/
            /* remember the selected value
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
               });*/
        });
    </script>
@endsection
