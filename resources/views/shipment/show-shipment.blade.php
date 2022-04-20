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
            <span class="text-center">STATUS: <span
                    class="badge badge-{{ ($shipment_package->ShipmentStatus == 'Cancelled') ? 'danger' : (($shipment_package->ShipmentStatus == 'Pending') ? 'warning' : 'success') }}">{{ strtoupper($shipment_package->ShipmentStatus) }}</span></span>
            {{-- <button class="btn btn-warning btn-sm float-right" id="reset-btn" type="button">Reset Shipment</button>
            --}}
            @if($user->canCancelShipment() && ($shipment_package->ShipmentStatus != 'Cancelled') && ($shipment_package->ShipmentStatus != 'Delivered'))
                <a href="#" id="cancelShipment" class="btn btn-sm btn-outline-warning  ml-1 float-right cancelShipment">
                    <i class="icofont-close"></i> Cancel</a>
            @endif
            @if ($user->canCreateShipment())
                <a href="{{ route('shipment.create') }}" class="btn btn-primary btn-sm ml-1 float-right"><i
                        class="icon-plus"></i> New</a>
            @endif
            <a href="/shipment" class="btn btn-info btn-sm float-right">Home</a>
            {{-- <button class="btn btn-info btn-sm float-right mr-1" id="reset-btn" type="button">Save Shipment</button>
            --}}
        </div>
    </div>
    <form id="shipment" role="form" method="POST" action="{{ route('shipment.store') }}">
        @csrf
        <div id="smartwizard">
            <ul class="nav">
                <li class="nav-item">
                    <a href="#step-1" class="nav-link">
                        {{-- <i class="icofont-location-pin icon-md"></i> --}}
                        <img src="/images/icons/aeroplane_takeoff.png" class="img-fluid rounded-circle" width="50px"
                             alt="Aeroplane Takeoff">
                        <br/><small>Ship From</small></a>
                </li>
                <li class="nav-item"><a href="#step-2" class="nav-link">
                        <img src="/images/icons/aeroplane_landing.png" class="img-fluid rounded-circle" width="50px"
                             alt="Aeroplane Takeoff">
                        {{-- <i class="icofont-location-arrow icon-md"></i> --}}
                        <br/><small>Ship To</small></a></li>
                <li class="nav-item"><a href="#step-3" class="nav-link">
                        <img src="/images/icons/product_icon.png" class="img-fluid rounded-circle" width="50px"
                             alt="Aeroplane Takeoff">
                        {{-- <i class="icofont-package icon-md"></i> --}}
                        <br/><small>Package Information</small></a></li>
                <li class="nav-item"><a href="#step-4" class="nav-link">
                        <img src="/images/icons/payment.png" class="img-fluid rounded-circle" width="50px"
                             alt="Aeroplane Takeoff">
                        {{-- <i class="icofont-pay icon-md"></i> --}}
                        <br/><small>Payment Information</small></a></li>
            </ul>
            <div class="tab-content p-1">
                <div id="step-1" class="tab-pane" role="tabpanel" aria-labelledby="step-1">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="shippersAccountNumber">{{-- <i class="mdi mdi-credit-card icon-sm"></i>
                                        --}}
                                            Shiper's UPS Account No. </label>
                                        <input type="text"
                                               class="form-control form-control-sm @error('shippersAccountNumber') is-invalid @enderror"
                                               name="shippersAccountNumber" id="shippersAccountNumber"
                                               aria-label="Ship From Name"
                                               value="{{ old('shippersAccountNumber', $ship_from_party_details->UPSAccountNumber) }}"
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
                        <div class="col-md-6">

                            <div class="form-group">
                                <label for="shipFromCountryOrTerritory">Country or Territory</label>
                                <br>
                                {{-- <select class="custom-select" name="shipFromCountryOrTerritory"
                                    id="shipFromCountryOrTerritory">
                                    <option value="" selected disabled></option>
                                    @forelse ($countries as $country)
                                    <option value="{{$country->CountryName}}" id="{{  $country->CountryID }}"
                                        code="{{ $country->CountCode }}" @if(old('shipFromCountryOrTerritory',
                                        $ship_from_party_details->Country) == $country->CountryName) selected
                                        @endif>{{$country->CountryName}}</option>
                                    @empty
                                    <option value="" disabled>No Country Data</option>
                                    @endforelse
                                </select> --}}
                                {{-- <input type="hidden" name="shipFromCountryCode" id="shipFromCountryCode"
                                    value="{{ old('shipFromCountryCode', $ship_from_party_details->CountryCode) }}">
                                <input type="hidden" name="shipFromCountryId" id="shipFromCountryId"
                                    value="{{ old('shipFromCountryId', $ship_from_party_details->CountryID) }}"> --}}
                                <input type="text" name="shipFromCountryOrTerritory"
                                       class="form-control form-control-sm"
                                       value="{{$shipperCountry->CountryName }}" id="shipFromCountryOrTerritory"
                                       readonly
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
                                <label for="shipFromName">Full Name or Company Name </label>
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
                                <label for="shipFromAddressLineOne">Address Line One </label>
                                <input
                                    value="{{ old('shipFromAddressLineOne', $ship_from_party_details->AddressLine1) }}"
                                    class="form-control form-control-sm @error('shipFromAddressLineOne') is-invalid @enderror"
                                    name="shipFromAddressLineOne" id="shipFromAddressLineOne"
                                    aria-label="Ship From Address Line One"
                                    placeholder="The Ship from street address including name and number">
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
                                <input
                                    value="{{ old('shipFromAddressLineTwo', $ship_from_party_details->AddressLine2) }}"
                                    class="form-control form-control-sm @error('shipFromAddressLineTwo') is-invalid @enderror"
                                    name="shipFromAddressLineTwo" id="shipFromAddressLineTwo"
                                    aria-label="Ship From Address Line"
                                    placeholder="Alternative Ship from street address including name and number ">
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
                                    <label for="shipFromNumberCode">Code</label>
                                    {{-- <input type="text" class="form-control form-control-sm"
                                        value="{{ old('shipFromPhoneNumberCode', $ship_from_party_details->ContactPhoneNoCode) }}">
                                    --}}
                                    <input type="text" class="form-control form-control-sm"
                                           value="{{ $shipperCountry->ISDCode }}" name="shipFromPhoneNumberCode"
                                           id="shipFromPhoneNumberCode" readonly aria-readonly="true">
                                </div>
                                <div class="col-md-8">
                                    <label for="shipFromPhoneNumber">Phone Number </label>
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
                                <div class="col-md-6">
                                    {{-- shipFromCity --}}
                                    <div class="form-group">
                                        <label for="shipFromCity">City </label>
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
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="shipFromProvinceState">Province / State </label>
                                        <input type="text"
                                               class="form-control form-control form-control-sm @error('shipFromProvinceState') is-invalid @enderror"
                                               value="{{ old('shipFromProvinceState', $ship_from_party_details->Province) }}"
                                               name="shipFromProvinceState" id="shipFromProvinceState"
                                               aria-label="Ship From Province" placeholder="Ship From Province">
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
                                        <label for="shipFromPostalZipCode">Postal/Zip Code </label>
                                        <input type="text"
                                               class="form-control form-control form-control-sm @error('shipFromPostalZipCode') is-invalid @enderror"
                                               value="{{ old('shipFromPostalZipCode', $ship_from_party_details->PinCode) }}"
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
                            </div>

                        </div>
                    </div>
                </div>
                <div id="step-2" class="tab-pane" role="tabpanel" aria-labelledby="step-2">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <div class="col-md-5">
                                    <label for="receiversAccountNumber">Receivers's Account No.</label>
                                    <input type="text"
                                           value="{{ old('receiversAccountNumber', $ship_to_party_details->UPSAccountNumber) }}"
                                           class="form-control form-control-sm @error('receiversAccountNumber') is-invalid @enderror"
                                           name="receiversAccountNumber" id="receiversAccountNumber"
                                           aria-label="Ship From Name" placeholder="UPS Account No.">
                                    @error('receiversAccountNumber')
                                    <span class="invalid-feedback">
                                    <strong>{{ $message }}</strong>
                                </span>
                                    @enderror
                                    <span id="msg_receivers_account_number" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label for="receiversVATNo">Receiver's V.A.T No.</label>
                                        <input type="text" class="form-control form-control-sm" name="receiversVATNo"
                                               value="{{ old('receiversVATNo', $ship_to_party_details->VATNumber) }}"
                                               id="receiversVATNo" aria-label="Ship To VAT No"
                                               placeholder="Receiver's VAT No">
                                        <span id="msg_receivers_vat_no" class="text-danger text-sm"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div id="shipToCountryOrTerritoryCol">
                                <div class="form-group">
                                    <label for="shipToCountryOrTerritory">Country or Territory </label>
                                    <select class="custom-select form-control-sm" name="shipToCountryOrTerritory"
                                            id="shipToCountryOrTerritory" aria-label="Ship From Country or Territory">
                                        <option value="" selected disabled>Select Country or Territory</option>
                                        @forelse ($countries as $country)
                                            <option value="{{$country->CountryName}}" id="{{$country->CountryID }}"
                                                    code="{{$country->CountCode }}" @if(old('shipToCountryOrTerritory',
                                        $ship_to_party_details->Country) == $country->CountryName) selected
                                                @endif>{{$country->CountryName}}</option>
                                        @empty
                                            <option value="" disabled>No Country Data</option>
                                        @endforelse
                                    </select>
                                    <input type="hidden" name="shipToCountryID" id="shipToCountryID"
                                           value="{{ old('shipToCountryID',$ship_to_party_details->CountryID) }}">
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
                                <label for="shipToName">Full Name / Company Name </label>
                                <input type="text" class="form-control form-control-sm @error('shipToName')
                                    is-invalid @enderror" name="shipToName" id="shipToName"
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
                                <label for="shipToAddressLineOne">Address Line One </label>
                                <input class="form-control form-control-sm @error('shipToAddressLineOne')
                                    is-invalid @enderror" name="shipToAddressLineOne"
                                       value="{{ old('shipToAddressLineOne', $ship_to_party_details->AddressLine1) }}"
                                       id="shipToAddressLineOne" aria-label="Ship From Address Line"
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
                                <input class="form-control form-control-sm" name="shipToAddressLineTwo"
                                       id="shipToAddressLineTwo" aria-label="Ship From Address Line"
                                       value="{{ old('shipToAddressLineTwo', $ship_to_party_details->AddressLine2) }}"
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
                                    <input type="text" class="form-control form-control-sm"
                                           value="{{ old('shipToPhoneNumberCode', $ship_to_party_details->ContactPhoneNoCode) }}">
                                </div>
                                <div class="col-md-8">
                                    <label for="shipToPhoneNumber">Phone Number </label>
                                    <input type="text" class="form-control form-control-sm number_input"
                                           value="{{ old('shipToPhoneNumber', $ship_to_party_details->ContactPhoneNo) }}"
                                           name="shipToPhoneNumber" id="shipToPhoneNumber"
                                           aria-label="Ship To Phone Number"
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
                                    <div class="">
                                        <div id="shipToCityCol">
                                            <div class="form-group">
                                                <label for="shipToCity">City </label>
                                                <input type="text" class="form-control form-control-sm"
                                                       name="shipToCity"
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
                                </div>
                                <div class="col-md-6" id="shipToProvinceStateCol">
                                    <div class="form-group">
                                        <label for="shipToProvinceState">Province / State</label>
                                        <input type="text" class="form-control form-control-sm"
                                               value="{{ old('shipToProvinceState', $ship_to_party_details->Province) }}"
                                               name="shipToProvinceState" id="shipToProvinceState"
                                               placeholder="Province/State">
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
                                        <label for="shipToPostalZipCode">Postal/Zip Code </label>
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

                            </div>
                        </div>
                    </div>
                </div>
                <div id="step-3" class="tab-pane" role="tabpanel" aria-labelledby="step-3">
                    <div class="row ">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="descriptionOfGoods">Description of goods </label>
                                <input type="text" name="descriptonOfGoods" id="descriptonOfGoods"
                                       value="{{ old('descriptonOfGoods', $product_details->Description) }}"
                                       class="form-control form-control-sm @error('descriptionOfGoods') is-invalid @enderror ">
                                {{-- <textarea name="descriptonOfGoods" id="descriptonOfGoods"
                                    class="form-control form-control-sm @error('descriptionOfGoods') is-invalid @enderror ">{{ old('descriptonOfGoods', $product_details->Description) }}</textarea> --}}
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
                                <div class="col-md-6"><label for="">Declared Value <i data-toggle="tooltip" title=""
                                                                                      class="icofont-info-circle"
                                                                                      data-original-title="Declared Value of Carriage"></i></label>
                                    <input type="text" name="declaredValueForCarriage"
                                           class="form-control form-control-sm @error('declaredValueForCarriage')  is-invalid @enderror number_input num_input"
                                           value="{{ old('declaredValueForCarriage', $product_details->DeclaredValue) }}"
                                           id="declaredValueForCarriage" placeholder="Declared Value for carriage">
                                    <span id="msg_declared_value_for_carriage" class="text-danger text-sm"></span>
                                    @error('declaredValueForCarriage')
                                    <span class="invalid-feedback">
                                    <strong>{{ $message }}</strong>
                                </span>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="declaredValueForCarriageCurr">Currency</label>
                                    <select name="declaredValueForCarriageCurr" id="declaredValueForCarriageCurr"
                                            class="form-control form-control-sm @error('declaredValueForCarriageCurr') is-invalid @enderror">
                                        <option value="KES" @if(old('declaredValueForCarriageCurr', $product_details->
                                        DeclaredValueCurr) == 'KES') selected @endif>KSH
                                        </option>
                                        <option value="USD" @if(old('declaredValueForCarriageCurr', $product_details->
                                        DeclaredValueCurr) == 'USD') selected @endif>USD
                                        </option>
                                    </select>
                                    <input type="hidden" name="declaredValueForCarriageCurrID"
                                           id="declaredValueForCarriageCurrID">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        {{-- package type --}}
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-8">
                                    <label for="packageType">Package Type </label>
                                    <select
                                        class="custom-select form-control-sm @error('packageType') is-invalid @enderror"
                                        name="packageType" id="packageType">
                                        <option value="02"
                                                @if(old('packageType', $product_details->PackageType) == "02")
                                                selected @endif>My Packaging
                                        </option>
                                        <option value="01"
                                                @if(old('packageType', $product_details->PackageType) == "01")
                                                selected @endif>UPS Express Envelope
                                        </option>
                                        <option value="21"
                                                @if(old('packageType', $product_details->PackageType) == "21")
                                                selected @endif>UPS Express Box
                                        </option>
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
                                    <input type="text" name="packageQuantity" id="packageQuantity" min="1"
                                           value="{{ old('packageQuantity', $product_details->Packages) }}"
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
                                           @if(old('insuranceCheckBox', $shipment_package->IsInsured)) checked @endif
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
                                           placeholder="Length" name="packageLength" id="packageLength" min="1.00"
                                           value="{{old('packageLength', $product_details ->Length)}}">
                                    <span id="msg_package_length" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-3">
                                    <label for="width">Width</label>
                                    <input type="text"
                                           class="form-control form-control-sm number_input  @error('packageWidth') is-invalid @enderror num_input"
                                           placeholder="Width" min="1.00"
                                           value="{{old('packageWidth', $product_details ->Width)}}" name="packageWidth"
                                           id="packageWidth">
                                    <span id="msg_package_width" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-3">
                                    <label for="height">Height</label>
                                    <input type="text"
                                           class="form-control form-control-sm number_input  @error('packageHeight') is-invalid @enderror num_input"
                                           placeholder="Height" name="packageHeight" id="packageHeight" min="1.00"
                                           value="{{old('packageHeight', $product_details ->Height)}}">
                                    <span id="msg_package_height" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-3">
                                    <label for="height">UOM <i class="icofont-info-circle" data-toggle="tooltip"
                                                               title="Length Unit Of Measure"></i></label>
                                    <select name="uomDimension" id="uomDimension"
                                            class="form-control form-control-sm @error('uomDimension') is-invalid @enderror">
                                        <option value="CM"
                                                @if(old('uomDimension', $product_details ->UOMDimensions)=="CM")
                                                selected @endif>CM
                                        </option>
                                        <option value="M"
                                                @if(old('uomDimension', $product_details ->UOMDimensions)=="M")
                                                selected @endif>M
                                        </option>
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
                                            <option value="ExpSaverL" @if(old('documentType', $shipment_package ->
                                            DocumentType) == "ExpSaverL") selected @endif>Letter
                                            </option>
                                            <option value="ExpSaverD" @if(old('documentType', $shipment_package ->
                                            DocumentType) == "ExpSaverD") selected @endif>Document
                                            </option>
                                            <option value="ExpSaver" @if(old('documentType', $shipment_package ->
                                            DocumentType) == "ExpSaver") selected @endif>Non - Document
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="">
                                <div class="form-group row">
                                    <div class="col-md-3">
                                        <label for="paymentTerms">Payment Terms</label>
                                    </div>
                                    <div class="col-md-9">
                                        <select
                                            class="form-control form-control-sm @error('paymentTerms') is-invalid @enderror"
                                            name="paymentTerms" id="paymentTerms">
                                            <option value="P/P" @if(old('paymentTerms', $shipment_package->PaymentTerms) ==
                                            "P/P" ) selected @endif>Freight Prepaid
                                            </option>
                                            <option value="F/C" @if(old('paymentTerms', $shipment_package->PaymentTerms) ==
                                            "F/C" ) selected @endif>Freight Collect
                                            </option>
                                            <option value="F/D" @if(old('paymentTerms', $shipment_package->PaymentTerms) ==
                                            "F/D" ) selected @endif>Free Domicile
                                            </option>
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
                                    <input type="number" min="0.5" class="form-control form-control-sm  text-right"
                                           value="{{ old('packageWeight', $product_details ->GrossWeight) }}"
                                           placeholder="Package Weight" name="packageWeight" id="packageWeight">
                                    <span id="msg_package_weight" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-3">
                                    <label for="uonWeight">UOM <i class="icofont-info-circle" data-toggle="tooltip"
                                                                  title="Weight Unit Of Measure"></i></label>
                                    <select name="uomWeight" id="uomWeight" class="form-control form-control-sm">
                                        <option value="KG" @if(old('uomWeight', $product_details ->UOMWeight) == "KG")
                                        selected @endif>KG
                                        </option>
                                        <option value="T" @if(old('uomWeight', $product_details ->UOMWeight) == "T")
                                        selected @endif>Tonnes
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        {{-- reference 1 --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="referenceOne">Reference #1 (Waybill Number)</label>
                                <input type="text" name="referenceOne"
                                       value="{{ old('referenceOne', $shipment_package->ShipmentReferenceNo1) }}"
                                       class="form-control form-control-sm" id="referenceOne"
                                       placeholder="Reference #1 (Waybill Number)">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        {{-- volumetric weight --}}
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="volumetricWeight">Volumetric Weight</label>
                                <input type="text" readonly="readonly" name="volumetricWeight" id="volumetricWeight"
                                       value="{{ old('volumetricWeight', $product_details ->VolumeWeight) }}"
                                       class="form-control form-control-sm @error('volumetricWeight') is-invalid @enderror text-right">
                                @error('volumetricWeight')
                                <span class="invalid-feedback">
                                <strong>{{ $message }}</strong>
                            </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="chargeableWeight">Chargeable Weight</label>
                                <input type="text" readonly="readonly" name="chargeableWeight" id="chargeableWeight"
                                       value="{{ old('chargeableWeight', $product_details ->ChgWeight) }}"
                                       class="form-control form-control-sm num_input @error('chargeableWeight') is-invalid @enderror">
                                @error('chargeableWeight')
                                <span class="invalid-feedback">
                                <strong>{{ $message }}</strong>
                            </span>
                                @enderror
                            </div>
                        </div>
                        {{-- reference 2 --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="referenceTwo">Reference #2 (Other)</label>
                                <input type="text" name="referenceTwo"
                                       value="{{ old('referenceTwo', $shipment_package->ShipmentReferenceNo2) }}"
                                       class="form-control form-control-sm " id="referenceTwo"
                                       placeholder="Reference #2 (Other)">
                            </div>
                        </div>
                    </div>
                </div>
                <div id="step-4" class="tab-pane" role="tabpanel" aria-labelledby="step-4">
                    {{-- outer row --}}
                    <div class="row">
                        {{-- left column --}}
                        <div class="col col-sm-12 col-md-6">
                            {{-- transactionamount, netpayable TODO: add default values --}}
                            <input type="hidden" class="form-control form-control-sm number_input num_input"
                                   name="transactionAmount" value="" id="transactionAmount" readonly>
                            <input type="hidden" class="form-control form-control-sm number_input num_input"
                                   name="netAmountPayable" value="" id="netAmountPayable" readonly>

                            <table class="table table-striped table-hover table-sm ">
                                <tr>
                                    <th>Account</th>
                                    <td>{{ $shipment_package->UPSShipmentNo }}</td>
                                </tr>
                                <tr>
                                    <th>Payment Terms</th>
                                    <td>
                                        @if($shipment_package->PaymentTerms == "P/P" ) Freight Prepaid @endif
                                        @if($shipment_package->PaymentTerms == "F/C" ) Freight Collect @endif
                                        @if($shipment_package->PaymentTerms == "F/D" ) Free Domicile @endif

                                    </td>
                                </tr>
                                <tr>
                                    <th>Zone</th>
                                    <td>{{ $payment_details->Zone }}</td>
                                </tr>
                                <tr>
                                    <th>Shipment Type</th>
                                    <td>
                                        @if($shipment_package ->DocumentType == "ExpSaverL") Letter @endif
                                        @if($shipment_package ->DocumentType == "ExpSaverD") Document @endif
                                        @if($shipment_package ->DocumentType == "ExpSaver") Non - Document @endif
                                        @if($shipment_package ->DocumentType == "ExpSaverLo") Local @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Chargeable Weight</th>
                                    <td>{{ number_format($product_details->ChgWeight,2) }} {{ $product_details->UOMWeight }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Declared Value</th>
                                    <td id="declaredValueTblDisp">{{ $product_details->DeclaredValue ?? '0.00' }}</td>
                                </tr>
                                <tr>
                                    <th>Insurance Required</th>
                                    <td id="insuranceRequiredTblDisp">{{ $shipment_package->IsInsured ? 'YES' : 'No' }}</td>
                                </tr>
                                <tr>
                                    <th>Destination Country</th>
                                    <td>{{ $ship_to_party_details->Country }}</td>
                                </tr>
                                <tr>
                                    <th>Payment Method</th>
                                    <td id="paymentMethod">
                                        @if($payment_details->PaymentMode == "Account") Account @endif
                                        @if($payment_details->PaymentMode == "Cash") Cash @endif
                                        @if($payment_details->PaymentMode == "M-Pesa") M-Pesa @endif
                                        @if($payment_details->PaymentMode == "Card") Card @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Transaction ID</th>
                                    <td>{{ $payment_details->RefNo }}</td>
                                </tr>
                                <tr>
                                    <th>Label</th>
                                    <td>
                                    <span onclick='copyText(this)' data-toggle="tooltip" title="Click to copy">
                                        {{$shipment_package->UPSTrackingNo}}</span>
                                        @if ($shipment_package->ShipmentStatus === 'Submitted' || $shipment_package->ShipmentStatus === 'Delivered')
                                            &nbsp;
                                            <a href="/azure/AWB/{{$shipment_package->Filename}}" target="_blank">
                                                <span class="mdi mdi-download" data-toggle="tooltip"
                                                      title="Preview"></span>
                                            </a>
                                            &nbsp;
                                            <div class="btn-group dropup">
                                        <span type="button" class="dropdown-toggle dropdown-toggle-split"
                                              id="dropdownMenuIconButton3" data-toggle="dropdown" aria-haspopup="true"
                                              aria-expanded="false">
                                            <i class="mdi mdi-share-variant"></i>
                                        </span>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuIconButton3">

                                                    {{-- <a id="sendMail"
                                                        href="/shipment/send-shipper-mail/{{$shipment_package->Id}}">
                                                    </a> --}}
                                                    <a class="dropdown-item" data-toggle="modal" href="#emil">
                                                        <span class="mdi mdi-email-outline"></span> Mail
                                                    </a>

                                                    <div class="dropdown-divider"></div>
                                                    <a class="dropdown-item" href="#" id="whatsapp"><span
                                                            class="mdi mdi-whatsapp"></span>
                                                        WhatsApp</a>
                                                </div>
                                            </div>
                                            <div class="modal fade" data-backdrop="static" data-keyboard="false"
                                                 id="emil" tabindex="1" role="dialog" aria-labelledby="emilLabel"
                                                 aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        {{-- <div class="modal-header">
                                                            <h5 class="modal-title" id="emilLabel">Modal title</h5>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div> --}}

                                                        <div class="modal-body">
                                                            <form id="resendEmail">
                                                                @csrf
                                                                <label for="emailAddresses">Email Addresses ( <small>Separate
                                                                        By comma</small> )</label>
                                                                <textarea name="emailAddresses" id="emailAddresses"
                                                                          class="form-control form-control-sm">{{ old('emailAddresses', $ship_from_party_details->ContractEmailID.", ") }}</textarea>
                                                                <input type="hidden" name="shipmentID" id="shipmentID"
                                                                       value="{{ $shipment_package->Id }}">
                                                            </form>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <input type="button" name="closeModal"
                                                                   class="btn btn-secondary"
                                                                   data-dismiss="modal" value="Close"/>
                                                            <input type="submit" class="btn btn-primary" name="sendMail"
                                                                   id="sendMail" value="Send Email"/>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Invoice/Receipt</th>
                                    <td>
                                        @if ($shipment_package->ShipmentStatus === 'Submitted' ||  $shipment_package->ShipmentStatus === 'Delivered')
                                            {{ $payment_details->ReceiptNo }}
                                            <a href="/azure/Receipt/{{$payment_details->ReceiptNo}}-Receipt.pdf"
                                               target="_blank">
                                            <span class="mdi mdi-download" data-toggle="tooltip"
                                                  title="Preview"></span>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th class="mb-0">Attachment(s) <br>
                                        {{-- <small class="muted">
                                            <a class="addAttachment" type="" style="">
                                                <i class="fldemo fa fa-md fa-plus"></i> Add Attachment
                                            </a>
                                        </small> --}}
                                    </th>
                                    <td class="mb-0">
                                        <ul class="mb-0 text-left" style="list-style-type: none">
                                            @forelse($shipment_documents as $document)
                                                <li class="">
                                                    {{$document->Name}}
                                                    <a href="/azure/Others/{{basename($document->FilePath)}}"
                                                       target="_blank">
                                                    <span class="mdi mdi-download" data-toggle="tooltip"
                                                          title="Preview"></span>
                                                    </a>
                                                </li>
                                            @empty
                                            @endforelse
                                        </ul>
                                    </td>
                                </tr>
                            </table>

                        </div>
                        {{-- /end of left column --}}
                        {{-- right column --}}
                        <div class="col col-sm-12 col-md-6">
                            <div class="pricing card-deck flex-column flex-md-row mb-3">
                                <div class="card card-pricing popular shadow text-center px-3 mb-4">
                                    <span
                                        class="h6 w-60 mx-auto px-4 py-1 rounded-bottom bg-primary text-white shadow-sm">Payment Summary In KES</span>
                                    <div class="card-body pt-0 table-responsive">
                                        <table class="table freight display responsive table-md">
                                            <tr>
                                                <td class="text-left">FREIGHT</td>
                                                <td>
                                                    {{-- <span class="text-muted float-left bilcurr">{{
                                                        $payment_details->BillingCurrencyCode }}</span> --}}
                                                    <span class="float-right">{{
                                                    number_format($payment_details->FRTBaseAmt,2) }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-left">FSC</td>
                                                <td>
                                                    {{-- <span class="text-muted float-left bilcurr">{{
                                                        $payment_details->BillingCurrencyCode }}</span> --}}
                                                    <span class="float-right">{{
                                                    number_format($payment_details->FSCBaseAmt,2) }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-left">INSURANCE</td>
                                                <td>
                                                    {{-- <span class="text-muted float-left bilcurr">{{
                                                        $payment_details->BillingCurrencyCode }}</span> --}}
                                                    <span class="float-right">{{
                                                    number_format($payment_details->INSBaseAmt,2) }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>SUB TOTAL</th>
                                                <td>
                                                    {{-- <span class="text-muted float-left bilcurr">{{
                                                        $payment_details->BillingCurrencyCode }}</span> --}}
                                                    <span class="float-right font-weight-bold">{{ number_format($payment_details->AmtPaid -
                                                    $payment_details->VAT,2) }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-left">VAT</td>
                                                <td>
                                                    {{-- <span class="text-muted float-left bilcurr">{{
                                                        $payment_details->BillingCurrencyCode }}</span> --}}
                                                    <span class="float-right">{{ number_format($payment_details->VAT,2)
                                                    }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>TOTAL</th>
                                                <td>
                                                    {{-- <span class="text-muted float-left bilcurr">{{
                                                        $payment_details->BillingCurrencyCode }}</span> --}}
                                                    <span class="float-right font-weight-bold totalPayableTblDisp">
                                                    <?php
                                                        echo number_format((float)($payment_details->AmtPaid) - (float)($payment_details->RoundoffBase), 2);
                                                        ?>
                                                </span>
                                                </td>
                                            </tr>
                                            <tr id="bankTr" class="d-none">
                                                <td class="text-left">TRANSACTION <span id="cardRate"></span></td>
                                                <td>
                                                    <span class="float-right  cardChargeTblDisp"></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-left">ROUND</td>
                                                <td>
                                                <span class="float-right  roundTblDisp">
                                                    {{-- <?php
                                                       // echo number_format((float)$payment_details->RoundoffBase,2);
                                                    ?> --}}
                                                </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th style="font-size:18px">TOTAL AMOUNT PAYABLE</th>
                                                <td style="font-size:18px" class="float-right font-weight-bold">
                                                    {{-- <span class="float-right font-weight-bold totalAmntroundTblDisp" style="font-size:18px"> --}}
                                                    KES <?php
                                                    //   echo  ($payment_details->RoundoffBase,2) + number_format($payment_details->AmtPaid,2);
                                                    echo number_format((float)($payment_details->NetPayable), 2);
                                                    // ?>                                                </span>
                                                </td>
                                            </tr>
                                        </table>
                                        {{-- <div class="bg-transparent card-header pt-4 border-0">
                                            <h1 class="h2 font-weight-normal text-primary text-center mb-0"
                                                data-pricing-value="">
                                                <span class="text-muted">Total</span> <span class="billcurr"> {{
                                                    $payment_details->BillingCurrencyCode }}</span> <span class="price">{{
                                                    number_format($payment_details->AmtPaid,2) }}</span>
                                            </h1>
                                        </div> --}}
                                        {{-- <a href="#" class="btn btn-primary btn-sm mb-3">Print</a> --}}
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
        .num_input {
            text-align: right;
        }
    </style>
    <style>
        .freight th {
            text-align: left;
        }
    </style>

    <link href="https://cdn.jsdelivr.net/npm/smartwizard@5/dist/css/smart_wizard_all.min.css" rel="stylesheet"
          type="text/css"/>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

@endsection
@section('scripts')
    <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>

    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/smartwizard@5/dist/js/jquery.smartWizard.min.js" type="text/javascript">
    </script>
    <script src="{{ asset('js/shipment/jquery.number.min.js') }}"></script>



    <script>
        /**Function to copy text */
        function copyText(element) {
            var $temp = $("<input>");
            $("body").append($temp);
            $temp.val($(element).html()).select();
            document.execCommand("copy");
            $('.tooltip .tooltip-inner').text('Copied!');
            $temp.remove();
        }
    </script>
    <script language="javascript">
        /**? get user's bank charges*/
        let bank_charges = `{{ $user->bankCharges() }}`;
        $(document).ready(function () {

            /*Cancel Shipment*/
            $('#cancelShipment').on('click', function () {
                swal({
                    title: "Confirm !!",
                    text: "Cancelling this shipment will Cancel its charges on SCM.",
                    icon: "warning",
                    buttons: [true, 'Confirm'],
                    dangerMode: false,
                }).then((willDelete) => {
                    if (willDelete) {
                        /*Ajax to update shipment status*/
                        let si = `{{ $shipment_package->Id }}`;
                        $('.overlay').show();
                        $.ajax({
                            url: '/cancel/shipment',
                            type: 'POST',
                            data: {
                                "shipmentID": si
                            },
                            success: function (response) {
                                if (response.Status) {
                                    swal({
                                        title: "SUCCESS",
                                        text: "SHIPMENT CANCELLED",
                                        icon: "success"
                                    });
                                } else {
                                    swal({
                                        title: "FAILED",
                                        text: "Something Went Wrong Please try again later.",
                                        icon: "info"
                                    });
                                }
                                window.location.reload();
                            },
                            error: function (err) {
                                console.log(err);
                            }
                        });
                        $('.overlay').hide();

                    } else {
                        /*Do nothing*/
                        console.log('Game Is Of.');
                    }
                });
            });

            let choice = $.trim($('#paymentMethod').text()) == 'Card' ? true : false;
            if (choice) {
                processTransactionCharges();
            } else {
                reverseTransactionCharges();
            }

            /*Send Mail click function*/
            $('#sendMail').on('click', function (e) {
                e.preventDefault();
                jQuery.noConflict();
                /*Hide modal*/
                $('#emil').modal('hide');
                /*Get data from form*/
                let data = $("form").serializeArray();
                /*Send data for processing*/
                $.ajax({
                    url: '/shipment/send-shipper-mail/' + $('#shipmentID').val(),
                    type: 'get',
                    datatype: 'json',
                    data: data,
                    success: function (response) {
                        if (response[0]) {
                            /* $("form").reset();*/
                            $('.overlay').hide();
                            window.location.reload();
                        } else {
                            /*console.log(response);*/
                        }
                    },
                    error: function (error) {
                        /*console.log(error);*/

                    }
                });

            });
            /*Send Whatsapp Notification*/
            $('#whatsapp').on('click', function(){
                $('.overlay').show();
               /**
                * shipment id
                * shipment description
                * from country
                * to country
                * tracking number
                * receipt no
                * total weight
                * net amnt
                * */
               let data = {
                   shipmentID: `{{$shipment_package->Id}}`,
                   shipmentDescription: `{{$product_details->Description}}`,
                   shipFrom: $('#shipFromCountryOrTerritory').val(),
                   shipTo: $('#shipToCountryOrTerritory').val(),
                   trackingNo: `{{$shipment_package->UPSTrackingNo}}`,
                   receiptNo: `{{ $payment_details->ReceiptNo}}`,
                   paymentMode:`{{$payment_details->PaymentMode}}`,
                   refNo: `{{$payment_details->RefNo}}`,
                   totalWeight: $('#chargeableWeight').val(),
                   netAmount: `{{$payment_details->NetPayable}}`,
                   tel: `{{$shipperCountry->ISDCode}}{{$ship_from_party_details->ContactPhoneNo}}`,
               };

               $.ajax({
                   url: `{{URL::signedRoute('whatsapp')}}`,
                   type: 'POST',
                   data: data,
                   success: function(response){
                       $('.overlay').hide();
                        if(response.status){
                            swal({
                                title: response.title,
                                text: response.message,
                                icon: response.icon,
                            });
                        }
                       console.log('here');
                       console.log(response)
                   },
                   error: function(error){
                       $('.overlay').hide();
                       console.log('not here');
                       console.log(error);
                }
               });
                console.log(data);
            });
            /*Disable all inputs*/
            $("form :input").not("[name=next], [name=previous], [name=emailAddresses], [name=sendMail], [name=closeModal]").prop("disabled", true);
            $("#emilAddressess_tag").prop('disabled', false);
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
                autoAdjustHeight: false,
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
                    speed: '300',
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
                    toolbarExtraButtons: [] /* Extra buttons to show on toolbar, array of jQuery input/buttons elements*/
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
                /*Show the loader*/
                $('#smartwizard').smartWizard("loader", "show");
                return true;
            });
            $("#smartwizard").on("leaveStep", function (e, anchorObject, currentStepIndex, nextStepIndex, stepDirection) {
                /*Show the loader*/
                $('#smartwizard').smartWizard("loader", "show");
                return true;
            });
            /* Initialize the showStep event*/
            $("#smartwizard").on("showStep", function (e, anchorObject, stepIndex, stepDirection) {
                $('#smartwizard').smartWizard("loader", "hide");
                return true;
            });

            $('#sendMail').on('click', function () {
                $('.overlay').show();
            });

        });

        function processTransactionCharges() {
            /*show back charges row*/
            $('#bankTr').removeClass('d-none');
            /* apply bank charges*/
            /*get the total charge*/
            let total_payable = parseFloat($('.totalPayableTblDisp').text().replace(',', ''));

            /*apply the bank charge*/
            let card_charge = (total_payable * parseFloat(bank_charges));
            $('#cardRate').html('@ ' + parseFloat(bank_charges) * 100 + '%');

            /*update the bank charge column cardChargeTblDisp*/
            $('.cardChargeTblDisp').text(formatCurrency(card_charge));
            /**calculate total payable amount*/
            let total_amount_payable_float = total_payable + card_charge;
            /*recalculate round*/
            let round = calculateRound(total_amount_payable_float);
            /*update round input and cell */
            $('#roundAmnt').val(round);
            $('.roundTblDisp').text(formatCurrency(round));
            /*update the total amount payable charge cell totalAmntroundTblDisp*/
            let total_amount_payable_int = Number(total_amount_payable_float + round).toFixed();
            $('.totalAmntroundTblDisp').text(formatCurrency(total_amount_payable_int));
            /*Update NetAmountPayable*/
            $('#netAmountPayable').val(total_amount_payable_int);

        }

        function reverseTransactionCharges() {
            $('#bankTr').addClass('d-none');
            /*? reverse the transaction charges*/
            /*get the total*/
            let total_payable = parseFloat($('.totalPayableTblDisp').text().replace(',', ''));
            /*? calculate the round*/
            let round = calculateRound(total_payable);
            /*update round input and cell */
            $('#roundAmnt').val(round);
            $('.roundTblDisp').text(formatCurrency(round));
            /* calculate the total amount payable */
            let total_amount_payable = total_payable + round;
            /*Update the total amount payable */
            $('.totalAmntroundTblDisp').text(formatCurrency(total_amount_payable));
            /*Update NetAmountPayable*/
            $('#netAmountPayable').val(total_amount_payable);
            /*update transactionAmount input*/
            $('#transactionAmount').val('0.00');

        }

        function calculateRound(float_num) {
            let int_part = Math.trunc(float_num);
            /** int part */
            let round = (1 - Number((float_num - int_part).toFixed(2)));
            return (round >= 1) ? 0 : round;
        }

        /*Format Currency*/
        function formatCurrency(total) {
            if (total < 0) {
                total = Math.abs(total);
            }
            return parseFloat(total, 10).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, "$1,").toString();
        }

    </script>
@endsection
