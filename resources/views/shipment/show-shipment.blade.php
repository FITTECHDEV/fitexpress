@extends('layouts.app')

@section('title', 'Show Shipment')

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
                    class="badge badge-{{ $shipment_package->ShipmentStatus == 'Cancelled' ? 'danger' : ($shipment_package->ShipmentStatus == 'PendingSubmission' ? 'warning' : 'success') }}">{{ strtoupper($shipment_package->ShipmentStatus) }}</span></span>
            {{-- <button class="btn btn-warning btn-sm float-right" id="reset-btn" type="button">Reset Shipment</button>
        --}}
            @can('cancel-shipment')

                @if ($shipment_package->ProcessingStatus == 'Processed' && $shipment_package->ShipmentStatus != 'Cancelled')
                    <a href="#" class="btn btn-sm btn-outline-warning  ml-1 float-right" data-toggle="modal"
                        data-target="#cancelShipmentModal">
                        <i class="icofont-close"></i> Cancel
                    </a>
                    <!-- Cancel Shipment Modal -->
                    <div class="modal fade cancelShipmentModal" id="cancelShipmentModal" tabindex="-1" role="dialog"
                        aria-labelledby="cancelShipmentModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title text-capitalize" id="cancelShipmentModalLabel">Cancel Shipment</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form id="cancelShipmentForm" class="cancelShipmentForm">
                                        <input type="hidden" name="serviceProviderCode" nidame="serviceProviderCode"
                                            value="{{ $shipment_package->ServiceProviderCode }}">
                                        <div class="form-group">
                                            <label for="cancelReason">Select Cancel Reason :</label>
                                            <select name="cancelReason" class="form-control form-control-md" id="cancelReason"
                                                class="cancelReason">
                                                <option value="" disabled selected></option>
                                            </select>
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary" id="submitCancelButton">Cancel
                                        Shipment</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endcan
            @if ($user->userProfile->canCreateShipment())
                {{-- <a href="{{ route('shipment.create',['shipmentType'=> $shipment_package->ServiceType]) }}"
        class="btn btn-primary btn-sm ml-1 float-right"><i class="icon-plus"></i> New</a> --}}
                {{-- <div class="dropdown show float-right ml-2 ml-0">
            <a class="btn btn-primary btn-sm dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="icon-plus"></i> New
            </a>
            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                <a class="dropdown-item"
                    href="{{ URL::SignedRoute('shipment.create', ['shipmentType' => 'Export']) }}"><i class="mdi mdi-airplane-takeoff"></i> Export</a>
        <div class="dropdown-divider"></div>
        <a class="dropdown-item" href="{{ URL::SignedRoute('shipment.create', ['shipmentType' => 'Local']) }}"><i class="mdi mdi-truck-delivery"></i> Local</a>
    </div>
</div> --}}
            @endif
            {{-- <button class="btn btn-info btn-sm float-right mr-1" id="reset-btn" type="button">Save Shipment</button>
        --}}
        </div>
        <div class="col">
            @isset($shipment_package->UPSShipmentNo)
                <b>Shipment NO:</b> {{ $shipment_package->UPSShipmentNo }}
            @endisset
        </div>
        <div class="col">
            <b>Shipment Date:</b> {{ \Carbon\Carbon::parse($shipment_package->UPSSubmitDate)->format('Y-m-d') }}
        </div>
        <div class="col">
            <a href="/shipment" class="btn btn-info btn-sm float-right">Home</a>
        </div>
    </div>
    <form id="shipment" role="form" method="POST" action="{{ route('shipment.store') }}">
        @csrf
        <div id="smartwizard">
            <ul class="nav" style="height:550%;">
                <li class="nav-item" style="height:55px;">
                    <a href="#step-1" class="nav-link">
                        {{-- <i class="icofont-location-pin icon-md"></i> --}}
                        <img src="/images/icons/aeroplane_takeoff.png" class="img-fluid rounded-circle" width="35px"
                            alt="Aeroplane Takeoff">
                        &nbsp;<span class="fs-25 font-weight-800">Ship From</span></a>
                </li>
                <li class="nav-item" style="height:55px;">
                    <a href="#step-2" class="nav-link">
                        <img src="/images/icons/aeroplane_landing.png" class="img-fluid rounded-circle" width="35px"
                            alt="Aeroplane Takeoff">
                        {{-- <i class="icofont-location-arrow icon-md"></i> --}}
                        &nbsp;<span class="fs-25">Ship To</span></a>
                </li>
                <li class="nav-item" style="height:55px;">
                    <a href="#step-3" class="nav-link">
                        <img src="/images/icons/product_icon.png" class="img-fluid rounded-circle" width="35px"
                            alt="Aeroplane Takeoff">
                        {{-- <i class="icofont-package icon-md"></i> --}}
                        &nbsp;<span class="fs-25">Package Information</span></a>
                </li>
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
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="shippersAccountNumber">{{-- <i class="mdi mdi-credit-card icon-sm"></i>
                                        --}}
                                            Shiper's Account No. </label>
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

                            <div class="row">
                                <div class="col-md-6">
                                    <label for="shipFromCountryOrTerritory">Payment Terms</label>
                                    <select name="paymentTerms" class="form-control form-control-sm p-1"
                                        id="paymentTerms" readonly disabled>
                                        <option value="P/P" @if ($shipment_package->PaymentTerms == 'P/P') selected @endif>Freight
                                            Prepaid</option>
                                        <option value="F/D" @if ($shipment_package->PaymentTerms == 'F/D') selected @endif>Freight
                                            Domicile</option>
                                        <option value="P/C" @if ($shipment_package->PaymentTerms == 'F/C') selected @endif>Freight
                                            Collect</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    {{-- <div class="form-group">
                                        <label for="shipFromCountryOrTerritory">Country or Territory</label>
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
                                <input value="{{ old('shipFromAddressLineOne', $ship_from_party_details->AddressLine1) }}"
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
                                <input value="{{ old('shipFromAddressLineTwo', $ship_from_party_details->AddressLine2) }}"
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
                                    {{-- <input type="text" class="form-control form-control-sm"
                                        value="{{ $shipperCountry->ISDCode }}" name="shipFromPhoneNumberCode"
                                        id="shipFromPhoneNumberCode" readonly aria-readonly="true"> --}}
                                    <select class="form-control form-control-sm" name="shipFromPhoneNumberCode"
                                        id="shipFromPhoneNumberCode">
                                        <option value="" disabled selected>Select Phone Code</option>
                                    </select>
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
                                <div class="col-md-4">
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
                                            <span id="msg_ship_from_port" class="text-danger text-sm"></span>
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
                            <div class="form-group row">
                                <div class="col-md-5">
                                    <label for="receiversAccountNumber">Receivers's Account No.</label>
                                    <input type="text"
                                        value="{{ old('receiversAccountNumber', $ship_to_party_details->UPSAccountNumber) }}"
                                        class="form-control form-control-sm @error('receiversAccountNumber') is-invalid @enderror"
                                        name="receiversAccountNumber" id="receiversAccountNumber"
                                        aria-label="Ship From Name" placeholder="Account No.">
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
                                            <option value="{{ $country->CountryName }}" id="{{ $country->CountryID }}"
                                                code="{{ $country->CountCode }}"
                                                @if (old('shipToCountryOrTerritory', $ship_to_party_details->Country) == $country->CountryName) selected @endif>
                                                {{ $country->CountryName }}
                                            </option>
                                        @empty
                                            <option value="" disabled>No Country Data</option>
                                        @endforelse
                                    </select>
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
                                <label for="shipToName">Full Name / Company Name </label>
                                <input type="text"
                                    class="form-control form-control-sm @error('shipToName') is-invalid @enderror"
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
                                <label for="shipToAddressLineOne">Address Line One </label>
                                <input
                                    class="form-control form-control-sm @error('shipToAddressLineOne') is-invalid @enderror"
                                    name="shipToAddressLineOne"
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
                                        name="shipToPhoneNumber" id="shipToPhoneNumber" aria-label="Ship To Phone Number"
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
                                    <div class="">
                                        <div id="shipToCityCol">
                                            <div class="form-group">
                                                <label for="shipToCity">City </label>
                                                <input type="text" class="form-control form-control-sm"
                                                    name="shipToCity" id="shipToCity"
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
                                <div class="col-md-4">

                                    <div class="">
                                        <div id="shipToPODCol">
                                            <div class="form-group">
                                                <label for="shipToPOD">Port of Discharge </label>
                                                <input type="text" class="form-control form-control-sm"
                                                    name="shipToPOD" id="shipToPOD"
                                                    value="{{ old('shipToPOD', $ship_to_party_details->PortName) }}"
                                                    aria-label="Ship To POD" placeholder="Ship To POD">
                                                <span id="msg_ship_to_pod" class="text-danger text-sm"></span>
                                                @error('shipToPOD')
                                                    <span class="invalid-feedback">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4" id="shipToProvinceStateCol">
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
                    <div class="row">
                        <div class="col-md-12">
                            <h4 for="descriptionOfGoods" class="text-center">{{ $shipment_package->GoodDescription }}
                            </h4>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered responsive">
                                    <thead>
                                        <th>Tracking No</th>
                                        <th>Weight (KG)</th>
                                        <th>Lenth (CM)</th>
                                        <th>Width (CM)</th>
                                        <th>Height (CM)</th>
                                        <th>Volume (CM<sup>3</sup>)</th>
                                        <th>Volumetric Weight (KG)</th>
                                        <th>Chargeable Weight (KG)</th>
                                        <th>Declared Value {{ $shipmentConfig['ServiceType'] == 'Local' ? 'KES' : 'USD' }}
                                        </th>
                                        <th>Barcoded</th>
                                        <th>Reference One</th>
                                        <th>Reference Two</th>
                                        {{-- <th>AWB Label</th> --}}
                                    </thead>
                                    <tbody>
                                        @forelse ($product_details as $key => $product_detail)
                                            <tr>
                                                <td>{{ $product_detail->PackageTrackingNo }}</td>
                                                {{-- <td>{{ $product_detail->Description}}</td> --}}
                                                <td class="num_input">
                                                    {{ number_format($product_detail->packageWeight, 2) }}
                                                </td>
                                                <td class="num_input">
                                                    {{ number_format($product_detail->packageLength, 2) }}
                                                </td>
                                                <td class="num_input">
                                                    {{ number_format($product_detail->packageWidth, 2) }}
                                                </td>
                                                <td class="num_input">
                                                    {{ number_format($product_detail->packageHeight, 2) }}
                                                </td>
                                                <td class="num_input">
                                                    {{ number_format($product_detail->packageVolume, 2) }}
                                                </td>
                                                <td class="num_input">
                                                    {{ number_format($product_detail->volumetricWeight, 4) }}
                                                </td>
                                                <td class="num_input">
                                                    {{ number_format($product_detail->chargeableWeight, 2) }}
                                                </td>
                                                <td class="num_input">{{ $product_detail->declaredValueForCarriage }}</td>
                                                <td>{{ $product_detail->barcodeIndicator ? 'True' : 'False' }}</td>
                                                <td>{{ $product_detail->referenceOne }}</td>
                                                <td>{{ $product_detail->referenceTwo }}</td>
                                                {{-- <td>
                                            <a href="/azure/AWB/{{ $product_detail->AWBFileName ?? $shipment_package->UPSTrackingNo.'-AWB.gif' }}"
                                        target="_blank">
                                        Download <span class="mdi mdi-download" data-toggle="tooltip" title="Preview"></span>
                                        </a>
                                        </td> --}}
                                            </tr>
                                        @empty
                                            <tr>
                                                <td>No Packages</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="step-4" class="tab-pane" role="tabpanel" aria-labelledby="step-4">
                    {{-- outer row --}}
                    <div class="row">
                        {{-- left column --}}
                        <div class="col col-sm-12 col-md-6 ">

                            {{-- transactionamount, netpayable TODO: add default values --}}
                            <input type="hidden" class="form-control form-control-sm number_input num_input"
                                name="transactionAmount" value="" id="transactionAmount" readonly>
                            <input type="hidden" class="form-control form-control-sm number_input num_input"
                                name="netAmountPayable" value="" id="netAmountPayable" readonly>

                            <table class="table table-striped table-hover table-sm ">
                                {{-- <tr>
                                <th>Account</th>
                                <td>{{ $shipment_package->UPSShipmentNo }}</td>
                            </tr> --}}
                                <tr>
                                    <th>Payment Terms</th>
                                    <td>
                                        @if ($shipment_package->PaymentTerms == 'P/P')
                                            Freight Prepaid
                                        @endif
                                        @if ($shipment_package->PaymentTerms == 'F/C')
                                            Freight Collect
                                        @endif
                                        @if ($shipment_package->PaymentTerms == 'F/D')
                                            Free Domicile
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Destination Country : Zone</th>
                                    <td>{{ $ship_to_party_details->Country }} : {{ $payment_details->Zone }}</td>
                                </tr>

                                {{-- <tr>
                                <th>Destination Country</th>
                                <td>{{ $ship_to_party_details->Country }}</td>
                            </tr> --}}
                                <tr class="" id="">
                                    <th>Area Surcharge</th>
                                    <td id="">
                                        {{ $payment_details->SURAmt > 0
                                            ? 'Surcharge Applicable'
                                            : 'Surcharge Not
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            Applicable' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Shipment Type</th>
                                    <td>
                                        @if ($shipment_package->DocumentType == 'ExpSaverL')
                                            Letter
                                        @endif
                                        @if ($shipment_package->DocumentType == 'ExpSaverD')
                                            Document
                                        @endif
                                        @if ($shipment_package->DocumentType == 'ExpSaver')
                                            Non - Document
                                        @endif
                                        @if ($shipment_package->DocumentType == 'ExpSavero')
                                            Local
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Chargeable Weight</th>
                                    <td>{{ number_format($shipment_package->TotalChgWeight, 2) }} KG
                                    </td>
                                </tr>
                                <tr>
                                    <th>Declared Value</th>
                                    <td class="">{{ $shipmentConfig['ServiceType'] == 'Local' ? 'KES' : ( $shipment_package->TotalDeclaredValueCurr)  }}
                                        {{ number_format($shipment_package->TotalDeclaredValue, 2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Insurance Required</th>
                                    <td id="insuranceRequiredTblDisp">{{ $shipment_package->IsInsured ? 'YES' : 'No' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Payment Method</th>
                                    <td id="paymentMethod">
                                        @if ($payment_details->PaymentMode == 'Account')
                                            Account
                                        @endif
                                        @if ($payment_details->PaymentMode == 'Cash')
                                            Cash
                                        @endif
                                        @if ($payment_details->PaymentMode == 'M-Pesa')
                                            M-Pesa
                                        @endif
                                        @if ($payment_details->PaymentMode == 'Card')
                                            Card
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Transaction ID</th>
                                    <td>{{ $payment_details->RefNo }}</td>
                                </tr>
                                <tr>
                                    <th>Submition Date</th>
                                    <td>
                                        <input type="date" class="form-control form-control-sm" name="SubmitionDate"
                                            value="{{ old('SubmitionDate', \Carbon\Carbon::parse($shipment_package->UPSSubmitDate)->format('Y-m-d')) }}">

                                    </td>
                                </tr>
                                @can('view-shipment-service-provider')
                                    <tr>
                                        <th>Service Provider</th>
                                        <td>
                                            {{ $shipment_package->ServiceProviderCode }}
                                        </td>
                                    </tr>
                                @endcan
                                @can('view-shipment-documents')
                                    <tr>
                                        <th>Label(s)</th>
                                        <td>
                                            <span>
                                                @if ($shipment_package->ShipmentStatus === 'Submitted' || $shipment_package->ShipmentStatus === 'Delivered')
                                                    &nbsp;

                                                    {{-- @if ($product_details->count() > 1)
                                            <a href="/azure/AWB/{{ $product_details[0]->PackageTrackingNo }}?&multiple=true"
                                        target="_blank">
                                        Download <span class="mdi mdi-download" data-toggle="tooltip" title="Download"></span>
                                        </a>
                                        @else --}}
                                                    {{-- {{ dd($shipment_package)}} --}}
                                                    <a href="/azure/AWB/{{ $shipment_package->UPSShipmentNo . '-AWB-label(s).pdf' }}"
                                                        target="_blank">
                                                        {{ $shipment_package->UPSShipmentNo }}
                                                        <span class="mdi mdi-download" data-toggle="tooltip"
                                                            title="Preview"></span>
                                                    </a>
                                                    {{-- @endif --}}
                                                    &nbsp;
                                                    <div class="btn-group dropup">
                                                        <span type="button" class="dropdown-toggle dropdown-toggle-split"
                                                            id="dropdownMenuIconButton3" data-toggle="dropdown"
                                                            aria-haspopup="true" aria-expanded="false">
                                                            <i class="mdi mdi-share-variant"></i>
                                                        </span>
                                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuIconButton3">
                                                            <a class="dropdown-item" data-toggle="modal" href="#emil">
                                                                <span class="mdi mdi-email-outline"></span> Mail
                                                            </a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="#" id="whatsapp"><span
                                                                    class="mdi mdi-whatsapp"></span>
                                                                WhatsApp</a>
                                                        </div>
                                                    </div>
                                                    <div class="modal fade" data-backdrop="true" data-keyboard="false"
                                                        id="emil" tabindex="1" role="dialog"
                                                        aria-labelledby="emilLabel" aria-hidden="true">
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
                                                                        <label for="emailAddresses">Email Addresses (
                                                                            <small>Separate
                                                                                By comma</small> )</label>
                                                                        <textarea name="emailAddresses" id="emailAddresses" class="form-control form-control-sm">{{ old('emailAddresses', $ship_from_party_details->ContractEmailID . ', ') }}</textarea>
                                                                        <input type="hidden" name="shipmentID"
                                                                            id="shipmentID"
                                                                            value="{{ $shipment_package->Id }}">
                                                                    </form>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <input type="button" name="closeModal"
                                                                        class="btn btn-secondary" data-dismiss="modal"
                                                                        value="Close" />
                                                                    <input type="submit" class="btn btn-primary"
                                                                        name="sendMail" id="sendMail" value="Send Email" />
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                        </td>
                                    </tr>

                                    @can('view-shipment-receipt')
                                        <tr>
                                            <th>Cash Sale</th>
                                            <td>
                                                @if ($shipment_package->ShipmentStatus === 'Submitted' || $shipment_package->ShipmentStatus === 'Delivered')
                                                    <a href="/azure/Receipt/{{ $payment_details->ReceiptNo }}-Receipt.pdf"
                                                        target="_blank"> {{ $payment_details->ReceiptNo }} <span
                                                            class="mdi mdi-download" data-toggle="tooltip"
                                                            title="Preview"></span>
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Invoice | Packing List</th>
                                            <td>
                                                <div class="row">
                                                    <div class="col-md-3"><a target="__blank"
                                                            href="{{ URL::signedRoute('generate.document', ['packing-list', $shipment_package->Id]) }}">Packing
                                                            List <span class="fa fa-refresh mb-2" title="Generate"></span></a>
                                                        <br>
                                                        <a target="__blank"
                                                            href="{{ URL::signedRoute('generate.document', ['invoice', $shipment_package->Id]) }}">Invoice
                                                            <span class="fa fa-refresh" title="Generate"></span></a>
                                                    </div>
                                                    <div class="col-md-9">
                                                        <div class="">
                                                            <div class="">
                                                                <form id="upload-form" enctype="multipart/form-data">
                                                                    <input type="hidden" name="shipmentID"
                                                                        value="{{ $shipment_package->Id }}">
                                                                    <input type="file" name="file" it="file"
                                                                        class="mb-1"> <br>
                                                                    <select name="name" id="name" class="">
                                                                        <option value="">Type</option>
                                                                        <option value="PackingList">PackingList</option>
                                                                        <option value="Invoice">Invoice</option>
                                                                    </select>
                                                                    <button type="submit" name="upload" id="upload"
                                                                        class="btn btn-sm btn-outline-success p-1">Upload
                                                                        File</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endcan

                                    @can('view-shipment-attachments')
                                        <tr>
                                            <th class="mb-0">Attachmentttttt(s) <br>
                                                {{-- <small class="muted">
                                            <a class="addAttachment" type="" style="">
                                                <i class="fldemo fa fa-md fa-plus"></i> Add Attachment
                                            </a>
                                        </small> --}}
                                            </th>
                                            <td class="mb-0">
                                                <ul class="mb-0 text-left" style="list-style-type: none">
                                                    @forelse($shipment_documents as $document)
                                                        <li class="text-wrap">
                                                            @can('view-sp-waybill')
                                                                {{ $document->Name }}

                                                                @php
                                                                    $isPdf = str_ends_with($document->FilePath, '.pdf');
                                                                    $path = str_contains($document->FilePath, 'https')
                                                                        ? $document->FilePath
                                                                        : '/azure/' .
                                                                            explode('/', $document->FilePath)[1] .
                                                                            '/' .
                                                                            basename($document->FilePath);
                                                                @endphp

                                                                <!-- Conditional Preview link based on file type -->
                                                                <a href="javascript:void(0);"
                                                                    onclick="previewDocument('{{ $path }}', {{ $isPdf ? 'true' : 'false' }})">
                                                                    <span class="mdi mdi-download" data-toggle="tooltip"
                                                                        title="Preview"></span>
                                                                </a>
                                                            @endcan
                                                        </li>
                                                    @empty
                                                        <li>No documents available.</li>
                                                    @endforelse
                                                </ul>
                                                <div id="attachClone"></div>
                                                <div class="clone d-none ">
                                                    <div class="hdtuto control-group lst input-group mt-1" style="">
                                                        <input type="file" name="attachmentNames[]"
                                                            class="myfrm form-control mr-1 form-control-sm">
                                                        <input type="text" name="attachmentDescription[]"
                                                            class="myfrm form-control form-control-sm" placeholder="Description">
                                                        <div class="input-group-btn">
                                                            <button class="btn btn-danger btn-sm" type="button" style="">
                                                                <i class="fldemo fa fa-minus"></i> </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endcan

                                @endcan


                            </table>

                        </div>
                        {{-- /end of left column --}}
                        {{-- right column --}}
                        <div class="col col-sm-12 col-md-6">
                            <div class="pricing card-deck flex-column flex-md-row ">
                                <div class="card card-pricing popular shadow text-center px-3 mb-4">
                                    <span class="h6 w-60 mx-auto px-4 py-1 rounded-bottom bg-primary text-white shadow-sm">
                                        Payment Summary In
                                        @foreach ($currency as $curr)
                                            {{ $curr->BaseCurrencyCode }}
                                        @endforeach
                                    </span>
                                    <div class="card-body pt-0 table-responsive">
                                        <table class="table freight display responsive table-md">
                                            <tr>
                                                <th style="font-size:18px">SERVICE TYPE</th>
                                                <td>
                                                    @php
                                                        $sl = in_array(
                                                            'PRIORITY',
                                                            explode('_', $shipment_package->ServiceLevel),
                                                        )
                                                            ? 'PRIORITY'
                                                            : 'ECONOMY';
                                                    @endphp
                                                    <select name="serviceClassToggle" id="serviceClassToggle"
                                                        class="form-control form-control-sm disabled">
                                                        <option value="PRIORITY"
                                                            @if ($sl == 'PRIORITY') selected @endif>PRIORITY
                                                        </option>
                                                        <option value="ECONOMY"
                                                            @if ($sl == 'ECONOMY') selected @endif>ECONOMY
                                                        </option>
                                                    </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-left">FREIGHT</td>
                                                <td>
                                                    {{-- <span class="text-muted float-left bilcurr">{{
                                                    $payment_details->BillingCurrencyCode }}</span> --}}
                                                    {{-- {{dd($shipment_package)}} --}}
                                                    <span
                                                        class="float-right">{{ number_format($payment_details->FRTBaseAmt, 2) }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-left">FSC</td>
                                                <td>
                                                    {{-- <span class="text-muted float-left bilcurr">{{
                                                    $payment_details->BillingCurrencyCode }}</span> --}}
                                                    <span
                                                        class="float-right">{{ number_format($payment_details->FSCBaseAmt, 2) }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-left">AREA SURCHARGE</td>
                                                <td>
                                                    <span
                                                        class="float-right surchargeTblDisp">{{ $payment_details->SURBaseAmt ?? '0.00' }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-left">INSURANCE</td>
                                                <td>
                                                    {{-- <span class="text-muted float-left bilcurr">{{
                                                    $payment_details->BillingCurrencyCode }}</span> --}}
                                                    <span
                                                        class="float-right">{{ number_format($payment_details->INSBaseAmt, 2) }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>SUB TOTAL</th>
                                                <td>
                                                    {{-- <span class="text-muted float-left bilcurr">{{
                                                    $payment_details->BillingCurrencyCode }}</span> --}}
                                                    <span
                                                        class="float-right font-weight-bold">{{ number_format($payment_details->AmtPaid - ($payment_details->VAT + $payment_details->RoundoffBase), 2) }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-left">VAT</td>
                                                <td>
                                                    {{-- <span class="text-muted float-left bilcurr">{{
                                                    $payment_details->BillingCurrencyCode }}</span> --}}
                                                    <span
                                                        class="float-right">{{ number_format($payment_details->VAT, 2) }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>TOTAL</th>
                                                <td>
                                                    {{-- <span class="text-muted float-left bilcurr">{{
                                                    $payment_details->BillingCurrencyCode }}</span> --}}
                                                    <span class="float-right font-weight-bold totalPayableTblDisp">
                                                        <?php
                                                        echo number_format((float) $payment_details->AmtPaid - (float) $payment_details->RoundoffBase, 2);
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
                                                        {{--
                                                    <?php
                                                    // echo number_format((float)$payment_details->RoundoffBase,2);
                                                    ?> --}}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th style="font-size:18px">TOTAL AMOUNT PAYABLE</th>
                                                <td style="font-size:18px" class="float-right font-weight-bold">
                                                    {{-- <span class="float-right font-weight-bold totalAmntroundTblDisp"
                                                    style="font-size:18px"> --}}
                                                    @foreach ($currency as $curr)
                                                        {{ $curr->BaseCurrencyCode }}
                                                    @endforeach
                                                    <?php
                                                    //   echo  ($payment_details->RoundoffBase,2) + number_format($payment_details->AmtPaid,2);
                                                    echo number_format((float) $payment_details->NetPayable, 2);
                                                    //
                                                    ?>
                                                    </span>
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
        type="text/css" />
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <style>
        .modal {
            z-index: 9999
        }
    </style>
@endsection
@section('scripts')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>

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
        $(document).ready(function() {

            $('#upload-form').submit(function(event) {
                event.preventDefault(); // Prevent page from refreshing on form submission
                var formData = new FormData(this); // Create FormData object to store file data
                if ($('#file').val() == '') {
                    alert('Upload file !!');
                } else if ($('#name').val() == '') {
                    alert('File Type is Required !!');
                } else {
                    $('#upload').attr('disabled', true).html('...uploading !!');
                    $.ajax({
                        url: '/upload/scans', // URL of server-side file upload script
                        type: 'POST',
                        data: formData,
                        processData: false, // Disable automatic processing of data for jQuery
                        contentType: false, // Disable automatic content type header for jQuery
                        success: function(response) {
                            $('#upload').attr('disabled', false).html('Upload File');
                            if (response.success) {
                                alert(response.message);
                                location.reload();
                            } else {
                                alert(response.message)
                            }
                            console.log(
                                'File uploaded successfully'); // Handle success response
                        },
                        error: function(jqXHR, textStatus, errorMessage) {
                            $('#upload').attr('disabled', false).html('Upload File');
                            console.log('File upload failed: ' +
                                errorMessage); // Handle error response
                        }
                    });
                }
            });

            let cancelReasons = JSON.parse(@json($cancelShipmentReasons));
            let data = {
                "cancelReason": $('#cancelReason option:selected').text(),
                "cancelCode": $('#cancelReason option:selected').attr('code'),
                "cancelID": $('#cancelReason').val()
            };

            $('#cancelReason').change(function() {
                data.cancelReason = $('#cancelReason option:selected').text();
                data.cancelCode = $('#cancelReason option:selected').attr('code'),
                    data.cancelID = $('#cancelReason').val()
            });

            cancelReasons.forEach(element => {
                /*update the cancel shipment options*/
                $('#cancelReason').append('<option value="' + element.ID + '" code="' + element.Code +
                    '">' + element.Description + '</option>')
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

            /*Cancel Shipment*/
            $('#submitCancelButton').on('click', function() {
                jQuery.noConflict();

                if ($('#cancelReason').val() == '' || $('#cancelReason').val() == null || $('#cancelReason')
                    .val() == undefined) {
                    $('#cancelReason').addClass('is-invalid');
                } else {
                    $('#cancelReason').removeClass('is-invalid');
                    $('#cancelShipmentForm')[0].reset();
                    $(".cancelShipmentModal").modal('hide');

                    swal({
                        title: "Confirm !!",
                        text: "Confirm Cancel Shipment !!",
                        icon: "warning",
                        buttons: true,
                        dangerMode: false,
                    }).then((willCancel) => {
                        if (willCancel) {
                            /*Ajax to update shipment status*/
                            data.shipmentID = `{{ $shipment_package->Id }}`;
                            data.shipmentIdentificationNumber =
                                `{{ $shipment_package->UPSTrackingNo }}`;
                            data.serviceProviderCode =
                                `{{ $shipment_package->ServiceProviderCode }}`;
                            data.senderCountryCode =
                                `{{ $ship_from_party_details->CountryCode }}`;
                            data._token = "{{ csrf_token() }}";

                            $('.overlay').toggle('show');
                            /* console.log(data); */
                            $.ajax({
                                url: '/cancel/shipment',
                                type: 'POST',
                                data: data,
                                success: function(response) {
                                    $('.overlay').toggle('hide');

                                    if (response.ResponseStatusCode == 1) {
                                        swal({
                                            title: response
                                                .ResponseStatusDescription,
                                            icon: "success"
                                        }).then(function() {
                                            window.location.reload();
                                        });
                                    } else {
                                        swal({
                                            title: response
                                                .ResponseStatusDescription,
                                            icon: "warning"
                                        }).then(function() {
                                            window.location.reload();
                                        });
                                    }
                                },
                                error: function(err) {
                                    console.log(err);
                                }

                            }); /**/

                        } else {
                            /*Do nothing*/
                            console.log('...');
                        }
                    });
                }
            });

            let choice = $.trim($('#paymentMethod').text()) == 'Card' ? true : false;
            if (choice) {
                processTransactionCharges();
            } else {
                reverseTransactionCharges();
            }

            /**Send Mail click function*/
            $('#sendMail').on('click', function(e) {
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
                    success: function(response) {
                        if (response[0]) {
                            /* $("form").reset();*/
                            $('.overlay').hide();
                            window.location.reload();
                        } else {
                            /*console.log(response);*/
                        }
                    },
                    error: function(error) {
                        /*console.log(error);*/

                    }
                });

            });
            /*Send Whatsapp Notification*/
            /**$('#whatsapp').on('click', function(){
                $('.overlay').show();

             * shipment id
             * shipment description
             * from country
             * to country
             * tracking number
             * receipt no
             * total weight
             * net amnt
             *
               let data = {
                   shipmentID: `{{ $shipment_package->Id }}`,
                   shipmentDescription: 'Description',//todo: get description from package
                   shipFrom: $('#shipFromCountryOrTerritory').val(),
                   shipTo: $('#shipToCountryOrTerritory').val(),
                   trackingNo: `{{ $shipment_package->UPSTrackingNo }}`,
                   receiptNo: `{{ $payment_details->ReceiptNo }}`,
                   paymentMode:`{{ $payment_details->PaymentMode }}`,
                   refNo: `{{ $payment_details->RefNo }}`,
                   totalWeight: $('#chargeableWeight').val(),
                   netAmount: `{{ $payment_details->NetPayable }}`,
                   tel: `{{ $shipperCountry->ISDCode }}{{ $ship_from_party_details->ContactPhoneNo }}`,
               };

               $.ajax({
                   url: `{{ URL::signedRoute('whatsapp') }}`,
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
            });*/
            /*Disable all inputs*/
            $("form :input").not(
                "[name=shipmentID],[name=upload],[name=file],[name=name],[name=next],[name=cancelReason], [name=previous], [name=emailAddresses], [name=sendMail], [name=closeModal]"
            ).prop(
                "disabled", true);
            $("#emilAddressess_tag").prop('disabled', false);
            $("#name").prop('disabled', false);
            /*Number input formatter*/
            document.querySelector('.number_input').addEventListener('focus', function(evt) {
                evt.target.select();
                if ('ontouchstart' in window) {
                    setTimeout(function() {
                        evt.target.setSelectionRange(0, 9999);
                    }, 1);
                }
            }, true);

            $('.num_input').number(true, 2);


            /*Prevent enter key press on the form */
            $(window).keydown(function(event) {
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
                goToStep: function(stepNum) {
                    this._showStep(stepNum);
                }
            });
            /* Initialize the leaveStep event*/
            $("#smartwizard").on("leaveStep", function(e, anchorObject, currentStepIndex, nextStepIndex,
                stepDirection) {
                /*Show the loader*/
                $('#smartwizard').smartWizard("loader", "show");
                return true;
            });
            $("#smartwizard").on("leaveStep", function(e, anchorObject, currentStepIndex, nextStepIndex,
                stepDirection) {
                /*Show the loader*/
                $('#smartwizard').smartWizard("loader", "show");
                return true;
            });
            /* Initialize the showStep event*/
            $("#smartwizard").on("showStep", function(e, anchorObject, stepIndex, stepDirection) {
                $('#smartwizard').smartWizard("loader", "hide");
                return true;
            });

            $('#sendMail').on('click', function() {
                $('.overlay').show();
            });

        });

        function previewDocument(url, isPdf) {
            if (isPdf) {
                // Open a new window for PDF preview
                const pdfWindow = window.open('', '_blank');
                pdfWindow.document.write(`
                <html>
                <head>
                    <title>PDF Preview</title>
                    <style>
                        body, html { margin: 0; padding: 0; }
                        iframe { width: 100%; height: 100vh; border: none; }
                    </style>
                </head>
                <body>
                    <iframe src="${url}" frameborder="0"></iframe>
                </body>
                </html>
            `);
                pdfWindow.document.close();
            } else {
                // Open a new window for GIF preview and print
                const printWindow = window.open('', '_blank');
                printWindow.document.write(`
                <html>
                <head>
                    <title>UPS Label</title>
                    <style>
                        body, html { margin: 0; padding: 0; text-align: center; }
                        img { max-width: 100%; height: auto; }
                        button { margin-top: 20px; padding: 10px 20px; font-size: 16px; }
                    </style>
                </head>
                <body>
                    <img src="${url}" alt="Shipment Label">

                </body>
                </html>
            `);
                printWindow.document.close();

                // Trigger print after a short delay to allow the image to load
                setTimeout(() => {
                    printWindow.print();
                }, 500);
            }
        }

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
