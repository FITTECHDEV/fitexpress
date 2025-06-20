@extends('layouts.app')

@section('title', 'Create Shipment')

@section('content')
    <div class="row">
        <div class="col-md-12 text-center">
            <span id="form-errors"></span>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    <div class="row mb-1">
        <div class="col">

            <span class="text-center">All Fields with <span style="color: red">*</span> Are Required</span>
        </div>
        <div class="col text-center">
            <h3 class="border border-info rounded">{{ ucfirst($shipmentConfig['ServiceType']) }} Shipment</h3>
        </div>
        <div class="col">
            <button class="btn btn-warning btn-sm float-right" id="reset-btn" type="button">Reset Shipment</button>
            <a href="/shipment" class="btn btn-info btn-sm float-right mr-1">Home</a>
        </div>
    </div>
    <form id="shipment" role="form" method="POST" action="{{ route('shipment.store') }}" enctype="multipart/form-data">
        @csrf

        @can('process-shipment')
            <input type="hidden" name="process" value="{{ $process }}">
        @else
            <input type="hidden" name="process" value="0">
            @endif

            <div id="smartwizard">
                <ul class="nav" id="nav-s" style="height:540%;">
                    <li class="nav-item " style="height:55px;" id="ship-from">
                        <a href="#step-1" class="nav-link">
                            {{-- <i class="icofont-location-pin icon-md"></i> --}}
                            <img src="/images/icons/aeroplane_takeoff.png" class="img-fluid rounded-circle" width="35"
                                alt="Aeroplane Takeoff">
                            &nbsp;<small>Ship From</small></a>
                    </li>
                    <li class="nav-item " style="height: 55px;" id="ship-to"><a href="#step-2" class="nav-link">
                            <img src="/images/icons/aeroplane_landing.png" class="img-fluid rounded-circle" width="35"
                                alt="Aeroplane Takeoff">
                            {{-- <i class="icofont-location-arrow icon-md"></i> --}}
                            &nbsp;<small>Ship To</small></a></li>
                    <li class="nav-item " style="height: 55px;"><a href="#step-3" class="nav-link">
                            <img src="/images/icons/product_icon.png" class="img-fluid rounded-circle" width="35"
                                alt="Aeroplane Takeoff">
                            {{-- <i class="icofont-pmyackage icon-md"></i> --}}
                            &nbsp;<small>Package Information</small></a></li>

                    @if (auth()->user()->userProfile->AccountType !== 'CUSTOMER')
                        <li class="nav-item" style="height:55px;">
                            <a href="#step-4" class="nav-link">
                                <img src="/images/icons/payment.png" class="img-fluid rounded-circle" width="35"
                                    alt="Aeroplane Takeoff">
                                &nbsp;<small>Payment Information</small>
                            </a>
                        </li>
                    @endif
                </ul>
                <div class="tab-content p-1">
                    <div id="step-1" class="tab-pane" role="tabpanel" aria-labelledby="step-1">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="">
                                            <label for="shippersAccountNumber">Shipper's Account No.</label>
                                            <input type="text"
                                                class="form-control form-control-sm @error('shippersAccountNumber') is-invalid @enderror"
                                                name="shippersAccountNumber" id="shippersAccountNumber"
                                                aria-label="Ship From Name"
                                                value="{{ old('shippersAccountNumber', Auth::user()->userProfile->ClientCode) }}"
                                                @can('change-shipper-account') @else disabled @endcan
                                                placeholder="Shipper's Account No.">
                                            <input type="hidden" value="{{ old('UserID', Auth::user()->userProfile->UserID) }}"
                                                id="shippersAccountNumberID">
                                            @can('change-shipper-account')
                                            @else
                                                <input type="hidden"
                                                    value="{{ old('shippersAccountNumber', Auth::user()->userProfile->ClientCode) }}"
                                                    name="shippersAccountNumber" id="shippersAccountNumber">
                                            @endcan
                                            @error('shippersAccountNumber')
                                                <span class="invalid-feedback">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                            <span id="msg_shiper_account_number" class="text-danger text-sm"></span>
                                        </div>

                                    </div>
                                    <div class="col-md-6">
                                        <div class="">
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
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="paymentTerms">Payment Terms<span style="color: red">*</span></label>
                                            <select name="paymentTerms" class="form-control form-control-sm p-1"
                                                id="paymentTerms">
                                                <option value="P/P" @if (old('paymentTerms') == 'P/P') selected @endif>
                                                    Freight
                                                    Prepaid
                                                </option>
                                                {{-- @if (Auth::user()->userProfile->AccountType == 'AccountCustomer') --}}
                                                <option value="F/D" @if (old('paymentTerms') == 'F/D') selected @endif>
                                                    Freight
                                                    Domicile
                                                </option>
                                                <option value="P/C">Freight Collect</option>
                                                {{-- @endif --}}
                                            </select>
                                            <input type="hidden" name="paymentTermsName">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="shipFromCountryOrTerritory">Country or Territory<span
                                                    style="color: red">*</span></label>
                                            <input type="text" name="shipFromCountryOrTerritory"
                                                class="form-control form-control-sm"
                                                value="{{ $shipperCountry->CountryName }}" id="shipFromCountryOrTerritory"
                                                readonly aria-readonly="true">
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


                                        {{-- <div id="shipFromCountryOrTerritoryCol">
                                            <div>
                                                <label for="shipFromCountryOrTerritory">Country or Territory
                                                    <span style="color: red">*</span>
                                                </label>

                                                <select
                                                    class="form-control form-control-sm @error('shipFromCountryOrTerritory') is-invalid @enderror p-1"
                                                    name="shipFromCountryOrTerritory" id="shipFromCountryOrTerritory"
                                                    aria-label="Ship From Country or Territory"
                                                    @if ($shipmentConfig['ServiceType'] != 'Import')  @endif>
                                                    <option value="" selected disabled>Select Country or Territory
                                                    </option>

                                                    @forelse ($countries as $country)
                                                        <option value="{{ $country->CountryName }}"
                                                            id="{{ $country->CountryID }}" code="{{ $country->CountCode }}"
                                                            isd="{{ $country->ISDCode }}"
                                                            surcharge_criteria="{{ $country->SurchargeBasedOn ?? 'null' }}">
                                                            {{ $country->CountryName }}
                                                        </option>
                                                    @empty
                                                        <option value="" disabled>No Country Data</option>
                                                    @endforelse
                                                </select>


                                                <input type="hidden" name="shipFromCountryId" id="shipFromCountryId"
                                                    value="{{ old('shipFromCountryId') }}">
                                                <input type="hidden" name="shipFromCountryCode" id="shipFromCountryCode"
                                                    value="{{ old('shipFromCountryCode') }}">

                                                <span id="msg_ship_from_country_territory" class="text-danger text-sm"></span>

                                                @error('shipFromCountryOrTerritory')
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
                            {{-- <div class="col-md-6">
                                <label for="shipFromName">Full Name / Company Name<span style="color: red">*</span></label>
                                <div class="input-group mb-3">
                                    <input type="text"
                                        class="form-control form-control-sm @error('shipFromName') is-invalid @enderror"
                                        name="shipFromName" id="shipToName" value="{{ old('shipFromName') }}"
                                        aria-label="Ship From Name" placeholder="Full name or Company name" autofocus>
                                    <span id="msg_ship_to_name" class="text-danger text-sm"></span>
                                    @error('shipFromName')
                                        <span class="invalid-feedback">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    <div class="input-group-append">
                                        <a href="#" class="btn btn-sm btn-secondary" data-toggle="modal"
                                            data-target="#searchModal" title="Search Company">
                                            <i class="fa fa-search"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="modal fade" id="searchModal" tabindex="-1" role="dialog"
                                    aria-labelledby="searchModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-md" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <div class="input-group mb-3">
                                                    <input type="text" name="searchCompanyName"
                                                        class="form-control form-control-sm" id="searchCompanyName"
                                                        placeholder="Enter Company Name">
                                                    <div class="input-group-prepend">
                                                        <button type="button" id="searchCompanyNameButton"
                                                            class="btn btn-info btn-sm"><i class="fa fa-search"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <button type="button" id="modalBtnClose"
                                                    class="btn btn-sm btn-secondary ml-1" data-dismiss="modal"
                                                    data-toggle=""><i class="fa fa-times"></i>
                                                </button>
                                            </div>
                                            <div class="modal-body p-2" id="searchModalResults"
                                                style="overflow:scroll; max-height:400px;">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div> --}}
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
                                        placeholder="The Ship from street address including name and number" maxlength="20">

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
                                        placeholder="Alternative Ship from street address" maxlength="15">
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
                                        {{-- <select class="form-control form-control-sm" name="shipFromPhoneNumberCode"
                                            id="shipFromPhoneNumberCode">
                                            <option value="" disabled selected>Select Phone Code</option>
                                        </select> --}}
                                        <input type="text" class="form-control form-control-sm"
                                            value="{{ $shipperCountry->ISDCode }}" name="shipFromPhoneNumberCode"
                                            id="shipFromPhoneNumberCode" readonly aria-readonly="true">
                                        <!---<select class="form-control form-control-sm" name="shipFromPhoneNumberCode" id="shipFromPhoneNumberCode">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <option value=""></option>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </select> -->
                                    </div>
                                    <div class="col-md-8">
                                        <label for="shipFromPhoneNumber">Phone Number <span
                                                style="color: red">*</span></label>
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
                                    <div class="col-md-4" id="shipFromCityCol">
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
                                    <div class="col-md-4" id="portOfLoadingContainer">

                                        <div class="form-group">
                                            <label for="shipFromPOL">Port of Loading <span style="color: red"
                                                    id="shipFromPOLRequired">*</span></label>
                                            <input type="text"
                                                class="form-control form-control-sm @error('shipFromPOL') is-invalid @enderror"
                                                value="{{ old('shipFromPOL') }}" name="shipFromPOL" id="shipFromPOL"
                                                aria-label="Ship From POL" placeholder="Port of Discharge">
                                            <input type="hidden" name="shipFromPOLCode" id="shipFromPOLCode">
                                            <input type="hidden" name="shipFromPOLId" id="shipFromPOLId">
                                            <span id="msg_ship_from_city" class="text-danger text-sm"></span>
                                            @error('shipFromPOL')
                                                <span class="invalid-feedback">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4" id="shipFromProviceStateCol">
                                        <div class="">
                                            <label for="shipFromProvinceState">Province / State
                                                <i style="color: red" class="d-none" id="shipFromProvinceStateRequired">*</i>
                                            </label>
                                            @if ($shipmentConfig['ServiceType'] == 'Local' || $shipmentConfig['ServiceType'] == 'LocalD')
                                                <select name="shipFromProvinceState" id="shipFromProvinceState"
                                                    class="form-control form-control-sm shipFromProvinceStateLocal" required>
                                                    <option value="" disabled selected>Select Province</option>
                                                    @foreach ($localLocations as $localLocation)
                                                        <option value="{{ $localLocation->Name }}"
                                                            pr_id="{{ $localLocation->Id }}"
                                                            code="{{ $localLocation->Code }}"
                                                            @if (old('shipFromProvinceState') == $localLocation->Name) selected @endif>
                                                            {{ ucwords(strtolower($localLocation->Name)) }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            @else
                                                <input type="text" name="shipFromProvinceState"
                                                    class="form-control form-control-sm
                                                    @error('shipFromProvinceState') is-invalid @enderror"
                                                    value="{{ old('shipFromProvinceState') }}" id="shipFromProvinceState"
                                                    placeholder="Ship From Province">
                                            @endif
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
                                                class="form-control form-control-sm @error('shipFromPostalZipCode') is-invalid @enderror"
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
                                </div>

                            </div>
                        </div>
                    </div>
                    <div id="step-2" class="tab-pane" role="tabpanel" aria-labelledby="step-2">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="">
                                            <label for="receiversAccountNumber">Receivers's Account No.</label>
                                            <input type="text" value="{{ old('receiversAccountNumber') }}"
                                                class="form-control form-control-sm @error('receiversAccountNumber') is-invalid @enderror"
                                                name="receiversAccountNumber" id="receiversAccountNumber"
                                                aria-label="Ship From Name" placeholder="Account No" autofocus>
                                            @error('receiversAccountNumber')
                                                <span class="invalid-feedback">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                            <span id="msg_receivers_account_number" class="text-danger text-sm"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="">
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
                                    <div class="">
                                        {{-- TODO: make kenya mandatory for Local --}}
                                        <label for="shipToCountryOrTerritory">Country or Territory<span
                                                style="color: red">*</span></label>
                                        {{-- {{dd($countries)}} --}}
                                        <select
                                            class="form-control form-control-sm @error('shipToCountryOrTerritory') is-invalid @enderror p-1"
                                            name="shipToCountryOrTerritory" id="shipToCountryOrTerritory"
                                            aria-label="Ship From Country or Territory"
                                            @if ($shipmentConfig['ServiceType'] == 'Local' || $shipmentConfig['ServiceType'] == 'LocalD') readonly="readonly"
                                        disabled @endif>
                                            <option value="" selected disabled>Select Country or Territory</option>
                                            @forelse ($countries as $country)
                                                @if ($shipmentConfig['ServiceType'] == 'Local' || $shipmentConfig['ServiceType'] == 'LocalD')
                                                    <option value="{{ $country->CountryName }}"
                                                        id="{{ $country->CountryID }}" code="{{ $country->CountCode }}"
                                                        isd="{{ $country->ISDCode }}"
                                                        surcharge_criteria="{{ $country->SurchargeBasedOn ?? 'null' }}"
                                                        @if ($country->CountCode == 'KE') selected @endif>
                                                        {{ $country->CountryName }}</option>
                                                @else
                                                    <option value="{{ $country->CountryName }}"
                                                        id="{{ $country->CountryID }}" code="{{ $country->CountCode }}"
                                                        isd="{{ $country->ISDCode }}"
                                                        surcharge_criteria="{{ $country->SurchargeBasedOn ?? 'null' }}"
                                                        @if (old('shipToCountryOrTerritory') == $country->CountryName) selected @endif>
                                                        {{ $country->CountryName }}</option>
                                                @endif
                                            @empty
                                                <option value="" disabled>No Country Data</option>
                                            @endforelse
                                        </select>
                                        @if ($shipmentConfig['ServiceType'] == 'Local' || $shipmentConfig['ServiceType'] == 'LocalD')
                                            <input type="hidden" name="shipToCountryOrTerritory"
                                                id="shipToCountryOrTerritoryHidden">
                                        @endif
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
                                <label for="shipToName">Full Name / Company Name<span style="color: red">*</span></label>
                                <div class="input-group mb-3">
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
                                    <div class="input-group-append">
                                        <a href="#" class="btn btn-sm btn-secondary" data-toggle="modal"
                                            data-target="#searchModal" title="Search Company">
                                            <i class="fa fa-search"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="modal fade" id="searchModal" tabindex="-1" role="dialog"
                                    aria-labelledby="searchModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-md" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <div class="input-group mb-3">
                                                    <input type="text" name="searchCompanyName"
                                                        class="form-control form-control-sm" id="searchCompanyName"
                                                        placeholder="Enter Company Name">
                                                    <div class="input-group-prepend">
                                                        <button type="button" id="searchCompanyNameButton"
                                                            class="btn btn-info btn-sm"><i class="fa fa-search"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <button type="button" id="modalBtnClose"
                                                    class="btn btn-sm btn-secondary ml-1" data-dismiss="modal"
                                                    data-toggle=""><i class="fa fa-times"></i>
                                                </button>
                                            </div>
                                            <div class="modal-body p-2" id="searchModalResults"
                                                style="overflow:scroll; max-height:400px;">
                                            </div>
                                        </div>
                                    </div>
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
                                        onkeyup="countChar(this,35,'ToAddresslineOneCountVal')">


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
                                        onkeyup="countChar(this,35,'ToAddresslineTwoCountVal')">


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
                                    <div class="col-md-4">
                                        {{-- shipToCity --}}
                                        <div id="shipToCityCol">
                                            <div class="form-group">
                                                <label for="shipToCity">City <span style="color: red"
                                                        id="shipToCityRequired">*</span></label>
                                                <input list="shipToCityList" placeholder="City"
                                                    value="{{ old('shipToCity') }}" class="form-control form-control-sm"
                                                    name="shipToCity" id="shipToCity">
                                                <datalist id="shipToCityList">
                                                </datalist>
                                                <span id="msg_ship_to_city" class="text-danger text-sm"></span>
                                                @error('shipToCity')
                                                    <span class="invalid-feedback">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4" id="portOfDischargeContainer">
                                        <div class="form-group">
                                            <label for="shipToPOD">Port of Discharge <span style="color: red"
                                                    id="shipToPOD">*</span></label>
                                            <input type="text"
                                                class="form-control form-control-sm @error('shipToPOD') is-invalid @enderror"
                                                value="{{ old('shipToPOD') }}" name="shipToPOD" id="shipToPOD"
                                                aria-label="Ship To POD" placeholder="Port of Discharge">
                                            <input type="hidden" name="shipToPODCode" id="shipToPODCode">
                                            <input type="hidden" name="shipToPODId" id="shipToPODId">
                                            <span id="msg_ship_from_city" class="text-danger text-sm"></span>
                                            @error('shipToPOD')
                                                <span class="invalid-feedback">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4" id="shipToProvinceStateCol">
                                        <div class="form-group">
                                            <label for="shipToProvinceState">Province / State <span style="color: red"
                                                    class="d-none" id="shipToProvinceStateRequired">*</span></label>
                                            @if ($shipmentConfig['ServiceType'] == 'Local' || $shipmentConfig['ServiceType'] == 'LocalD')
                                                <select name="shipToProvinceState" id="shipToProvinceState"
                                                    class="form-control shipToProvinceState" required>
                                                    <option disabled selected>Select Province</option>
                                                    @foreach ($localLocations as $localLocation)
                                                        <option value="{{ $localLocation->Name }}"
                                                            pr_id="{{ $localLocation->Id }}"
                                                            code="{{ $localLocation->Code }}"
                                                            @if (old('shipToProvinceState') == $localLocation->Name) selected @endif>
                                                            {{ ucwords(strtolower($localLocation->Name)) }}</option>
                                                    @endforeach
                                                </select>
                                            @else
                                                <input type="text" class="form-control form-control-sm"
                                                    value="{{ old('shipToProvinceState') }}" name="shipToProvinceState"
                                                    id="shipToProvinceState" placeholder="Province/State">
                                            @endif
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
                                            <input type="text" class="form-control form-control-sm"
                                                name="shipToPostalZipCode" value="{{ old('shipToPostalZipCode') }}"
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
                                        <input type="text" value="{{ old('descriptonOfGoods') }}"
                                            name="descriptonOfGoods" id="descriptonOfGoods"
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
                                                        <i class="icofont-plus-circle"></i> Add Packageeeeee</a>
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
                                                                <option value="" selected disabled>Select Package Type
                                                                </option>
                                                                <option value="02"
                                                                    @if (old('packageType') == '02') selected @endif>
                                                                    My Packaging
                                                                </option>
                                                                <option value="01"
                                                                    @if (old('packageType') == '01') selected @endif>
                                                                    Express Envelope
                                                                </option>
                                                                {{-- <option value="02"
                                                                    @if (old('packageType') == '02') selected @endif>
                                                                    Document
                                                                </option> --}}
                                                                <option value="03"
                                                                    @if (old('packageType') == '03') selected @endif>
                                                                    FedEx® Pak
                                                                </option>
                                                            </select>
                                                            <input type="hidden" name="packageTypeName"
                                                                id="packageTypeName">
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
                                                            <span id="msg_package_quantity"
                                                                class="text-danger text-sm"></span>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="packageWeight" class="control-label">Package
                                                                    Weight (KGS)</label>
                                                                <div class="">
                                                                    <input type="text" min="0.00"
                                                                        class="form-control form-control-sm  text-right"
                                                                        value="{{ old('packageWeight') }}"
                                                                        {{--
                                                                onchange="if((this.value < 0.50)){this.value = 0.50}"
                                                                --}} placeholder="0.00"
                                                                        name="packageWeight" id="packageWeight" required>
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
                                                                class="form-control form-control-sm   @error('packageLength') is-invalid @enderror num_input"
                                                                placeholder="0.00" name="packageLength" id="packageLength"
                                                                value="{{ old('packageLength') }}">
                                                            <span id="msg_package_length" class="text-danger text-sm"></span>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label for="width">Width (CM)</label>
                                                            <input type="text"
                                                                class="form-control form-control-sm number_input  @error('packageWidth') is-invalid @enderror num_input"
                                                                placeholder="0.00" min="1.00"
                                                                value="{{ old('packageWidth') }}" name="packageWidth"
                                                                id="packageWidth">
                                                            <span id="msg_package_width" class="text-danger text-sm"></span>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label for="height">Height (CM)</label>
                                                            <input type="text"
                                                                class="form-control form-control-sm number_input  @error('packageHeight') is-invalid @enderror num_input"
                                                                placeholder="0.00" name="packageHeight" id="packageHeight"
                                                                min="1.00" value="{{ old('packageHeight') }}">
                                                            <span id="msg_package_height" class="text-danger text-sm"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col col-md-3 ">
                                                            <label for="" style="font-size: 14px"
                                                                class="pb-0 mb-0">Declared
                                                                Value{{ $shipmentConfig['ServiceType'] == 'Local' || $shipmentConfig['ServiceType'] == 'LocalD' ? '(KES)' : '' }}<span
                                                                    style="color: red" data-toggle="tooltip"
                                                                    title="Value of Goods">*</span></label>
                                                            <label for="" style="font-size: 10px;"
                                                                class="font-italic font-weight-bolder">Insurance Required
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
                                                            <input type="hidden" id="declaredValueForCarriageCurr"
                                                                name="declaredValueForCarriageCurr">
                                                        </div>

                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label for="currency" style="font-size: 14px"
                                                                    class="pb-0 mb-0">Currency</label><br>
                                                                <label for="currency"> &nbsp;</label>
                                                                <input type="text" class="form-control form-control-sm"
                                                                    name='Currency' id="currency-input"
                                                                    placeholder="Search Currency">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label for="referenceOne" style="font-size: 14px"
                                                                    class="pb-0 mb-0">Reference #1(AWB NO.)</label> <br>
                                                                <label for="" style="font-size: 10px;"
                                                                    class="font-italic font-weight-bolder">Barcoded
                                                                    <input type="checkbox" name="barcodeIndicator"
                                                                        id="barcodeIndicator" class=""></label>
                                                                <input type="text" name="referenceOne"
                                                                    value="{{ old('referenceOne') }}"
                                                                    class="form-control form-control-sm" id="referenceOne"
                                                                    placeholder="Reference #1">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label for="referenceTwo" style="font-size: 14px"
                                                                    class="pb-0 mb-0">Reference #2(Other)</label> <br>
                                                                <label for="referenceTwo"> &nbsp;</label>
                                                                <input type="text" name="referenceTwo"
                                                                    value="{{ old('referenceTwo') }}"
                                                                    class="form-control form-control-sm " id="referenceTwo"
                                                                    placeholder="Reference #2">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="volumetricWeight">HSCode</label>
                                                                <input type="text" name="HSCode" id="hsCode"
                                                                    class="form-control form-control-sm @error('hsCode') is-invalid @enderror text-right">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="volumetricWeight">Package Volumetric
                                                                    Weight</label>
                                                                <input type="text" readonly="readonly"
                                                                    name="volumetricWeight" id="volumetricWeight"
                                                                    value="{{ old('volumetricWeight') }}"
                                                                    class="form-control form-control-sm @error('volumetricWeight') is-invalid @enderror text-right">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="chargeableWeight">Package Chargeable
                                                                    Weight</label>
                                                                <input type="text" readonly="readonly"
                                                                    name="chargeableWeight" id="chargeableWeight"
                                                                    value="0.00"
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
                                            <div class="card-body table-responsive">
                                                <table class="table table-info table-sm table-bordered display responsive">
                                                    <thead>
                                                        <th>Packages</th>
                                                        <th>Package weight</th>
                                                        <th>Volume weight</th>
                                                        <th>Chargeable Weight</th>
                                                        <th>Declared Value</th>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td class="text-right"><span id="totalPackages"></span></td>
                                                            <td class="text-right"><span id="totalPackageWeight"></span>
                                                            </td>
                                                            <td class="text-right"><span id="totalVolumeWeight"></span>
                                                            </td>
                                                            <td class="text-right"><span id="totalChargeableWeight"></span>
                                                            </td>
                                                            <td class="text-right"><span id="totalDeclaredValue"></span>
                                                            </td>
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
                        <input type="hidden" name="serviceType" id="serviceType" class="form-control form-control-sm"
                            value="{{ ucfirst($shipmentConfig['ServiceType']) }}" readonly>
                        {{-- Didcount inputs --}}


                        <input type="hidden" name="accountNo" id="accountNo" class="form-control form-control-sm" readonly>
                        <input type="hidden" name="packageId" id="packageId" class="form-control form-control-sm" readonly>
                        <input type="hidden" name="paymentTermsDisp" id="paymentTermsDisp"
                            class="form-control form-control-sm" readonly>
                        <input type="hidden" name="countryOfDestination" id="countryOfDestination"
                            class="form-control form-control-sm" readonly>
                        <input type="hidden" name="shipmentType" id="documentType" class="form-control form-control-sm"
                            readonly>
                        <input type="hidden" name="ServiceLevel" id="ServiceLevel" class="form-control form-control-sm"
                            readonly>
                        <input type="hidden" name="chgWeightDisp" id="chgWeightDisp"
                            class="form-control form-control-sm num_input" readonly='true'>
                        <input type="hidden" name="chgWeightVal" id="chgWeightVal" class="">
                        <input type="hidden" name="insurance" id="insurance" class="form-control form-control-sm num_input"
                            readonly>
                        <input type="hidden" name="insurance_rates" id="insurance_rates"
                            class="form-control form-control-sm num_input" readonly>
                        <input type="hidden" name="insurance_qty" id="insurance_qty"
                            class="form-control form-control-sm num_input" readonly>
                        <input type="hidden" class="form-control form-control-sm text-right" name="currency" id="currency"
                            readonly>
                        <input type="hidden" class="form-control form-control-sm text-right" name="paymentZone"
                            id="paymentZone" readonly>
                        <input type="hidden" class="form-control form-control-sm num_input" name="freight" id="freight"
                            readonly>
                        <input type="hidden" class="form-control form-control-sm num_input" name="freight_base"
                            id="freight_base" readonly>
                        <input type="hidden" class="form-control form-control-sm num_input" name="fsc" id="fsc"
                            readonly>
                        <input type="hidden" class="form-control form-control-sm num_input" name="fsc_rates" id="fsc_rates"
                            readonly>
                        <input type="hidden" class="form-control form-control-sm num_input" name="frt_qty" id="frt_qty"
                            readonly>
                        <input type="hidden" class="form-control form-control-sm num_input" name="frt_rates" id="frt_rates"
                            readonly>
                        <input type="hidden" class="form-control form-control-sm num_input text-right" name="insuranceDisp"
                            id="insuranceDisp" value="{{ old('insuranceDisp') }}" readonly>
                        <input type="hidden" class="form-control form-control-sm number_input num_input" name="subTotal"
                            id="subTotal" readonly>
                        <input type="hidden" class="form-control form-control-sm number_input num_input" name="vat"
                            id="vat" readonly>
                        <input type="hidden" class="form-control form-control-sm number_input num_input" name="totalPayable"
                            id="totalPayable" readonly>
                        <input type="hidden" class="form-control form-control-sm number_input num_input" name="roundAmnt"
                            id="roundAmnt" readonly>

                        <input type="hidden" name="discountAmount" id="discountAmount" value="0.00">
                        <input type="hidden" name="discountType" id="hiddenDiscountType" value="">
                        <input type="hidden" name="discountValue" id="hiddenDiscountValue" value="0.00">

                        {{-- transactionamount, netpayable --}}
                        <input type="hidden" class="form-control form-control-sm number_input num_input"
                            name="transactionAmount" id="transactionAmount" readonly>
                        <input type="hidden" class="form-control form-control-sm number_input num_input"
                            name="netAmountPayable" id="netAmountPayable" readonly>

                        <input type="hidden" class="form-control form-control-sm" name="surchargeRequired"
                            id="surchargeRequired" readonly>

                        <input type="hidden" class="form-control form-control-sm" name="surchargeType" id="surchargeType"
                            readonly>

                        <input type="hidden" class="form-control form-control-sm" name="surchargeValue" id="surchargeValue"
                            readonly>

                        <div class="row shadow-sm p-3 bg-body rounded bg-white m-2">
                            <table class="table table-striped table-hover table-sm mb-1">
                                <tbody>
                                    <!-- Payment and Shipment Type Row -->
                                    <tr>
                                        <th>Payment Term</th>
                                        <td id="paymentTermsTblDisp"></td>
                                        <th>Shipment Type</th>
                                        <td id="shipmentTblDisp"></td>
                                        <th></th>
                                        <td></td>
                                    </tr>

                                    <!-- Destination and Chargeable Weight Row -->
                                    <tr>
                                        <th>Destination Country:Zone</th>
                                        <td>
                                            <span id="destinationCountryTblDisp"></span> :
                                            <span id="zoneTblDisp"></span>
                                        </td>
                                        <th>Chargeable Weight</th>
                                        <td id="chgWeightTblDisp"></td>
                                        <td>
                                            <label for="submitToServiceProvider">Submit to Service Provider:</label>
                                            <input type="checkbox" id="submitToServiceProvider"
                                                name="submitToServiceProvider" checked="true"
                                                @cannot('bypass-sp-submission') readonly="true" onclick="return false;" @endcan>
                                            </td>
                                        </tr>

                                        <!-- Surcharge and Declared Value Row -->
                                        <tr>
                                            <th>Area Surcharge</th>
                                            <td id="areaTblSurcharge"></td>
                                            <th>Declared Value</th>
                                            <td id="declaredValueTblDisp"></td>
                                            <th>Insurance Required</th>
                                            <td id="insuranceRequiredTblDisp"></td>
                                        </tr>

                                        <!-- Waybill Row with Permissions -->
                                        <tr>
                                            <th>Enter Waybill ID</th>
                                            <td colspan="5">
                                                @canany(['create-local-waybill', 'create-import-waybill'])
                                                    @if (
                                                        ($shipmentConfig['ServiceType'] == 'Local' && auth()->user()->can('create-local-waybill')) ||
                                                            ($shipmentConfig['ServiceType'] == 'Import' && auth()->user()->can('create-import-waybill')) ||
                                                            isset($shipmentConfig['waybillNo']))
                                                        <input type="text" class="form-control form-control-sm" id="waybillno"
                                                               value="{{ old('waybillno', $shipmentConfig['waybillNo']) }}"
                                                               name="waybillno" readonly="true">
                                                    @endif
                                                @endcanany
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Submition Date</th>
                                            <td colspan="1">
                                                <input type="date" class="form-control form-control-sm" name="SubmitionDate" id="submitionDate">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                        </div>

                        <div class="row p-3 m-2">
                            <div class="col-md-6">
                                <div class="shadow-sm bg-body rounded bg-white p-3">
                                    <div class="text-center">
                                        <span
                                            class="h6 w-60 mx-auto px-4 py-1 rounded-bottom bg-primary text-white shadow-sm" id="serviceRates">Service
                                            Providers Rates In
                                            @foreach ($currency as $curr)
                                                {{ $curr->BaseCurrencyCode }}
                                            @endforeach
                                        </span>
                                        {{-- <label for="serviceTypeDropdown">Choose a Service Provider:</label> --}}
                                        <select name="serviceProviders" id="serviceProviders" style="display:none;" class="form-control form-control-sm">  <!-- Initially hidden -->
                                            <option value="">Select a provider</option>
                                            <!-- Options will be populated here -->
                                        </select>

                                    </div>

                                    <div id="service-providers">
                                        <!-- Service Providers Content -->
                                        <div id="loader" style="display: none;">Loading Rates....</div>
                                    </div>

                                </div>
                                <div class="mt-2">
                                    <div class="row">
                                        <div class="col-md-12 d-flex" id="payment_method_col">
                                            <label for="paymentmethod" class="mr-2">Payment Method</label>
                                            <select name="paymentMethod" id="paymentMethod"
                                                class="form-control form-control-sm @error('paymentMethod') is-invalid @enderror">
                                                <option value="" selected disabled></option>
                                                <option value="Account" @if (old('paymentMethod') == 'Account') selected @endif>
                                                    Account</option>
                                                <option value="Cash" @if (old('paymentMethod') == 'Cash') selected @endif>Cash
                                                </option>
                                                <option value="Cheque" @if (old('paymentMethod') == 'Cheque') selected @endif>
                                                    Cheque</option>
                                                <option value="M-Pesa" @if (old('paymentMethod') == 'M-Pesa') selected @endif>
                                                    M-Pesa</option>
                                                <option value="Card" @if (old('paymentMethod') == 'Card') selected @endif>Card
                                            </option>
                                            </select>
                        </div>
                        <div class="col-md-12 d-flex">
                            <label for="transactionID" class="mr-2">Transaction ID</label>
                            <input type="text" class="form-control form-control-sm" name="transactionID"
                                value="{{ old('transactionID') }}" id="transactionID" required>
                        </div>
                    </div>

                    <div class="col-md-12 d-flex">
                        <label for="transactionID">Attachment(s)</label>
                        <small class="muted pl-2">
                            <a class="addAttachment" type="" style="">
                                <i class="fldemo fa fa-md fa-plus"></i> Add Attachment
                            </a>
                        </small>

                    </div>
                    <div class="col-md-12">
                        <div class="input-group hdtuto control-group lst increment">
                            <input type="file" name="attachmentNames[]" class="myfrm form-control form-control-sm mr-1">
                            <input type="text" name="attachmentDescription[]"
                                class="myfrm form-control form-control-sm" placeholder="Description">
                        </div>
                        <div id="attachClone"></div>
                        <div class="clone d-none">
                            <div class="hdtuto control-group lst input-group mt-1" style="">
                                <input type="file" name="attachmentNames[]"
                                    class="myfrm form-control form-control-sm mr-1">
                                <input type="text" name="attachmentDescription[]"
                                    class="myfrm form-control form-control-sm" placeholder="Description">
                                <div class="input-group-btn">
                                    <button class="btn btn-danger btn-sm" type="button" style="">
                                        <i class="fldemo fa fa-minus"></i> </button>
                                </div>
                            </div>
                        </div>
                        {{-- <input type="hidden" name="serviceClass" id="serviceClass"> --}}
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="pricing card-deck flex-column flex-md-row mb-3">
                    <div class="card card-pricing popular shadow text-center px-3 mb-4">
                        <span class="h6 w-60 mx-auto px-4 py-1 rounded-bottom bg-primary text-white shadow-sm">Payment
                            Summary In
                            @foreach ($currency as $curr)
                                {{ $curr->BaseCurrencyCode }}
                            @endforeach
                        </span>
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
                                    <td class="text-left">SURCHARGE QUANTITY</td>
                                    <td>
                                        <span class="float-right surchargeQty"></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-left">SURCHARGE RATES</td>
                                    <td>
                                        <span class="float-right surchargeRate"></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-left">SURCHARGE</td>
                                    <td>
                                        <span class="float-right surchargeTblDisp"></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-left">HOLDING CHARGE QUANTITY</td>
                                    <td>
                                        <span class="float-right holdingChgQty"></span>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="text-left">HOLDING CHARGE RATE</td>
                                    <td>
                                        <span class="float-right holdingChgRate"></span>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="text-left">HOLDING CHARGE</td>
                                    <td>
                                        <span class="float-right holdingChgBase"></span>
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
                                <tr id="discountTr">
                                    <td class="text-left">
                                        <label><input type="checkbox" id="applyDiscount"> APPLY DISCOUNT</label>
                                        <div id="discountOptions" style="display: none;">
                                            <select id="discountType" class="form-control form-control-sm">
                                                <option value="flat">Flat Amount</option>
                                                <option value="percentage">Percentage</option>
                                            </select>
                                            <input type="number" id="discountValue" class="form-control form-control-sm"
                                                placeholder="Enter discount" min="0" step="0.01" required>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="float-right discountAmount">0.00</span>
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
                                <tr>
                                    <th style="font-size:18px">TOTAL AMOUNT PAYABLE</th>
                                    <td style="font-size:18px">
                                        <b>
                                            @foreach ($currency as $curr)
                                                {{ $curr->BaseCurrencyCode }}
                                            @endforeach
                                        </b> <span class="float-right font-weight-bold totalAmntroundTblDisp"></span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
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
    {{-- <script>
            document.getElementById('shipFromCountryOrTerritory').addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];

                // Get id and code attributes from the selected option
                const countryId = selectedOption.getAttribute('id');
                const countryCode = selectedOption.getAttribute('code');

                // Set hidden inputs with the selected option's values
                document.getElementById('shipFromCountryId').value = countryId;
                document.getElementById('shipFromCountryCode').value = countryCode;
            });
        </script> --}}

    <script>
        window.user_shipping_account = `{{ Auth::user()->userProfile->ShippingAccount }}`;
        window.user_account_type = `{{ Auth::user()->userProfile->AccountType }}`;
    </script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>

    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/smartwizard@5/dist/js/jquery.smartWizard.min.js" type="text/javascript">
    </script>
    <script src="{{ asset('js/shipment/jquery.number.min.js') }}"></script>
    <script src="{{ asset('js/shipment/validate-shipment.js') }}"></script>
    <script src="{{ asset('js/mpesa/mpesa.js') }}"></script>

    {{-- <script>
        let originalSubTotal = 0.00;
            let originalVat = 0.00;
            let originalTotal = 0.00;
            let originalRoundedTotal = 0.00;

        $(document).ready(function() {

            // Capture initial values from hidden input and DOM
            function captureOriginalTotals() {
                const totalVal = $('#totalPayable').val().replace(/,/g, '') || "0";
                const roundedVal = $('#roundAmnt').val().replace(/,/g, '') || "0";

                originalTotal = parseFloat(totalVal);
                originalRounded = parseFloat(roundedVal);

                console.log('Captured totals:', {
                    originalTotal,
                    originalRounded
                });
            }

            // Call on load and delay once for async content
            captureOriginalTotals();
            setTimeout(captureOriginalTotals, 1000);

            // Show/hide discount UI
            $('#applyDiscount').on('change', function() {
                const checked = $(this).is(':checked');
                $('#discountOptions').toggle(checked);

                if (checked) {
                    $('#discountType').val('flat');
                    $('#discountValue').val('');
                    applyDiscount();
                } else {
                    resetTotals();
                }
            });

            // Recalculate on input
            $('#discountType, #discountValue').on('input change', function() {
                if ($('#applyDiscount').is(':checked')) {
                    applyDiscount();
                }
            });

            // Apply discount logic
            function applyDiscount() {
                const discountType = $('#discountType').val();
                const discountValue = parseFloat($('#discountValue').val()) || 0;

                let discountAmount = 0;

                if (discountType === 'flat') {
                    discountAmount = discountValue;
                } else if (discountType === 'percentage') {
                    discountAmount = (discountValue / 100) * originalTotal;
                }

                // Cap at original total
                discountAmount = Math.min(discountAmount, originalTotal);
                const newTotal = originalTotal - discountAmount;
                const newRounded = Math.round(newTotal);

                // Display
                $('.discountAmount').text(discountAmount.toFixed(2));
                $('.totalPayableTblDisp').text(newTotal.toLocaleString(undefined, {
                    minimumFractionDigits: 2
                }));
                $('.totalAmntroundTblDisp').text(newRounded.toLocaleString());

                // Hidden inputs
                $('#totalPayable').val(newTotal.toFixed(2));
                $('#roundAmnt').val(newRounded.toFixed(2));
                $('#discountAmount').val(discountAmount.toFixed(2));
                $('#hiddenDiscountType').val(discountType);
                $('#hiddenDiscountValue').val(discountValue.toFixed(2));

                console.log('Discount applied:', {
                    discountType,
                    discountValue,
                    discountAmount,
                    newTotal,
                    newRounded
                });
            }

            // Reset totals
            function resetTotals() {
                $('.discountAmount').text('0.00');
                $('.totalPayableTblDisp').text(originalTotal.toLocaleString(undefined, {
                    minimumFractionDigits: 2
                }));
                $('.totalAmntroundTblDisp').text(originalRounded.toLocaleString());

                $('#totalPayable').val(originalTotal.toFixed(2));
                $('#roundAmnt').val(originalRounded.toFixed(2));
                $('#discountAmount').val('0.00');
                $('#hiddenDiscountType').val('');
                $('#hiddenDiscountValue').val('0.00');

                console.log('Reset to original:', {
                    originalTotal,
                    originalRounded
                });
            }
        });
    </script> --}}







    <script>
        let oldPackages = {!! json_encode(old('packages') ?? []) !!};
        let oldPackageSummary = {!! json_encode(old('packageSummary') ?? []) !!};

        if (oldPackages.length > 0) {
            packages = JSON.parse(oldPackages);
            let pkg_sum = JSON.parse(oldPackageSummary);
            // totalChargeableWeight = pkg_sum[0].totalChargeableWeight;
            // disable require
            $('#packageWeight').removeAttr('required')
            createPackageUI(packages);
            packageSummary();
        } else {
            $('#packageWeight').attr('required', true)

        }


        $('#reset').click(function() {
            $('#spchangePreferredProviderCode').prop("selectedIndex", 0);
            $('#spchangePreferredProviderID').val('');
            $('#spChangeReasonCode').val('');
            $('#spChangeReasonId').prop("selectedIndex", 0);
            $('#spChangeReason').val('');
        });

        $('#sp_change').click(function(e) {
            e.preventDefault();
            let selected_sp = $('#selectedsp').text();
            let val_ch = $(this).val();

            //
            $('#showsp').text(selected_sp);

            // loop through the options remove the one that is current
            // $("#spchangePreferredProviderCode option").each(function (i) {
            //     if (val_ch == selected_sp) {
            //         $("#spchangePreferredProviderCode option[value='" + val_ch + "']").remove();
            //     }
            // });
        });

        $('#spchangePreferredProviderCode').change(function() {
            let code = $('#spchangePreferredProviderCode option:selected').attr('code');
            $('#spchangePreferredProviderID').val(code);
            $('#selectedsp').text($(this).val());
        });

        $('#spChangeReasonId').change(function() {
            let code = $('#spChangeReasonId option:selected').attr('code');
            $('#spChangeReasonCode').val(code);
        });

        /*$('#chargeableWeight').val($('#packageWeight').val());
            $("input:select[name='shipFromProvinceState']")*/
        packages = ({!! json_encode(isset($product_details) ? $product_details : []) !!});

        ServiceType = `{{ ucfirst($shipmentConfig['ServiceType']) }}`;

        // console.log(ServiceType);
        // console.log("Coumtry Code:-" + Auth::user()->OfficeCode);


        if (ServiceType == 'Local' || ServiceType == 'LocalD') {
            /*rename shipto select to shipToCountryOrTerritoryLocal*/
            $("#shipToCountryOrTerritory").attr('name', 'shipToCountryOrTerritoryLocal');

            /*set shipto destination code on country code*/
            let shipTo = $('[name="shipToCountryOrTerritoryLocal"] option:selected');

            $("#shipToCountryOrTerritoryHidden").val(shipTo.val());
            $("#shipToCountryID").val(shipTo.attr('id'));
            $("#shipToCountryCode").val(shipTo.attr('code'));


            $(".shipFromProvinceStateLocal").on('change', function() {
                $("#shipFromProvinceStateID").val($("#shipFromProvinceState option:selected").attr('pr_id'));
                $("#shipFromProvinceStateCode").val($("#shipFromProvinceState option:selected").attr('code'));
            });

            $(".shipToProvinceState").on('change', function() {
                $("#shipToProvinceStateID").val($("#shipToProvinceState option:selected").attr('pr_id'));
                $("#shipToProvinceStateCode").val($("#shipToProvinceState option:selected").attr('code'));
            });
        }

        // Disable hidden inputs if service type is 'Import'
        if (ServiceType === 'Import') {
            $("#totalPayable").prop("disabled", true);
            $("#roundAmnt").prop("disabled", true);
            $("#vat").prop("disabled", true);
            $("#subTotal").prop("disabled", true);
            $("#fsc").prop("disabled", true);
            $("#fsc_rates").prop("disabled", true);
            $("#netAmountPayable").prop("disabled", true);
            $("#freight").prop("disabled", true);
            $("#freight_base").prop("disabled", true);
            $("#frt_qty").prop("disabled", true);
            $("#frt_rates").prop("disabled", true);
            $("#insurance").prop("disabled", true);
            $("#insurance_rates").prop("disabled", true);
            $("#insurance_qty").prop("disabled", true);
            $("#chgWeightDisp").prop("disabled", true);
            $("#currency").prop("disabled", true);
            // $("#paymentMethod").prop("disabled", true);
            // $("#transactionID").prop("disabled", true);
        }

        let submitToServiceProviderCheckbox = document.getElementById('submitToServiceProvider');

        // Check if the service type is 'Import' and uncheck the checkbox
        if (ServiceType === 'Import') {
            submitToServiceProviderCheckbox.checked = false;
        }

        if (ServiceType !== 'Import') {
            let shipFrom = $('#ship-from').detach();
            let shipTo = $('#ship-to').detach();
            $('#nav-s').prepend(shipTo);
            $('#nav-s').prepend(shipFrom);
            $("label[for='shippersAccountNumber']").text("Shipper's Account No.");
            $("label[for='shippersVATNo']").text("Shipper's Account No.");
            $("label[for='receiversAccountNumber']").text("Consignee Account No");
            $("label[for='receiversVATNo']").text("Consignee V.A.T No.");
            $("#shippersVATNo").attr("placeholder", "Shipper's V.A.T No");
            $("#shippersAccountNumber").attr("placeholder", "Shipper's Account No");
            $("label[for='shipToPOD']").text("Port of Discharge");
            $("#shipToPOD").attr("placeholder", "Port of Discharge");
            $("#shipFromPOL").attr("placeholder", "Port of Loading.");


        } else {
            // If you want to revert the order when service type is not 'Import'
            let shipFrom = $('#ship-from').detach();
            let shipTo = $('#ship-to').detach();
            $('#nav-s').prepend(shipFrom);
            $('#nav-s').prepend(shipTo);
            $("label[for='shippersAccountNumber']").text("Consignee Account No.");
            $("label[for='shippersVATNo']").text("Consignee V.A.T No.");
            $("label[for='receiversAccountNumber']").text("Shipper's Account No.");
            $("label[for='receiversVATNo']").text("Shipper's V.A.T No.");
            // Change the placeholder to "Shipper V.A.T No"
            $("#receiversVATNo").attr("placeholder", "Shipper V.A.T No");
            // Change the placeholder to "Consignee V.A.T No"
            $("#shippersVATNo").attr("placeholder", "Consignee V.A.T No");
            $("#shippersAccountNumber").attr("placeholder", "Consignee Account No");

            $("label[for='shipFromPOL']").text("Port of Discharge");
            $("#shipFromPOL").attr("placeholder", "Port of Discharge");

            $("label[for='shipToPOD']").text("Port of Loading");
            $("#shipToPOD").attr("placeholder", "Port of Loading");



        }

        let searchResults = [];

        $("#searchCompanyNameButton").on('click', function() {
            let search = $('#searchCompanyName').val();
            $('#searchModalResults').empty();
            $('#searchModalResults').append(`<img src="{{ asset('images/loader_min.gif') }}" >`);
            $.ajax({
                url: '/getCompanyData',
                type: 'POST',
                dataType: 'json',
                data: {
                    'query': search,
                    'UPSShipFromCode': $('#shippersAccountNumber').val(),
                    'ServiceType': (ServiceType == 'ExportManual' || ServiceType == 'Export') ? 'Export' : (
                        ServiceType == 'ImportManual' || ServiceType == 'Import') ? 'Import' : 'Local',
                    "_token": "{{ csrf_token() }}",
                },

                success: function(response) {
                    $('#searchModalResults').empty();
                    searchResults = [];
                    if ((response[0].CompanyName != null) || (response[0].CompanyName != undefined)) {
                        response.forEach(function(currentValue, index, arr) {
                            $('#searchModalResults').append(`<a href="#" onclick="searchIndex(${index})" style="text-decoration: none;">
                                            <span class="card card-sm card-body p-1 mb-1">
                                                ${currentValue.CompanyName} | ${currentValue.Country} | ${currentValue.City} | ${currentValue.PinCode} | ${currentValue.AddressLine1}
                                            </span>
                                        </a>`);
                            currentValue.index = index;
                            searchResults.push(currentValue);
                        });
                    } else {
                        $('#searchModalResults').empty();
                        $('#searchModalResults').append(
                            '<div class="alert alert-info">Company Name Not Found.</div>');
                    }
                },
                error: function(error) {
                    console.error(error);
                }
            });
        });


        $('#shipToPOD').autocomplete({
            source: function(request, response) {
                // Dynamically get the latest shipToCountryCode value each time a request is made
                const shipToCountryCode = $("#shipToCountryCode").val();
                console.log("shipToCountryCode:", shipToCountryCode); // Debugging

                $.ajax({
                    url: '/get-pol-pod/air',
                    dataType: 'json',
                    data: {
                        query: request.term,
                        includeCountry: 1,
                        includeCode: shipToCountryCode,
                    },
                    success: function(data) {

                        response(data);
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX error:", error);
                    }
                });
            },
            minLength: 1, // Minimum input length before triggering the request
            select: function(event, ui) {
                console.log("Selected Location:", ui.item); // Debugging

                // Set hidden input values based on the selected item
                $('#shipToPODCode').val(ui.item.code);
                $('#shipToPODId').val(ui.item.id);
            }
        });



        //Dynamic Switching account Number
        // let serviceType = $('#serviceType').val();
        // console.log(serviceType);
        // // Dynamically set UPSShipFromCode
        // let UPSShipFromCode = (serviceType === 'Import') ? $('#receiversAccountNumber').val() : $(
        //     '#shippersAccountNumber').val();
        // console.log("Receiver:-" + UPSShipFromCode);

        // $("#searchCompanyNameButton").on('click', function() {
        //     let search = $('#searchCompanyName').val();
        //     $('#searchModalResults').empty();
        //     $('#searchModalResults').append(`<img src="{{ asset('images/loader_min.gif') }}" >`);



        //     $.ajax({
        //         url: '/getCompanyData',
        //         type: 'POST',
        //         dataType: 'json',
        //         data: {
        //             'query': search,
        //             'UPSShipFromCode': UPSShipFromCode,
        //             'ServiceType': (serviceType === 'ExportManual' || serviceType === 'Export') ? 'Export' :
        //                 (serviceType === 'Import') ? 'Import' : 'Local',

        //             "_token": "{{ csrf_token() }}",
        //         },
        //         success: function(response) {
        //             $('#searchModalResults').empty();
        //             let searchResults = [];
        //             if (response[0].CompanyName != null || response[0].CompanyName != undefined) {
        //                 response.forEach(function(currentValue, index, arr) {
        //                     $('#searchModalResults').append(`<a href="#" onclick="searchIndex(${index})" style="text-decoration: none;">
    //                                             <span class="card card-sm card-body p-1 mb-1">
    //                                                 ${currentValue.CompanyName} | ${currentValue.Country} | ${currentValue.City} | ${currentValue.PinCode} | ${currentValue.AddressLine1}
    //                                             </span>
    //                                         </a>`);
        //                     currentValue.index = index;
        //                     searchResults.push(currentValue);
        //                 });
        //             } else {
        //                 $('#searchModalResults').empty();
        //                 $('#searchModalResults').append(
        //                     '<div class="alert alert-info">Company Name Not Found.</div>');
        //             }
        //         },
        //         error: function(error) {
        //             console.error(error);
        //         }
        //     });
        // });


        function searchIndex(id) {
            let searchIndexVal = searchResults[id];
            // console.log(searchIndexVal);
            /** FIXME: clear the input fields*/
            /*fill the input values*/
            $('#receiversAccountNumber').val(searchIndexVal.Code); /*VATNumber*/
            $('#shipToName').val(searchIndexVal.CompanyName);
            $('#shipToAddressLineOne').val(searchIndexVal.AddressLine1);
            $('#shipToAddressLineTwo').val(searchIndexVal.AddressLine2);
            $('#shipToAttentionName').val(searchIndexVal.ShipFromAttentionName);
            $('#shipToPhoneNumber').val(searchIndexVal.ContactPhoneNo); /*ContactPhoneNoCode  ContactPerson*/

            $('#shipToProvinceStateCode').val(searchIndexVal.ProvinceCode);
            $('#shipToProvinceState').val(searchIndexVal.Province);
            $('#shipToProvinceStateID').val(searchIndexVal.ProvinceID); /*ProvinceID*/
            $('#shipToCity').val(searchIndexVal.City);
            $('#shipToPostalZipCode').val(searchIndexVal.PinCode);
            $('#shipToCountryOrTerritory').val(searchIndexVal.Country).trigger('change'); /*triger chagne*/
            $('#shipToCountryCode').val(searchIndexVal.CountryCode);
            $('#shipToCountryId').val(searchIndexVal.CountryID);
            $('#shipToEmail').val(searchIndexVal.ContractEmailID);
            $('#shipToPOD').val(searchIndexVal.PortName);
            $('#shipToPODCode').val(searchIndexVal.PortCode);
            $('#shipToPODId').val(searchIndexVal.PortID);


            $('#modalBtnClose').trigger('click');
        }

        /** MULTI PACKAGE MODULE*/
        $('#addPackage').click(function(e) {
            e.preventDefault();
            addPackage();
        });

        /*Package Type on change function*/
        $('#packageType').on('change', function(e) {
            let packageType = $(this).val();

            if (packages.length >= 1) {
                swal({
                    title: "Alert !!",
                    text: "All Current Package(s) will be lost. !",
                    icon: "warning",
                    dangerMode: true,
                    buttons: ['Cancel', 'Clear']
                }).then((loosePakcages) => {
                    if (!loosePakcages) {
                        return false;
                    } else {
                        // Set package type name on change
                        let selectedOptionText = $("#packageType option:selected").text();
                        $('#packageTypeName').val(selectedOptionText);

                        // Empty the package and the summary
                        packages = [];
                        package_summary = [];
                        clearPackageSummary();

                        // Handle UI changes based on package type
                        if (packageType == '01') {
                            $('#addPackage').hide(2000);
                            $('#packageQuantity').val('1').attr('readonly', 'true');
                            $('#packageLength').val('0.00').attr('readonly', 'true');
                            $('#packageWidth').val('0.00').attr('readonly', 'true');
                            $('#packageHeight').val('0.00').attr('readonly', 'true');
                            $('#packageWeight').val('0.00');
                            $('#volumetricWeight').val('0.000');
                            $('#chargeableWeight').val('0.00');
                            $('#declaredValueForCarriage').val('0.00');
                            $('#chgWeightTblDisp').text('0.0 KGS');
                        } else {
                            $('#addPackage').show();
                            $('#packageQuantity').val('1').removeAttr('readonly');
                            $('#packageLength').val('0.00').removeAttr('readonly');
                            $('#packageWidth').val('0.00').removeAttr('readonly');
                            $('#packageHeight').val('0.00').removeAttr('readonly');
                            $('#packageWeight').val('0.00');
                            $('#volumetricWeight').val('0.000');
                            $('#chargeableWeight').val('0.00');
                            $('#declaredValueForCarriage').val('0.00');
                            $('#chgWeightTblDisp').text('0.0 KGS');
                        }

                        // Empty the displayed packages
                        $('#displayPackages').empty();
                    }
                });
            } else {
                // Set package type name on change
                let selectedOptionText = $("#packageType option:selected").text();
                $('#packageTypeName').val(selectedOptionText);

                if (packageType == '01') {
                    $('#addPackage').hide(2000);
                    $('#packageQuantity').val('1').attr('readonly', 'true');
                    $('#packageLength').val('0.00').attr('readonly', 'true');
                    $('#packageWidth').val('0.00').attr('readonly', 'true');
                    $('#packageHeight').val('0.00').attr('readonly', 'true');
                    $('#packageWeight').val('0.50');
                    $('#volumetricWeight').val('0.000');
                    $('#chargeableWeight').val('0.50');
                    $('#declaredValueForCarriage').val('0.00');
                    $('#chgWeightTblDisp').text('0.0 KGS');
                } else {
                    $('#addPackage').show();
                    $('#packageQuantity').removeAttr('readonly');
                    $('#packageLength').removeAttr('readonly');
                    $('#packageWidth').removeAttr('readonly');
                    $('#packageHeight').removeAttr('readonly');
                }
            }
        });


        /*Append packages*/
        $('form').on('submit', function() {
            let stringPackages = packages.length > 0 ? JSON.stringify(packages) : oldPackages;
            let string_package_summary = package_summary.length > 0 ? JSON.stringify(package_summary) :
                oldPackageSummary;

            $("<input>").attr({
                'type': 'hidden',
                'name': 'packages'
            }).val(stringPackages).appendTo(this);

            $("<input>").attr({
                'type': 'hidden',
                'name': 'packageSummary'
            }).val(string_package_summary).appendTo(this);
        });

        /**? get user's bank charges*/
        let bank_charges = `{{ $user->bankCharges() }}`;


        /* $('#paymentMethod').on('change', function() {
             Clear the transaction id val
                $('#transactionID').val('');*/
        /*Get the transaction more choice
            choice = $(this).val();

            if(choice == "Card") {
                processTransactionCharges();
            }else if(choice == "Account"){
                $('#transactionID').val($('#shippersAccountNumber').text());
            }else{
                reverseTransactionCharges();
            }
        });*/


        let init = 1;
        let max_fields = 3;
        $(".addAttachment").click(function() {
            var lsthmtl = $(".clone").html();
            if (init < max_fields) {
                $("#attachClone").before(lsthmtl);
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
    <script>
        $(document).ready(function() {
            // Initialize discount options as hidden
            $('#discountOptions').hide();

            // Toggle discount options visibility
            $('#applyDiscount').on('change', function() {
                const isChecked = $(this).is(':checked');
                $('#discountOptions').toggle(isChecked);
                if (isChecked) {
                    $('#discountType').val('flat');
                    $('#hiddenDiscountType').val('flat');
                    $('#discountValue').val('');
                    $('#hiddenDiscountValue').val('0.00');
                    $('#discountAmount').val('0.00');
                    $('.discountAmount').text('0.00');
                } else {
                    $('#discountType').val('');
                    $('#hiddenDiscountType').val('');
                    $('#discountValue').val('');
                    $('#hiddenDiscountValue').val('0.00');
                    $('#discountAmount').val('0.00');
                    $('.discountAmount').text('0.00');
                }
            });

            // // Update discount data on type/value change
            // $('#discountType, #discountValue').on('change input', function() {
            //     if ($('#applyDiscount').is(':checked')) {
            //         const discountType = $('#discountType').val();
            //         const discountValue = parseFloat($('#discountValue').val()) || 0.00;
            //         const subTotal = parseFloat($('#subTotal').val()) || 0.00;
            //         let discountAmount = 0.00;

            //         // Calculate discountAmount client-side
            //         if (discountType === 'flat') {
            //             discountAmount = discountValue;
            //         } else if (discountType === 'percentage') {
            //             discountAmount = (discountValue / 100) * subTotal;
            //         }

            //         // Cap discount at subTotal
            //         if (discountAmount > subTotal) {
            //             // Update hidden inputs and UI
            //             $('#hiddenDiscountType').val(discountType);
            //             $('#hiddenDiscountValue').val(discountValue.toFixed(2));
            //             $('#discountAmount').val(discountAmount.toFixed(2));
            //             discountAmount = subTotal;
            //             $('#discountValue').val(discountType === 'flat' ? subTotal : 100);
            //         }

            //         $('.discountAmount').text(discountAmount.toFixed(2));
            //     }
            // });
        });
    </script>

@endsection
