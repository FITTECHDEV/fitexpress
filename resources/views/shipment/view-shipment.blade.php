@extends('layouts.app')

@section('styles')
    <style>
        #shipmentTable td {
            padding: 2px;
            text-align: center;
        }

    </style>
@endsection

@section('content')
    {{-- <div class="row"> --}}
        {{-- <div class="col-6 col-xl-8 mb-4 mb-xl-0">
            <h2 class="font-weight-normal mb-1">Shipment</h2>
        </div> --}}
        {{-- <div class="col-6 col-xl-4">
            <div class="text-right">
                <div class="dropdown flex-md-grow-1 flex-xl-grow-0">

                </div>
            </div>
        </div> --}}
    {{-- </div> --}}
    <div id="accordion">
        <div class="row mb-2">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header" id="headingOne">
                        <h5 class="mb-0">
                            <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne"
                                aria-expanded="true" aria-controls="collapseOne">
                               <h3>Ship From Details</h3>
                            </button>
                        </h5>
                    </div>
                    <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                        <div class="card-body table-responsive">
                            <table class="table table-sm">
                                <tr>
                                    <th>Shiper's UPS Account No.</th>
                                    <td>{{$shipment_package->UPSShipmentNo ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Shipper's V.A.T. No.</th>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th>Full Name or Company Name</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->CompanyName ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Attention Name</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->ShipFromAttentionName ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Phone Number</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->ContactPhoneNo ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Postal Code</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->PinCode ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Country or Territory</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->Country ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Country Code</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->CountryCode ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>City</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->City ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Address Line 1</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->AddressLine1 ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Address Line 2</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->AddressLine2 ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Ship From Email</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->ContractEmailID ?? '-'}}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header" id="headingTwo">
                        <h5 class="mb-0">
                            <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo"
                                aria-expanded="false" aria-controls="collapseTwo">
                               <h3>Ship To Details</h3>
                            </button>
                            <a href="/shipment" class="btn btn-primary btn-sm float-right"><i class="ti-angle-double-left"></i>
                                Back</a>
                        </h5>
                    </div>
                    <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                        <div class="card-body table-responsive">
                            <table class="table table-sm">
                                <tr>
                                    <th>Receivers's UPS Account No.</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->CountryCode ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Receiver's V.A.T. No.</th>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th>Full Name or Company Name</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->CompanyName ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Attention Name</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->ShipFromAttentionName ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Phone Number</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->ContactPhoneNo ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Postal Code</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->PinCode ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Country or Territory</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->Country ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Country Code</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->CountryCode ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>City</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->City ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Address Line 1</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->AddressLine1 ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Address Line 2</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->AddressLine2 ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Ship To Email</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->ContractEmailID ?? '-'}}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" id="headingThree">
                        <h5 class="mb-0">
                            <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseThree"
                                aria-expanded="false" aria-controls="collapseThree">
                              <h3>Package Information</h3>
                            </button>
                        </h5>
                    </div>
                    <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
                        <div class="card-body table-responsive">
                            <table class="table table-sm">
                                <tr>
                                    <th>Package Type</th>
                                    <td>{{$shipment_package->fit_express_product_details->PackageType}}</td>
                                </tr>
                                <tr>
                                    <th>Package Weight</th>
                                    <td>{{$shipment_package->fit_express_product_details->GrossWeight}}</td>
                                </tr>
                                <tr>
                                    <th>Description of goods</th>
                                    <td>{{ucfirst($shipment_package->GoodDescription)}}</td>
                                </tr>
                                <tr>
                                    <th>Length</th>
                                    <td>{{$shipment_package->fit_express_product_details->Length}} CM</td>
                                </tr>
                                <tr>
                                    <th>Width</th>
                                    <td>{{$shipment_package->fit_express_product_details->Width}} CM</td>
                                </tr>
                                <tr>
                                    <th>Height</th>
                                    <td>{{$shipment_package->fit_express_product_details->Height}} CM</td>
                                </tr>
                                <tr>
                                    <th>Declared Value For Carriage</th>
                                    <td>{{ $shipment_package->TotalDeclaredValueCurr }} {{$shipment_package->TotalDeclaredValue}}</td>
                                </tr>
                                <tr>
                                    <th>Volumetric Weight</th>
                                    <td>{{$shipment_package->fit_express_product_details->VolumeWeight}}</td>
                                </tr>
                                <tr>
                                    <th>Chargeable Weight</th>
                                    <td>{{$shipment_package->fit_express_product_details->ChgWeight}}</td>
                                </tr>
                                <tr>
                                    <th>Reference #1</th>
                                    <td>{{ucfirst($shipment_package->ShipmentReferenceNo1)}}</td>
                                </tr>
                                <tr>
                                    <th>Reference #2</th>
                                    <td>{{ucfirst($shipment_package->ShipmentReferenceNo2)}}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{--<div class="row justify-content-center">
        <div class="col-md-8">
            <div id="accordion">
                <div class="card">
                    <div class="card-header" id="headingOne">
                        <h5 class="mb-0">
                            <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne"
                                aria-expanded="true" aria-controls="collapseOne">
                                Ship From Details
                            </button>
                            <a href="/shipment" class="btn btn-primary btn-sm float-right"><i class="ti-angle-double-left"></i>
                                Back</a>
                        </h5>
                    </div>

                    <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                        <div class="card-body table-responsive">
                            <table class="table table-sm">
                                <tr>
                                    <th>Shiper's UPS Account No.</th>
                                    <td>{{$shipment_package->UPSShipmentNo ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Shipper's V.A.T. No.</th>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th>Full Name or Company Name</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->CompanyName ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Attention Name</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->ShipFromAttentionName ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Phone Number</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->ContactPhoneNo ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Postal Code</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->PinCode ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Country or Territory</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->Country ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Country Code</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->CountryCode ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>City</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->City ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Address Line 1</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->AddressLine1 ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Address Line 2</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->AddressLine2 ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Ship From Email</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->ContractEmailID ?? '-'}}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header" id="headingTwo">
                        <h5 class="mb-0">
                            <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo"
                                aria-expanded="false" aria-controls="collapseTwo">
                                Ship To Details
                            </button>
                        </h5>
                    </div>
                    <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                        <div class="card-body table-responsive">
                            <table class="table table-sm">
                                <tr>
                                    <th>Receivers's UPS Account No.</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->CountryCode ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Receiver's V.A.T. No.</th>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th>Full Name or Company Name</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->CompanyName ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Attention Name</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->ShipFromAttentionName ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Phone Number</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->ContactPhoneNo ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Postal Code</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->PinCode ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Country or Territory</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->Country ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Country Code</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->CountryCode ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>City</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->City ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Address Line 1</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->AddressLine1 ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Address Line 2</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->AddressLine2 ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Ship To Email</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->ContractEmailID ?? '-'}}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header" id="headingThree">
                        <h5 class="mb-0">
                            <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseThree"
                                aria-expanded="false" aria-controls="collapseThree">
                                Package Information
                            </button>
                        </h5>
                    </div>
                    <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
                        <div class="card-body table-responsive">
                            <table class="table table-sm">
                                <tr>
                                    <th>Package Type</th>
                                    <td>{{$shipment_package->fit_express_product_details->PackageType}}</td>
                                </tr>
                                <tr>
                                    <th>Package Weight</th>
                                    <td>{{$shipment_package->fit_express_product_details->GrossWeight}}</td>
                                </tr>
                                <tr>
                                    <th>Description of goods</th>
                                    <td>{{ucfirst($shipment_package->GoodDescription)}}</td>
                                </tr>
                                <tr>
                                    <th>Length</th>
                                    <td>{{$shipment_package->fit_express_product_details->Length}} CM</td>
                                </tr>
                                <tr>
                                    <th>Width</th>
                                    <td>{{$shipment_package->fit_express_product_details->Width}} CM</td>
                                </tr>
                                <tr>
                                    <th>Height</th>
                                    <td>{{$shipment_package->fit_express_product_details->Height}} CM</td>
                                </tr>
                                <tr>
                                    <th>Declared Value For Carriage</th>
                                    <td>{{ $shipment_package->TotalDeclaredValueCurr }} {{$shipment_package->TotalDeclaredValue}}</td>
                                </tr>
                                <tr>
                                    <th>Volumetric Weight</th>
                                    <td>{{$shipment_package->fit_express_product_details->VolumeWeight}}</td>
                                </tr>
                                <tr>
                                    <th>Chargeable Weight</th>
                                    <td>{{$shipment_package->fit_express_product_details->ChgWeight}}</td>
                                </tr>
                                <tr>
                                    <th>Reference #1</th>
                                    <td>{{ucfirst($shipment_package->ShipmentReferenceNo1)}}</td>
                                </tr>
                                <tr>
                                    <th>Reference #2</th>
                                    <td>{{ucfirst($shipment_package->ShipmentReferenceNo2)}}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
             <div class="text-center">
                <a href="/shipment" class="btn btn-md btn-primary m-1"> <i class="ti-angle-double-left"></i>
                    Back</a>
            </div>
        </div>
    </div> --}}
@endsection

@section('scripts')

@endsection
