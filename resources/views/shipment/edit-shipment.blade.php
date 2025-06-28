@extends('layouts.app')

@section('title', 'Edit Shipment')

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
            {{-- <button class="btn btn-warning btn-sm float-right" id="reset-btn" type="button">Reset Shipment</button>
        --}}
        </div>
        <div class="col text-center">
            <h3 class="border border-info rounded">{{ ucfirst($shipmentConfig['ServiceType']) }} Shipment</h3>
        </div>
        <div class="col">
            {{-- @if ($user->userProfile->canCreateShipment() && $shipment_package->ShipmentStatus == 'Submitted')
        <a href="{{ route('shipment.create') }}" class="btn btn-primary btn-sm ml-1"><i class="icon-plus"></i>
            New</a>
        @endif --}}
            <a href="/shipment" class="btn btn-info btn-sm float-right ml-1">Home</a>
        </div>
    </div>
    <form id="shipment" role="form" method="POST"
        action="@if ($copy) {{ route('shipment.store') }} @else {{ route('shipment.update', [$shipment_package->Id]) }} @endif"
        enctype="multipart/form-data">
        @csrf
        @if (!$copy)
            @method('PUT')
        @endif
        <input type="hidden" name="process" value="{{ old('process', Request::get('process')) }}">
        <div id="smartwizard">
            <ul class="nav" id="nav-s" style="height:550%;">
                <li class="nav-item" id="ship-from" style="height:55px;">
                    <a href="#step-1" class="nav-link">
                        <img src="/images/icons/aeroplane_takeoff.png" class="img-fluid rounded-circle" width="35px"
                            alt="Aeroplane Takeoff">
                        &nbsp;<small>Ship From</small></a>
                </li>
                <li class="nav-item" id="ship-to" style="height:55px;"><a href="#step-2" class="nav-link">
                        <img src="/images/icons/aeroplane_landing.png" class="img-fluid rounded-circle" width="35px"
                            alt="Aeroplane Takeoff">
                        &nbsp;<small>Ship To</small></a></li>
                <li class="nav-item" style="height:55px;"><a href="#step-3" class="nav-link">
                        <img src="/images/icons/product_icon.png" class="img-fluid rounded-circle" width="35px"
                            alt="Aeroplane Takeoff">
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
                        <div class="col col-md-6">
                            <div>
                                <div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="shippersAccountNumber">Shiper's Account No.</label>
                                            <input type="text"
                                                class="form-control form-control-sm @error('shippersAccountNumber') is-invalid @enderror"
                                                name="shippersAccountNumber" id="shippersAccountNumber"
                                                aria-label="Ship From Name"
                                                value="{{ old('shippersAccountNumber', $ship_from_party_details->UPSAccountNumber) }}"
                                                placeholder="Shiper's Account No.">
                                            @error('shippersAccountNumber')
                                                <span class="invalid-feedback">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                            <span id="msg_shiper_account_number" class="text-danger text-sm"></span>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="shippersVATNo">Shipper's V.A.T No.</label>
                                                <input type="text" class="form-control form-control-sm "
                                                    value="{{ old('shippersVATNo', $ship_from_party_details->VATNumber) }}"
                                                    name="shippersVATNo" id="shippersVATNo" aria-label="V.A.T Number"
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
                                </div>
                            </div>

                        </div>
                        <div class="col col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="shipFromCountryOrTerritory">Payment Terms<span
                                                style="color: red">*</span></label>
                                        {{-- {{ dd($shipment_package) }} --}}
                                        <select name="paymentTerms" class="form-control form-control-sm p-1"
                                            id="paymentTerms">
                                            <option value="P/P" @if ($shipment_package->PaymentTerms == 'P/P') selected @endif>
                                                Freight Prepaid</option>
                                            @if (Auth::user()->userProfile->AccountType == 'CUSTOMER')
                                                <option value="F/D" @if ($shipment_package->PaymentTerms == 'F/D') selected @endif>
                                                    Freight Domicile</option>
                                                {{-- <option value="P/C" @if ($shipment_package->PaymentTerms == 'F/C') selected
                                            @endif>Freight Collect</option> --}}
                                            @endif
                                        </select>
                                        <input type="hidden" name="paymentTermsName">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    {{-- <div class="form-group">
                                        <label for="shipFromCountryOrTerritory">Country or Territory<span
                                                style="color: red">*</span></label>
                                        <br>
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
                                    </div> --}}
                                    <div id="shipFromCountryOrTerritoryCol">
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
                                                    <option value="{{ old('shipFromCountry', $country->CountryName) }}"
                                                        id="{{ $country->CountryID }}" code="{{ $country->CountCode }}"
                                                        isd="{{ $country->ISDCode }}"
                                                        surcharge_criteria="{{ $country->SurchargeBasedOn ?? 'null' }}"
                                                        @if (old('shipFromCountryOrTerritory', $ship_from_party_details->Country) == $country->CountryName) selected @endif>
                                                        {{ $country->CountryName }}
                                                    </option>
                                                @empty
                                                    <option value="" disabled>No Country Data</option>
                                                @endforelse
                                            </select>


                                            <input type="hidden" name="shipFromCountryId" id="shipFromCountryId"
                                                value="{{ old('shipFromoCountryId', $ship_from_party_details->CountryID) }}">

                                            <input type="hidden" name="shipFromCountryCode" id="shipFromCountryCode"
                                                value="{{ old('shipFromCountryCode', $ship_from_party_details->CountryCode) }}">

                                            <span id="msg_ship_from_country_territory" class="text-danger text-sm"></span>

                                            @error('shipFromCountryOrTerritory')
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
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipFromName"> Full Name or Company Name<span
                                        style="color: red">*</span></label>
                                <input type="text"
                                    value="{{ old('shipFromName', $ship_from_party_details->CompanyName) }}"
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
                                    value="{{ old('shipFromAttentionName', $ship_from_party_details->ShipFromAttentionName) }}"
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
                                <label for="shipFromAddressLineOne">Address Line One<span
                                        style="color: red">*</span></label>
                                <input value="{{ old('shipFromAddressLineOne', $ship_from_party_details->AddressLine1) }}"
                                    class="form-control form-control-sm @error('shipFromAddressLineOne') is-invalid @enderror"
                                    name="shipFromAddressLineOne" id="shipFromAddressLineOne"
                                    aria-label="Ship From Address Line One"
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
                                value="{{ old('shipFromEmail', $ship_from_party_details->ContractEmailID) }}"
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
                                <label for="shipFromAddressLineTwo">Address Line Two</label>
                                <input value="{{ old('shipFromAddressLineTwo', $ship_from_party_details->AddressLine2) }}"
                                    class="form-control form-control-sm @error('shipFromAddressLineTwo') is-invalid @enderror"
                                    name="shipFromAddressLineTwo" id="shipFromAddressLineTwo"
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
                                </div>
                                <div class="col-md-8">
                                    <label for="shipFromPhoneNumber">Phone Number <span
                                            style="color: red">*</span></label>
                                    <input type="text"
                                        class="form-control form-control-sm number_input @error('shipFromPhoneNumber') is-invalid @enderror"
                                        value="{{ old('shipFromPhoneNumber', $ship_from_party_details->ContactPhoneNo) }}"
                                        name="shipFromPhoneNumber" id="shipFromPhoneNumber"
                                        aria-label="Ship From Phone Number" placeholder="Ship From Phone Number">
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
                                <div class="col-md-4">
                                    {{-- shipFromCity --}}
                                    <div class="">
                                        <div class="form-group">
                                            <label for="shipFromCity">City <span style="color: red"
                                                    id="shipFromCityRequired">*</span></label>
                                            <input type="text"
                                                class="form-control form-control-sm @error('shipFromCity') is-invalid @enderror"
                                                value="{{ old('shipFromCity', $ship_from_party_details->City) }}"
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
                                <div class="col-md-4">
                                    <div class="">
                                        <div class="form-group">
                                            <label for="shipFromPOL">Port of Loading <span style="color: red"
                                                    id="shipFromPOLRequired">*</span></label>
                                            <input type="text"
                                                class="form-control form-control-sm @error('shipFromPOL') is-invalid @enderror"
                                                value="{{ old('shipFromCity', $ship_from_party_details->PortName) }}"
                                                name="shipFromPOL" id="shipFromPOL" aria-label="Ship From POL"
                                                placeholder="Ship Port Of Loading">
                                            <input type="hidden" name="shipFromPOLCode"
                                                value="{{ old('shipFromPOLCode', $ship_from_party_details->PortCode) }}"
                                                id="shipFromPOLCode">
                                            <input type="hidden" name="shipFromPOLId"
                                                value="{{ old('shipFromPOLId', $ship_from_party_details->PortID) }}"
                                                id="shipFromPOLId">
                                            <span id="msg_ship_from_city" class="text-danger text-sm"></span>
                                            @error('shipFromPOL')
                                                <span class="invalid-feedback">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="shipFromProvinceState">Province / State
                                            <i style="color: red" class="d-none" id="shipFromProvinceStateRequired">*</i>
                                        </label>
                                        {{-- <input type="text"
                                        class="form-control form-control-sm @error('shipFromProvinceState') is-invalid @enderror"
                                        value="{{ old('shipFromProvinceState', $ship_from_party_details->Province) }}"
                                        name="shipFromProvinceState" id="shipFromProvinceState"
                                        placeholder="Ship From Province"> --}}
                                        @if ($shipmentConfig['ServiceType'] == 'Local' || $shipmentConfig['ServiceType'] == 'LocalD')
                                            <select name="shipFromProvinceState" id="shipFromProvinceState"
                                                class="form-control form-control-sm shipFromProvinceStateLocal" required>
                                                <option disabled selected>Select Province</option>
                                                @foreach ($localLocations as $localLocation)
                                                    <option value="{{ $localLocation->Name }}"
                                                        pr_id="{{ $localLocation->Id }}"
                                                        code="{{ $localLocation->Code }}"
                                                        @if (old('shipFromProvinceState', $ship_from_party_details->Province) == $localLocation->Name) selected @endif>
                                                        {{ ucwords(strtolower($localLocation->Name)) }}</option>
                                                @endforeach
                                            </select>
                                        @else
                                            <input type="text" name="shipFromProvinceState"
                                                class="form-control form-control-sm
                                                @error('shipFromProvinceState') is-invalid @enderror"
                                                value="{{ old('shipFromProvinceState', $ship_from_party_details->Province) }}"
                                                id="shipFromProvinceState" placeholder="Ship From Province">
                                        @endif
                                        <input type="hidden" name="shipFromProvinceStateID"
                                            value="{{ old('shipFromProvinceStateID', $ship_from_party_details->ProvinceID) }}"
                                            id="shipFromProvinceStateID">
                                        <input type="hidden" name="shipFromProvinceStateCode"
                                            value="{{ old('shipFromProvinceStateCode', $ship_from_party_details->ProvinceCode) }}"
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
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="shipFromPostalZipCode">Postal/Zip Code <span style="color: red"
                                                class="d-none" id="shipFromPostalZipCodeRequired">*</span></label>
                                        <input type="text"
                                            class="form-control form-control form-control-sm @error('shipFromPostalZipCode') is-invalid @enderror"
                                            value="{{ old('shipFromPostalZipCode', $ship_from_party_details->PinCode) }}"
                                            name="shipFromPostalZipCode" id="shipFromPostalZipCode"
                                            aria-label="Ship From Postal Code" placeholder="Ship From Postal/Zip Code">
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
                                    <label for="receiversAccountNumber">Receivers's Account No.</label>
                                    <input type="text"
                                        value="{{ old('receiversAccountNumber', $ship_to_party_details->UPSAccountNumber) }}"
                                        class="form-control form-control-sm @error('receiversAccountNumber') is-invalid @enderror"
                                        name="receiversAccountNumber" id="receiversAccountNumber"
                                        aria-label="Ship From Name" placeholder="Account No." autofocus>
                                    @error('receiversAccountNumber')
                                        <span class="invalid-feedback">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    <span id="msg_receivers_account_number" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-6">
                                    <div class="">
                                        <label for="receiversVATNo">Receiver's V.A.T No.</label>
                                        <input type="text" class="form-control form-control-sm" name="receiversVATNo"
                                            value="{{ old('receiversVATNo', $ship_to_party_details->VATNumber) }}"
                                            id="receiversVATNo" aria-label="Ship From Phone Number"
                                            placeholder="Receiver's VAT No">
                                        <span id="msg_receivers_vat_no" class="text-danger text-sm"></span>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-md-6">
                            <div id="shipToCountryOrTerritoryCol">
                                <div class="">
                                    <label for="shipToCountryOrTerritory">Country or Territory<span
                                            style="color: red">*</span></label>
                                    {{-- {{dd($ship_to_party_details)}} --}}
                                    <select class="custom-select form-control-sm" name="shipToCountryOrTerritory"
                                        id="shipToCountryOrTerritory"
                                        @if ($shipmentConfig['ServiceType'] == 'Local' || $shipmentConfig['ServiceType'] == 'LocalD') readonly="readonly" disabled @endif>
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
                                                    @if (old('shipToCountryOrTerritory', $ship_to_party_details->Country) == $country->CountryName) selected @endif>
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
                                        value="{{ old('shipToCountryID', $ship_to_party_details->CountryID) }}">
                                    <input type="hidden" name="shipToCountryCode" id="shipToCountryCode"
                                        value="{{ old('shipToCountryCode', $ship_to_party_details->CountryCode) }}">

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
                                    class="form-control form-control-sm @error('shipToName')
                                    is-invalid @enderror"
                                    name="shipToName" id="shipToName"
                                    value="{{ old('shipToName', $ship_to_party_details->CompanyName) }}"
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
                                    value="{{ old('shipToAttentionName', $ship_to_party_details->ShipFromAttentionName) }}"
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
                                <label for="shipToAddressLineOne">Address Line One<span
                                        style="color: red">*</span></label>
                                <input value="{{ old('shipToAddressLineOne', $ship_to_party_details->AddressLine1) }}"
                                    class="form-control form-control-sm @error('shipToAddressLineOne')
                                    is-invalid @enderror"
                                    name="shipToAddressLineOne" id="shipToAddressLineOne"
                                    aria-label="Ship From Address Line"
                                    placeholder="The Ship To street address including name and number ">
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
                                    value="{{ old('shipToEmail', $ship_to_party_details->ContractEmailID) }}"
                                    id="shipToEmail">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shipToAddressLineTwo">Address Line Two</label>
                                <input value="{{ old('shipToAddressLineTwo', $ship_to_party_details->AddressLine2) }}"
                                    class="form-control form-control-sm" name="shipToAddressLineTwo"
                                    id="shipToAddressLineTwo" aria-label="Ship To Address Line Two"
                                    placeholder="Alternative Ship To street address including name and number ">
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
                                        value="{{ old('shipToPhoneNumber', $ship_to_party_details->ContactPhoneNo) }}"
                                        name="shipToPhoneNumber" id="shipToPhoneNumber"
                                        aria-label="Ship From Phone Number" placeholder="Ship To Phone Number">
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
                                            <input type="text" class="form-control form-control-sm" name="shipToCity"
                                                id="shipToCity"
                                                value="{{ old('shipToCity', $ship_to_party_details->City) }}"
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
                                <div class="col-md-4">

                                    <div id="shipToCityCol">
                                        <div class="form-group">
                                            <label for="shipToPOD">Port of Discharge <span style="color: red"
                                                    id="shipToPODRequired">*</span></label>
                                            <input type="text" class="form-control form-control-sm" name="shipToPOD"
                                                id="shipToPOD"
                                                value="{{ old('shipToPOD', $ship_to_party_details->PortName) }}"
                                                aria-label="Ship To City" placeholder="Ship To POD">
                                            {{-- <input type="hidden" name="shipToPODCode"
                                                value="{{ old($ship_to_party_details->PortCode) }}" id="shipToPODCode">
                                            <input type="hidden" name="shipToPODId"
                                                value="{{ old($ship_to_party_details->PortID) }}" id="shipToPODId"> --}}
                                            <input type="hidden" name="shipToPODCode"
                                                value="{{ old('shipToPODCode', $ship_to_party_details->PortCode ?? '') }}"
                                                id="shipToPODCode">

                                            <input type="hidden" name="shipToPODId"
                                                value="{{ old('shipToPODId', $ship_to_party_details->PortID ?? '') }}"
                                                id="shipToPODId">

                                            <span id="msg_ship_to_city" class="text-danger text-sm"></span>
                                            @error('shipToPOD')
                                                <span class="invalid-feedback">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4" id="shipToProvinceStateCol">
                                    <div class="form-group">
                                        <label for="shipToProvinceState">Province / State
                                            <span style="color: red" class="d-none"
                                                id="shipToProvinceStateRequired">*</span></label>
                                        {{-- <input type="text" class="form-control form-control-sm"
                                        value="{{ old('shipToProvinceState', $ship_to_party_details->Province) }}"
                                        name="shipToProvinceState" id="shipToProvinceState"
                                        placeholder="Province/State"> --}}
                                        @if ($shipmentConfig['ServiceType'] == 'Local' || $shipmentConfig['ServiceType'] == 'LocalD')
                                            <select name="shipToProvinceState" id="shipToProvinceState"
                                                class="form-control shipToProvinceState" required>
                                                <option disabled selected>Select Province</option>
                                                @foreach ($localLocations as $localLocation)
                                                    <option value="{{ $localLocation->Name }}"
                                                        pr_id="{{ $localLocation->Id }}"
                                                        code="{{ $localLocation->Code }}"
                                                        @if (old('shipToProvinceState', $ship_to_party_details->Province) == $localLocation->Name) selected @endif>
                                                        {{ ucwords(strtolower($localLocation->Name)) }}</option>
                                                @endforeach
                                            </select>
                                        @else
                                            <input type="text" class="form-control form-control-sm"
                                                value="{{ old('shipToProvinceState', $ship_to_party_details->Province) }}"
                                                name="shipToProvinceState" id="shipToProvinceState"
                                                placeholder="Province/State">
                                        @endif
                                        <input type="hidden" name="shipToProvinceStateID"
                                            value="{{ old('shipToProvinceStateID', $ship_to_party_details->ProvinceID) }}"
                                            id="shipToProvinceStateID">
                                        <input type="hidden" name="shipToProvinceStateCode"
                                            value="{{ old('shipToProvinceStateCode', $ship_to_party_details->ProvinceCode) }}"
                                            id="shipToProvinceStateCode">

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
                                        <label for="shipToPostalZipCode">Postal/Zip Code <span style="color: red"
                                                class="d-none" id="shipToPostalZipCodeRequired">*</span></label>
                                        <input type="text" class="form-control form-control-sm"
                                            name="shipToPostalZipCode"
                                            value="{{ old('shipToPostalZipCode', $ship_to_party_details->PinCode) }}"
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
                    <div class="row">
                        <div class="col-md-6">
                            <!-- Shipment Description -->
                            <div class="row">
                                <label for="descriptionOfGoods" class="control-label col-md-4">Shipment
                                    Description
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="col-md-8">
                                    <input type="text"
                                        value="{{ old('descriptonOfGoods', $shipment_package->GoodDescription) }}"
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
                                                <a href="#" class="btn btn-sm btn-outline-success updatePackage"
                                                    onclick="updatePackage(this.id);">
                                                    Add / Update Package
                                                </a>
                                            </div>
                                        </div>
                                        <div class="card-body pt-1 pb-0">
                                            <fieldset class="package rounded">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <label for="packageType">Package Type<span
                                                                style="color: red">*</span></label>
                                                        <select
                                                            class="form-control form-control-sm p-1 @error('packageType') is-invalid @enderror"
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
                                                            onkeyup="if((this.value < 0) || (this.value == 0)){this.value = 1}"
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
                                                                <input type="text" min=""
                                                                    class="form-control form-control-sm  text-right"
                                                                    value="{{ old('packageWeight') }}"
                                                                    {{--
                                                                onchange="if((this.value < 0.50)){this.value = 0.50}"
                                                                --}} placeholder=""
                                                                    name="packageWeight" id="packageWeight">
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
                                                            placeholder="" name="packageLength" id="packageLength"
                                                            min="1.00" value="{{ old('packageLength') }}">
                                                        <span id="msg_package_length" class="text-danger text-sm"></span>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="width">Width (CM)</label>
                                                        <input type="text"
                                                            class="form-control form-control-sm number_input  @error('packageWidth') is-invalid @enderror num_input"
                                                            placeholder="" min="1.00"
                                                            value="{{ old('packageWidth') }}" name="packageWidth"
                                                            id="packageWidth">
                                                        <span id="msg_package_width" class="text-danger text-sm"></span>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="height">Height (CM)</label>
                                                        <input type="text"
                                                            class="form-control form-control-sm number_input  @error('packageHeight') is-invalid @enderror num_input"
                                                            placeholder="" name="packageHeight" id="packageHeight"
                                                            min="1.00" value="{{ old('packageHeight') }}">
                                                        <span id="msg_package_height" class="text-danger text-sm"></span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col col-md-3 ">
                                                        <label for="" style="font-size: 14px"
                                                            class="pb-0 mb-0">Declared
                                                            Value{{ $shipmentConfig['ServiceType'] == 'Local' || $shipmentConfig['ServiceType'] == 'LocalD' ? '(KES)' :  ( $shipment_package->TotalDeclaredValueCurr) }}<span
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
                                                            name="declaredValueForCarriageCurr"
                                                            value="{{ old('declaredValueForCarriageCurr') }}">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="currency" style="font-size: 14px"
                                                                class="pb-0 mb-0">Currency</label>
                                                            <input type="text" class="form-control form-control-sm"
                                                                name='Currency' id="currency-input">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="referenceOne" style="font-size: 14px"
                                                                class="pb-0 mb-0">Reference #1(AWB NO.)</label>
                                                            <label for="" style="font-size: 10px;"
                                                                class="font-italic font-weight-bolder">Barcoded <input
                                                                    type="checkbox" name="barcodeIndicator"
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
                                                        <td class="text-right"><span id="totalPackageWeight"></span></td>
                                                        <td class="text-right"><span id="totalVolumeWeight"></span></td>
                                                        <td class="text-right"><span id="totalChargeableWeight"></span>
                                                        </td>
                                                        <td class="text-right"><span id="totalDeclaredValue"></span></td>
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

                    <input type="hidden" name="accountNo" id="accountNo" class="form-control form-control-sm" readonly>
                    <input type="hidden" name="packageId" id="packageId" class="form-control form-control-sm" readonly>
                    <input type="hidden" name="paymentTermsDisp" id="paymentTermsDisp"
                        class="form-control form-control-sm" readonly>
                    <input type="hidden" name="countryOfDestination" id="countryOfDestination"
                        class="form-control form-control-sm" readonly>
                    <input type="hidden" name="shipmentType" id="shipmentType" class="form-control form-control-sm"
                        readonly>
                    <input type="hidden" name="ServiceLevel" id="ServiceLevel" class="form-control form-control-sm"
                        readonly>
                    <input type="hidden" name="chgWeightDisp" id="chgWeightDisp"
                        class="form-control form-control-sm num_input" readonly='true'>
                    <input type="hidden" name="chgWeightVal" id="chgWeightVal" class="">
                    <input type="hidden" name="insurance" id="insurance" class="form-control form-control-sm num_input"
                        readonly>

                    <input type="hidden" class="form-control form-control-sm text-right" name="currency" id="currency"
                        readonly>
                    <input type="hidden" class="form-control form-control-sm text-right" name="paymentZone"
                        id="paymentZone" readonly>
                    <input type="hidden" class="form-control form-control-sm num_input" name="freight" id="freight"
                        readonly>
                    <input type="hidden" class="form-control form-control-sm num_input" name="fsc" id="fsc"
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
                    {{-- outer row --}}
                    <div class="row shadow-sm p-3 bg-body rounded bg-white m-2">
                        @php
                            $sl = in_array('PRIORITY', explode('_', $shipment_package->ServiceLevel))
                                ? 'PRIORITY'
                                : 'ECONOMY';
                        @endphp

                        {{-- @if ($shipmentConfig['ServiceType'] == 'Local' || $shipmentConfig['ServiceType'] == 'LocalD')
                            <select type="hidden" name="serviceClassToggle" id="serviceClassToggle"
                                class="form-control form-control-sm disabled" readonly="true">
                                <option value="ECONOMY" selected>ECONOMY</option>
                            </select>
                        @else
                            <select type="hidden" name="serviceClassToggle" id="serviceClassToggle"
                                class="form-control form-control-sm disabled">
                                <option value="PRIORITY" @if ($sl == 'PRIORITY') selected @endif>PRIORITY
                                </option>
                                <option value="ECONOMY" @if ($sl == 'ECONOMY') selected @endif>ECONOMY
                                </option>
                            </select>
                        @endif --}}

                        <input type="hidden" name="serviceClass" id="serviceClass">
                        {{-- <table class="table table-striped table-hover table-sm mb-1">

                            <tr>
                                <th>Payment Term</th>
                                <td id="paymentTermsTblDisp"></td>
                                <th>Shipment Type</th>
                                <td id="shipmentTblDisp"> </td>
                                <th></th>
                                <td></td>
                            </tr>
                            <tr>
                                <th>Destination Country:Zone</th>
                                <td>
                                    <span id="destinationCountryTblDisp"></span> :
                                    <span id="zoneTblDisp"></span>
                                </td>
                                <th>Chargeable Weight</th>
                                <td id="chgWeightTblDisp"></td>
                                <td>
                                    <label for="submitToServiceProvider">Submit to Service Provider : </label>
                                    <input type="checkbox" class="" id="submitToServiceProvider"
                                        name="submitToServiceProvider" checked="true"
                                        @cannot('bypass-sp-submission')
                                               readonly="true"
                                           onclick="return false;"
                                        @endcan>
                                </td>
                            </tr>
                            <tr>
                                <th>Area Surcharge</th>
                                <td id="areaTblSurcharge"></td>

                                <th>Declared Value</th>
                                <td id="declaredValueTblDisp"></td>
                                <th>Insurance Required</th>
                                <td id="insuranceRequiredTblDisp"></td>
                            </tr>

                        </table> --}}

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
                                                        <input type="text" class="form-control form-control-sm" readonly id="waybillno"
                                                               value="{{ old('waybillno', $shipmentConfig['waybillNo']) }}"
                                                               name="waybillno">
                                                    @endif
                                                @endcanany
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Submition Date</th>
                                            <td colspan="1">
                                                <input type="date" class="form-control form-control-sm" name="SubmitionDate"
                                                value="{{ old('SubmitionDate', \Carbon\Carbon::parse($shipment_package->UPSSubmitDate)->format('Y-m-d')) }}">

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
                                    <!-- Hidden Inputs for Selected Service Provider -->
                                        <input type="hidden" id="hiddenServiceProviderId" name="ServiceProviderID" value="{{ $shipment_package->ServiceProviderID }}">
                                        <input type="hidden" id="hiddenServiceProviderCode" name="ServiceProviderCode" value="{{ $shipment_package->ServiceProviderCode }}">
                                </div>

                                <div id="service-providers">
                                    <!-- Service Providers Content -->
                                    <div id="loader" style="display: none;">Loading Rates....</div>
                                </div>

                            </div>

                            <div class="mt-2">
                                <div class="row">
                                    <!-- Payment Method -->
                                    <div class="col-md-12" id="payment_method_col">

                                        <label for="paymentMethod">Payment Method</label>
                                        <select name="paymentMethod" id="paymentMethod"
                                            class="form-control form-control-sm @error('paymentMethod') is-invalid @enderror">
                                            <option value="" selected disabled></option>
                                            {{-- @if ($user->userProfile->AccountType != 'Agent') --}}
                                            <option value="Account" @if (old('paymentMethod', $payment_details->PaymentMode) == 'Account') selected @endif>
                                                Account</option>
                                            {{-- @endif --}}
                                            <option value="Cash" @if (old('paymentMethod', $payment_details->PaymentMode) == 'Cash') selected @endif>Cash
                                            </option>
                                            <option value="Cheque" @if (old('paymentMethod', $payment_details->PaymentMode) == 'Cheque') selected @endif>
                                                Cheque</option>
                                            <option value="M-Pesa" @if (old('paymentMethod', $payment_details->PaymentMode) == 'M-Pesa') selected @endif>
                                                M-Pesa</option>
                                            <option value="Card" @if (old('paymentMethod', $payment_details->PaymentMode) == 'Card') selected @endif>Card
                                        </option>
                                        </select>
                    </div>
                    <!-- Transaction ID -->
                    <div class="col-md-12">
                        <label for="transactionID">Transaction ID</label>
                        <input type="text" class="form-control form-control-sm" name="transactionID"
                            value="{{ old('transactionID', $payment_details->RefNo) }}" id="transactionID" required>
                    </div>
                </div>

                <div class="row">
                    <!-- Attachments -->
                    <div class="col-md-12 mb-2 d-flex align-items-center">
                        <label for="attachments" class="mb-0 mr-2">Attachment(s)</label>
                        <small class="text-muted">
                            <a class="addAttachment" style="cursor:pointer;">
                                <i class="fldemo fa fa-md fa-plus"></i> Add Attachment
                            </a>
                        </small>
                    </div>
                    <div class="col-md-12">
                        <ul class="list-unstyled mb-0">
                            {{-- @if (!$copy) --}}
                            @forelse ($shipment_documents as $document)
                                <li>
                                    {{ $document->Name }}
                                    <a href="/azure/Others/{{ basename($document->FilePath) }}" target="_blank">
                                        <span class="mdi mdi-download" data-toggle="tooltip" title="Preview"></span>
                                    </a>
                                </li>
                            @empty
                                <li>No attachments available.</li>
                            @endforelse
                            {{-- @endif --}}
                        </ul>
                    </div>
                </div>

                <div class="row">
                    <!-- File Upload -->
                    <div class="col-md-12 mb-2">
                        <div class="input-group hdtuto control-group lst increment">
                            <input type="file" name="attachmentNames[]"
                                class="myfrm form-control form-control-sm mr-1">
                            <input type="text" name="attachmentDescription[]"
                                class="myfrm form-control form-control-sm" placeholder="Description">
                        </div>
                        <div id="attachClone"></div>
                        <div class="clone d-none">
                            <div class="hdtuto control-group lst input-group mt-1">
                                <input type="file" name="attachmentNames[]"
                                    class="myfrm form-control form-control-sm mr-1">
                                <input type="text" name="attachmentDescription[]"
                                    class="myfrm form-control form-control-sm" placeholder="Description">
                                <div class="input-group-btn">
                                    <button class="btn btn-danger btn-sm" type="button">
                                        <i class="fldemo fa fa-minus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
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
                            {{-- <tr>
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
                            <tr> --}}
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
                                            <div class="row align-items-center">
                                                <div class="col-6">
                                                    <select id="discountType" class="form-control form-control-sm">
                                                        <option value="flat">Flat Amount</option>
                                                        <option value="percentage">Percentage</option>
                                                    </select>
                                                </div>
                                                <div class="col-6">
                                                    <input type="number" id="discountValue"
                                                        class="form-control form-control-sm" placeholder="Enter discount"
                                                        min="0" step="0.01" required>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="float-right discountAmount">0.00</span>
                                    </td>
                                </tr>
                                <tr id="discountedTotalTr">
                                    <th>DISCOUNTED TOTAL</th>
                                    <td>
                                        <span class="float-right font-weight-bold discountedTotalTblDisp"></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-left">VAT</td>
                                    <td>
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
    </style>

    <style>
        .num_input {
            text-align: right;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/smartwizard@5/dist/css/smart_wizard_all.min.css" rel="stylesheet"
        type="text/css" />
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
@endsection


@section('scripts')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/smartwizard@5/dist/js/jquery.smartWizard.min.js" type="text/javascript">
    </script>
    <script src="{{ asset('js/shipment/jquery.number.min.js') }}"></script>
    <script src="{{ asset('js/shipment/validate-shipment.js') }}"></script>
    <script src="{{ asset('js/mpesa/mpesa.js') }}"></script>
    <script>
        /*$('#chargeableWeight').val($('#packageWeight').val());*/
        $('#reset').click(function() {
            $('#spchangePreferredProviderCode').prop("selectedIndex", 0);
            $('#spchangePreferredProviderID').val('');
            $('#spChangeReasonCode').val('');
            $('#spChangeReasonId').prop("selectedIndex", 0);
            $('#spChangeReason').val('');
        });

        $('#sp_change').click(function(e) {
            e.preventDefault();
            $('#showsp').text($('#selectedsp').text());
            //    loop through the options remove the one that is current
            $("#spchangePreferredProviderCode option").each(function(i) {
                console.log($(this).val(), $('#selectedsp').text());
                if ($(this).val() == $('#selectedsp').text()) {
                    $("#spchangePreferredProviderCode option[value='" + $(this).val() + "']").remove();
                }
            });

        });

        $('#spchangePreferredProviderCode').change(function() {
            let code = $('#spchangePreferredProviderCode option:selected').attr('code');
            $('#spchangePreferredProviderID').val(code);
            $('#selectedsp').text($(this).val());
        });

        $('#spChangeReasonId').change(function() {
            $('#spChangeReasonCode').val($('#spChangeReasonId option:selected').attr('code'));
        });

        packages = ({!! json_encode($product_details) !!});

        ServiceType = `{{ ucfirst($shipmentConfig['ServiceType']) }}`;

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

        let submitToServiceProviderCheckbox = document.getElementById('submitToServiceProvider');

        // Check if the service type is 'Import' and uncheck the checkbox
        if (ServiceType === 'Import') {
            submitToServiceProviderCheckbox.checked = false;
        }
        /**
        Create UI*/
        createPackageUI(packages);
        packageSummary();
        /**? get user's bank charges*/
        let bank_charges = `{{ $user->bankCharges() }}`;

        $('#paymentMethod').on('change', function() {
            /*Clear the transaction id val*/
            $('#transactionID').val('');
            /*Get the transaction more choice*/
            choice = $(this).val();
            if (choice == "Card") {
                processTransactionCharges();
            } else if (choice == "Account") {
                $('#transactionID').val($('#shippersAccountNumber').text());
            } else {
                reverseTransactionCharges();
            }
        });

        /*Append packages*/
        $('form').on('submit', function() {
            let stringPackages = JSON.stringify(packages);
            let string_package_summary = JSON.stringify(package_summary);
            $("<input>").attr({
                'type': 'hidden',
                'name': 'packages'
            }).val(stringPackages).appendTo(this);

            $("<input>").attr({
                'type': 'hidden',
                'name': 'packageSummary'
            }).val(string_package_summary).appendTo(this);
        });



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
    </script>
@endsection
