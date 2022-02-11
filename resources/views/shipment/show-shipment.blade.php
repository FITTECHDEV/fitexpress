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
                            </div>

                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shippersVATNo">Shipper's V.A.T No.</label>
                                <input type="text" class="form-control form-control-sm "
                                       value="{{ old('shippersVATNo', $ship_from_party_details->VATNumber) }}" name="shippersVATNo"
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
                                    or {{-- <i class="mdi mdi-city icon-sm"></i> --}}Company Name </label>
                                <input type="text" value="{{ old('shipFromName', $ship_from_party_details->CompanyName) }}"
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
                                <label for="shipFromAddressLineOne">Address Line 1 </label>
                                <textarea
                                    class="form-control form-control-sm @error('shipFromAddressLineOne') is-invalid @enderror"
                                    name="shipFromAddressLineOne" id="shipFromAddressLineOne"
                                    aria-label="Ship From Address Line 1"
                                    placeholder="The Ship from street address including name and number">{{ old('shipFromAddressLineOne', $ship_from_party_details->AddressLine1) }}</textarea>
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
                                <label for="shipFromAddressLineTwo">Address Line 2</label>
                                <textarea
                                    class="form-control form-control-sm @error('shipFromAddressLineTwo') is-invalid @enderror"
                                    name="shipFromAddressLineTwo" id="shipFromAddressLineTwo"
                                    aria-label="Ship From Address Line"
                                    placeholder="Alternative Ship from street address including name and number ">{{ old('shipFromAddressLineTwo', $ship_from_party_details->AddressLine2) }}</textarea>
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
                                <label for="shipFromPhoneNumber">Phone Number  </label>
                                <input type="text"
                                       class="form-control form-control-sm number_input @error('shipFromPhoneNumber') is-invalid @enderror"
                                       value="{{ old('shipFromPhoneNumber', $ship_from_party_details->ContactPhoneNo) }}"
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
                                        <label for="shipFromCountryOrTerritory">Country or Territory</label>
                                        <br>
                                        <select class="custom-select"
                                                name="shipFromCountryOrTerritory"
                                                id="shipFromCountryOrTerritory">
                                            <option value="" selected disabled></option>
                                            @forelse ($countries as $country)
                                                <option value="{{$country->CountryName}}"
                                                        id="{{  $country->CountryID }}" code="{{ $country->CountCode }}"
                                                        @if(old('shipFromCountryOrTerritory', $ship_from_party_details->Country) == $country->CountryName) selected @endif>{{$country->CountryName}}</option>
                                            @empty
                                                <option value="" disabled>No Country Data</option>
                                            @endforelse
                                        </select>
                                        <input type="hidden" name="shipFromCountryCode" id="shipFromCountryCode"
                                               value="{{ old('shipFromCountryCode', $ship_from_party_details->CountryCode) }}">
                                        <input type="hidden" name="shipFromCountryId" id="shipFromCountryId"
                                               value="{{ old('shipFromCountryId', $ship_from_party_details->CountryID) }}">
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
                                        <label for="shipFromProvinceState">Province / State </label>
                                        <input type="text"
                                               class="form-control form-control form-control-sm @error('shipFromProvinceState') is-invalid @enderror"
                                               value="{{ old('shipFromProvinceState', $ship_from_party_details->Province) }}"
                                               name="shipFromProvinceState" id="shipFromProvinceState"
                                               aria-label="Ship From Province"
                                               placeholder="Ship From Province">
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
                                {{-- shipFromCity --}}
                                <div class="col-md-6">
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
                                {{-- ship from zipcode
                                <div class="col-md-6 d-none" id="shipFromZipCodeCol">
                                    <div class="form-group">
                                        <label for="shipFromZipCode">Zip Code  </label>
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
                                <input type="text" value="{{ old('receiversAccountNumber', $ship_to_party_details->UPSAccountNumber) }}"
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
                                       value="{{ old('receiversVATNo', $ship_to_party_details->VATNumber) }}"
                                       id="receiversVATNo" aria-label="Ship From Phone Number"
                                       placeholder="Receiver's VAT No">
                                <span id="msg_receivers_vat_no" class="text-danger text-sm"></span>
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
                                <label for="shipToAddressLineOne">Address Line 1 </label>
                                <textarea class="form-control form-control-sm @error('shipToAddressLineOne')
                                    is-invalid @enderror" name="shipToAddressLineOne"
                                          id="shipToAddressLineOne" aria-label="Ship From Address Line"
                                          placeholder="The Ship To street address including name and number ">{{ old('shipToAddressLineOne', $ship_to_party_details->AddressLine1) }}</textarea>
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
                                <label for="shipToAddressLineTwo">Address Line 2</label>
                                <textarea class="form-control form-control-sm" name="shipToAddressLineTwo"
                                          id="shipToAddressLineTwo" aria-label="Ship From Address Line"
                                          placeholder="Alternative Ship To street address including name and number ">{{ old('shipToAddressLineTwo', $ship_to_party_details->AddressLine2) }}</textarea>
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
                                <label for="shipToPhoneNumber">Phone Number  </label>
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
                        {{-- <div class="col-md-6 d-none" id="shipToZipCodeCol">
                            <div class="form-group">
                                <label for="shipToZipCode">Zip Code  </label>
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
                                            <label for="shipToCountryOrTerritory">Country or Territory </label>
                                            <select class="custom-select form-control-sm"
                                                    name="shipToCountryOrTerritory"
                                                    id="shipToCountryOrTerritory"
                                                    aria-label="Ship From Country or Territory">
                                                <option value="" selected disabled>Select Country or Territory</option>
                                                @forelse ($countries as $country)
                                                    <option value="{{$country->CountryName}}"
                                                            id="{{$country->CountryID }}"
                                                            code="{{$country->CountCode }}"
                                                            @if(old('shipToCountryOrTerritory', $ship_to_party_details->Country) == $country->CountryName) selected @endif>{{$country->CountryName}}</option>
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
                                <div class="col-md-6" id="shipToProvinceStateCol">
                                    <div class="form-group">
                                        <label for="shipToProvinceState">Province / State</label>
                                        <input type="text" class="form-control form-control-sm"
                                               value="{{ old('shipToProvinceState', $ship_to_party_details->Province) }}"
                                               name="shipToProvinceState" id="shipToProvinceState"
                                               placeholder="Province/State">
                                        <input type="hidden" name="shipToProvinceStateID"
                                               value="{{ old('shipToProvinceStateID', $ship_to_party_details->ProvinceID) }}" id="shipToProvinceStateID">
                                        <input type="hidden" name="shipToProvinceStateCode"
                                               value="{{ old('shipToProvinceStateCode', $ship_to_party_details->ProvinceCode) }}" id="shipToProvinceStateCode">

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
                                            <label for="shipToCity">City </label>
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

                                {{-- ship to postal code --}}
                                <div class="col-md-6" id="shipToPostalZipCodeCol">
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
                                <textarea name="descriptonOfGoods" id="descriptonOfGoods"
                                          class="form-control form-control-sm @error('descriptionOfGoods') is-invalid @enderror ">{{ old('descriptonOfGoods', $product_details->Description) }}</textarea>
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
                                <div class="col-md-6"><label for="">Declared Value <i data-toggle="tooltip" title="" class="icofont-info-circle"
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
                                    @enderror</div>
                                <div class="col-md-6">
                                    <label for="declaredValueForCarriageCurr">Currency</label>
                                    <select name="declaredValueForCarriageCurr" id="declaredValueForCarriageCurr"
                                            class="form-control form-control-sm @error('declaredValueForCarriageCurr') is-invalid @enderror">
                                        <option value="KES" @if(old('declaredValueForCarriageCurr', $product_details->DeclaredValueCurr) == 'KES') selected @endif>KSH</option>
                                        <option value="USD" @if(old('declaredValueForCarriageCurr', $product_details->DeclaredValueCurr) == 'USD') selected @endif>USD</option>
                                    </select>
                                    <input type="hidden" name="declaredValueForCarriageCurrID" id="declaredValueForCarriageCurrID">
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
                                        <option value="02"  @if(old('packageType', $product_details->PackageType) == "02") selected @endif>My Packaging</option>
                                        <option value="01" @if(old('packageType', $product_details->PackageType) == "01") selected @endif>UPS Express Envelope </option>
                                        <option value="21"  @if(old('packageType', $product_details->PackageType) == "21") selected @endif>UPS Express Box</option>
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
                                    <input type="text" name="packageQuantity" id="packageQuantity" min="1" value="{{ old('packageQuantity', $product_details->Packages) }}"
                                           class="form-control form-control-sm text-right number_input">
                                    <span id="msg_package_quantity" class="text-danger text-sm"></span>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-6 col">
                            <div class="form-group row">
                                <label for="insuranceCheckBox" class="form-label control-label col-md-6 col">Insurance Required</label>
                                <div class="col-md-6 col">
                                    <input type="checkbox" name="insuranceCheckBox" id="insuranceCheckBox"
                                        @if(old('insuranceCheckBox', $shipment_package->IsInsured)) checked @endif
                                           class="form-check-input control-md" >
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
                                           name="packageLength" id="packageLength" min="1.00" value="{{old('packageLength', $product_details ->Length)}}">
                                    <span id="msg_package_length" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-3">
                                    <label for="width">Width</label>
                                    <input type="text"
                                           class="form-control form-control-sm number_input  @error('packageWidth') is-invalid @enderror num_input"
                                           placeholder="Width" min="1.00" value="{{old('packageWidth', $product_details ->Width)}}"
                                           name="packageWidth" id="packageWidth"  >
                                    <span id="msg_package_width" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-3">
                                    <label for="height">Height</label>
                                    <input type="text"
                                           class="form-control form-control-sm number_input  @error('packageHeight') is-invalid @enderror num_input"
                                           placeholder="Height"
                                           name="packageHeight" id="packageHeight" min="1.00" value="{{old('packageHeight', $product_details ->Height)}}">
                                    <span id="msg_package_height" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-3">
                                    <label for="height">UOM <i class="icofont-info-circle" data-toggle="tooltip"
                                                               title="Length Unit Of Measure"></i></label>
                                    <select name="uomDimension" id="uomDimension"
                                            class="form-control form-control-sm @error('uomDimension') is-invalid @enderror">
                                        <option value="CM" @if(old('uomDimension', $product_details ->UOMDimensions)=="CM") selected @endif>CM</option>
                                        <option value="M"  @if(old('uomDimension', $product_details ->UOMDimensions)=="M") selected @endif>M</option>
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
                                            <option value="ExpSaverL" @if(old('documentType', $shipment_package ->DocumentType) == "ExpSaverL") selected @endif>Letter</option>
                                            <option value="ExpSaverD" @if(old('documentType', $shipment_package ->DocumentType) == "ExpSaverD") selected @endif>Document</option>
                                            <option value="ExpSaver" @if(old('documentType', $shipment_package ->DocumentType) == "ExpSaver") selected @endif>Non - Document</option>
                                     </select>
                                    </div>
                                </div>
                            </div>
                            <div class="">
                                <div class="form-group row">
                                    <div class="col-md-3">
                                        <label for="paymentTerms">Payment Terms</label></div>
                                    <div class="col-md-9">
                                        <select class="form-control form-control-sm @error('paymentTerms') is-invalid @enderror"
                                        name="paymentTerms" id="paymentTerms">
                                        <option value="P/P" @if(old('paymentTerms', $shipment_package->PaymentTerms) == "P/P" ) selected @endif>Freight Prepaid</option>
                                        <option value="F/C" @if(old('paymentTerms', $shipment_package->PaymentTerms) == "F/C" ) selected @endif>Freight Collect</option>
                                        <option value="F/D" @if(old('paymentTerms', $shipment_package->PaymentTerms) == "F/D" ) selected @endif>Free Domicile</option>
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
                                    <input type="number" min="0.5"
                                           class="form-control form-control-sm  text-right"
                                           value="{{ old('packageWeight', $product_details ->GrossWeight) }}"
                                           placeholder="Package Weight"
                                           name="packageWeight" id="packageWeight">
                                    <span id="msg_package_weight" class="text-danger text-sm"></span>
                                </div>
                                <div class="col-md-3">
                                    <label for="uonWeight">UOM <i class="icofont-info-circle" data-toggle="tooltip"
                                                                  title="Weight Unit Of Measure"></i></label>
                                    <select name="uomWeight" id="uomWeight" class="form-control form-control-sm">
                                        <option value="KG" @if(old('uomWeight', $product_details ->UOMWeight) == "KG") selected @endif>KG</option>
                                        <option value="T" @if(old('uomWeight', $product_details ->UOMWeight) == "T") selected @endif>Tonnes</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        {{-- reference 1 --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="referenceOne">Reference #1</label>
                                <input type="text" name="referenceOne" value="{{ old('referenceOne', $shipment_package->ShipmentReferenceNo1) }}"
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
                                value="{{ old('volumetricWeight', $product_details ->VolumeWeight) }}"
                                       class="form-control form-control-sm @error('volumetricWeight') is-invalid @enderror">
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
                                <label for="referenceTwo">Reference #2</label>
                                <input type="text" name="referenceTwo" value="{{ old('referenceTwo', $shipment_package->ShipmentReferenceNo2) }}"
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
                            {{-- <div class="col-md-6">
                                <div class="form-group row">
                                    <label for="accountNo" class="control-label col-md-4">Account No.</label>
                                    <div class="col-md-8">
                                        <input type="text" name="accountNo" id="accountNo"
                                        value="{{ $shipment_package->UPSShipmentNo }}"
                                            class="form-control form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="paymentTermsDisp" class="control-label col-md-4">Payment Terms</label>
                                    <div class="col-md-8">
                                        <select
                                        class="form-control form-control-sm @error('paymentTerms') is-invalid @enderror"
                                        name="paymentTerms" id="paymentTerms">
                                        <option value="P/P" @if(old('paymentTerms', $shipment_package->PaymentTerms) == "P/P" ) selected @endif>Freight Prepaid</option>
                                        <option value="F/C" @if(old('paymentTerms', $shipment_package->PaymentTerms) == "F/C" ) selected @endif>Freight Collect</option>
                                        <option value="F/D" @if(old('paymentTerms', $shipment_package->PaymentTerms) == "F/D" ) selected @endif>Free Domicile</option>
                                    </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="countryOfDestination" class="col-md-4 control-label">Destination Country</label>
                                    <div class="col-md-8">
                                        <input type="text" name="countryOfDestination" id="countryOfDestination"
                                        value="{{ $ship_to_party_details->Country }}"
                                            class="form-control form-control-sm" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="shipmentType" class="col-md-4 cotrol-label">Shipment Type</label>
                                    <div class="col-md-8">
                                        <select
                                        class="form-control form-control-sm @error('documentType') is-invalid @enderror"
                                        name="documentType" id="documentType">
                                        <option value="ExpSaverL" @if(old('documentType', $product_details ->DocumentType) == "ExpSaverL") selected @endif>Letter</option>
                                        <option value="ExpSaverD" @if(old('documentType', $product_details ->DocumentType) == "ExpSaverD") selected @endif>Document</option>
                                        <option value="ExpSaver" @if(old('documentType', $product_details ->DocumentType) == "ExpSaver") selected @endif>Non - Document</option>
                                        <option value="ExpSaver" @if(old('documentType', $product_details ->DocumentType) == "ExpSaverLo") selected @endif>Local</option>
                                    </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="chgWeight" class="control-label col-md-4">Chg. Weight</label>
                                    <div class="col-md-8">
                                        <input type="text" name="chgWeightDisp" id="chgWeightDisp"
                                        value="{{ $product_details->ChgWeight }}"
                                            class="form-control form-control-sm num_input" readonly='true'>
                                        <input type="hidden" name="chgWeightVal" id="chgWeightVal" class="">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="insurance" class="col-md-4">Insurance</label>
                                    <div class="col-md-8">
                                        <input type="text" name="insurance" id="insurance"
                                        value="{{ $payment_details->INSBaseAmt }}"
                                            class="form-control form-control-sm num_input" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="paymentMethod" class="control-label col-md-4">Payment Method</label>
                                    <div class="col-md-8">
                                        <select name="paymentMethod" id="paymentMethod"
                                                class="form-control form-control-sm @error('paymentMethod') is-invalid @enderror">
                                            <option value="Account" @if($payment_details->PaymentMode == "Account") selected @endif>Account</option>
                                            <option value="Cash" @if($payment_details->PaymentMode == "Cash") selected @endif>Cash</option>
                                            <option value="M-Pesa" @if($payment_details->PaymentMode == "M-Pesa") selected @endif>M-Pesa</option>
                                            <option value="Card" @if($payment_details->PaymentMode == "Card") selected @endif>Card</option>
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
                                        value="{{ $payment_details->RefNo }}"
                                            id="transactionID" required>
                                    </div>
                                </div>
                            </div> --}}
                            <div class="col-md-6">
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
                                        <td>{{ number_format($product_details->ChgWeight,2) }} {{ $product_details->UOMWeight }}</td>
                                    </tr>
                                    <tr>
                                        <th>Destination Country</th>
                                        <td>{{ $ship_to_party_details->Country }}</td>
                                    </tr>
                                    <tr>
                                        <th>Payment Method</th>
                                        <td>
                                            @if($payment_details->PaymentMode == "Account") Account @endif
                                            @if($payment_details->PaymentMode == "Cash") Cash @endif
                                             @if($payment_details->PaymentMode == "M-Pesa") M-Pesa @endif
                                            @if($payment_details->PaymentMode == "Card") Card @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Transaction ID</th>
                                        <td>{{ $payment_details->ReceiptNo }}</td>
                                    </tr>
                                </table>
                            </div>
                            {{-- /end of left column --}}
                            {{-- right column --}}
                            <div class="col-md-6">
                                {{-- <h3 class="text-center border-bottom">Payment Summary</h3> --}}
                                {{-- <div class="form-group row justify-content-center">
                                    <label for="currency" class="col-label col-md-3">Currency</label>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control form-control-sm text-right" name="currency"
                                            value="{{ $payment_details->BillingCurrencyCode }}"
                                            id="currency" readonly>
                                    </div>
                                </div>
                                <div class="form-group row justify-content-center">
                                    <label for="paymentZone" class="col-label col-md-3">Zone</label>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control form-control-sm text-right" name="paymentZone"
                                        value="{{ $payment_details->Zone }}"
                                            id="paymentZone" readonly>
                                    </div>
                                </div>
                                <div class="form-group row justify-content-center">
                                    <label for="freight" class="col-label col-md-3">Freight</label>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control form-control-sm num_input" name="freight"
                                        value="{{ $payment_details->FRTBaseAmt }}"
                                            id="freight" readonly>
                                    </div>
                                </div>
                                <div class="form-group row justify-content-center">
                                    <label for="fsc" class="col-label col-md-3">FSC</label>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control form-control-sm num_input" name="fsc"
                                        value="{{ $payment_details->FSCBaseAmt }}"
                                            id="fsc" readonly>
                                    </div>
                                </div>
                                <div class="form-group row justify-content-center">
                                    <label for="insuranceDisp" class="col-label col-md-3">Insurance</label>
                                    <div class="col-md-8 ">
                                        <input type="text" class="form-control form-control-sm num_input text-right"
                                            name="insuranceDisp" id="insuranceDisp" value="{{old('insuranceDisp', $payment_details->INSBaseAmt)}}" readonly>
                                    </div>
                                </div>
                                <div class="form-group row justify-content-center">
                                    <label for="subTotal" class="col-label col-md-3">Sub Total</label>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control form-control-sm number_input num_input"
                                            value="{{ ($payment_details->AmtPaid - $payment_details->VAT) }}"
                                            name="subTotal" id="subTotal" readonly>
                                    </div>
                                </div>
                                <div class="form-group row justify-content-center">
                                    <label for="vat" class="col-label col-md-3">VAT <i class="icofont-info-circle"
                                                                                    data-toggle="tooltip"
                                                                                    title="Value Added Tax"></i></label>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control form-control-sm number_input num_input"
                                        value="{{ $payment_details->VAT }}"
                                            name="vat" id="vat" readonly>
                                    </div>
                                </div>
                                <div class="form-group row justify-content-center">
                                    <label for="totalPayable" class="col-label col-md-3">TOTAL PAYABLE</label>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control form-control-sm number_input num_input"
                                        value="{{ $payment_details->AmtPaid }}"
                                            name="totalPayable" id="totalPayable" readonly>
                                            {{-- <div class="event">
                                                <span></span>
                                                <div class="info">
                                                  {{ date('M D, Y') }} <br />
                                                  Total Payable
                                                </div>
                                                <div class="price">
                                                    {{ $payment_details->BillingCurrencyCode }} {{ $payment_details->AmtPaid }}
                                                </div>
                                              </div> --}}

                                        {{-- <button type="submit"
                                                class="btn btn-outline-success btn-sm shadow float-right mt-3"
                                                id="create_shipment_btn">
                                            <i class="icofont-truck-loaded"></i> Create Shipment
                                        </button> --}
                                    </div>

                                </div> --}}
                                <div class=" mb-5">
                                    <div class="pricing card-deck flex-column flex-md-row mb-3">
                                        <div class="card card-pricing popular shadow text-center px-3 mb-4">
                                            <span class="h6 w-60 mx-auto px-4 py-1 rounded-bottom bg-primary text-white shadow-sm">Payment Summary</span>

                                            <div class="card-body pt-0">
                                               <table class="table">
                                                <tr>
                                                    <th>FREIGHT</th>
                                                     <td>
                                                         <span class="text-muted float-left">{{ $payment_details->BillingCurrencyCode }}</span>
                                                         <span class="float-right">{{ number_format($payment_details->FRTBaseAmt,2) }}</span>

                                                        </td>
                                                </tr>
                                                <tr>
                                                    <th>FSC</th>
                                                    <td>
                                                        <span class="text-muted float-left">{{ $payment_details->BillingCurrencyCode }}</span>
                                                         <span class="float-right">{{ number_format($payment_details->FSCBaseAmt,2) }}</span></td>
                                                </tr>
                                                <tr>
                                                    <th>INSURANCE</th>
                                                    <td>
                                                        <span class="text-muted float-left">{{ $payment_details->BillingCurrencyCode }}</span>
                                                         <span class="float-right">{{ number_format($payment_details->INSBaseAmt,2) }}</span></td>
                                                </tr>
                                                <tr>
                                                    <th>SUB TOTAL</th>
                                                    <td>
                                                        <span class="text-muted float-left">{{ $payment_details->BillingCurrencyCode }}</span>
                                                         <span class="float-right">{{ number_format($payment_details->AmtPaid - $payment_details->VAT,2) }}</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>VAT</th>
                                                    <td>
                                                        <span class="text-muted float-left">{{ $payment_details->BillingCurrencyCode }}</span>
                                                         <span class="float-right">{{ number_format($payment_details->VAT,2) }}</span></td>
                                                </tr>
                                               </table>
                                               <div class="bg-transparent card-header pt-4 border-0">
                                                <h1 class="h2 font-weight-normal text-primary text-center mb-0" data-pricing-value="">
                                               <span class="text-muted">Total</span>   {{ $payment_details->BillingCurrencyCode }}  <span class="price">{{ number_format($payment_details->AmtPaid,2) }}</span></h1>
                                                </div>
                                                {{-- <a href="#" class="btn btn-primary btn-sm mb-3">Print</a> --}}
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
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/smartwizard@5/dist/js/jquery.smartWizard.min.js" type="text/javascript"></script>
    <script src="{{ asset('js/shipment/jquery.number.min.js') }}"></script>
    <script language="javascript">
        $(document).ready(function () {
            /*Disable all inputs*/
            $("form :input").not("[name=next], [name=previous]").prop("disabled", true);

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
            $("#smartwizard").on("showStep", function(e, anchorObject, stepIndex, stepDirection) {
             $('#smartwizard').smartWizard("loader", "hide");
                return true;
            });

        });

    </script>
@endsection










