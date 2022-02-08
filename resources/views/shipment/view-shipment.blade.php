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
    <div class="row">
        <div class="col-md-12">
            <a href="/shipment" class="btn btn-primary btn-sm float-right"><i
                    class="ti-angle-double-left"></i>
                Back</a>
        </div>
    </div>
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
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipFrom')->first()->VatNumber ?? '-'}}</td>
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

                        </h5>
                    </div>
                    <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                        <div class="card-body table-responsive">
                            <table class="table table-sm">
                                <tr>
                                    <th>Receivers's UPS Account No.</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->UPSShipmentNo ?? '-'}}</td>
                                </tr>
                                <tr>
                                    <th>Receiver's V.A.T. No.</th>
                                    <td>{{$shipment_package->fit_express_party_detail->where('PartyType', 'shipTo')->first()->VATNumber ?? '-'}}</td>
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
            <div class="col-md-6">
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
                                    <td>{{$product_details->PackageName}}</td>
                                </tr>
                                <tr>
                                    <th>Package Weight</th>
                                    <td>{{$product_details->GrossWeight}}  {{$product_details->UOMWeight}}</td>
                                </tr>
                                <tr>
                                    <th>Description of goods</th>
                                    <td>{{ucfirst($shipment_package->GoodDescription)}}</td>
                                </tr>
                                <tr>
                                    <th>Length</th>
                                    <td>{{$product_details->Length}}  {{$product_details->UOMDimensions}}</td>
                                </tr>
                                <tr>
                                    <th>Width</th>
                                    <td>{{$product_details->Width}} {{$product_details->UOMDimensions}}</td>
                                </tr>
                                <tr>
                                    <th>Height</th>
                                    <td>{{$product_details->Height}}  {{$product_details->UOMDimensions}}</td>
                                </tr>
                                <tr>
                                    <th>Declared Value For Carriage</th>
                                    <td>{{ $shipment_package->TotalDeclaredValueCurr }} {{$shipment_package->TotalDeclaredValue}}</td>
                                </tr>
                                <tr>
                                    <th>Volumetric Weight</th>
                                    <td>{{$product_details->VolumeWeight}} {{$product_details->UOMWeight}}</td>
                                </tr>
                                <tr>
                                    <th>Chargeable Weight</th>
                                    <td>{{$product_details->ChgWeight}} {{$product_details->UOMWeight}}</td>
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
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header" id="headingFour">
                        <h5 class="mb-0">
                            <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFour"
                                    aria-expanded="false" aria-controls="collapseFour">
                                <h3>Payment Information</h3>
                            </button>
                        </h5>
                    </div>
                    <div id="collapseFour" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
                        <div class="card-body table-responsive">
                            <table class="table table-sm">
                                <tr>
                                    <th>Account No.</th>
                                    <td>{{$shipment_package->UPSShipmentNo}}</td>
                                </tr>
                                <tr>
                                    <th>Payment Terms</th>
                                    <td>{{$shipment_package->PaymentTerms}}</td>
                                </tr>
                                <tr>
                                    <th>Shipment Type</th>
                                    <td>{{$shipment_package->ProductType ?? "-"}}</td>
                                </tr>
                                <tr>
                                    <th>Chg. Weight</th>
                                    <td>{{(float)$product_details->ChgWeight}} CM</td>
                                </tr>
                                <tr>
                                    <th>Insurance</th>
                                    <td>{{$payment_details->INSAmt ?? ''}}</td>
                                </tr>
                                <tr>
                                    <th>Payment Method</th>
                                    <td>{{$payment_details->PaymentMode}}</td>
                                </tr>
                                <tr>
                                    <th>Transaction ID </th>
                                    <td>{{$payment_details->RefNo ?? ""}}</td>
                                </tr>
                                <tr>
                                    <th>Currency</th>
                                    <td>{{$payment_details->BillingCurrencyCode ?? ""}}</td>
                                </tr>
                                <tr>
                                    <th>Zone</th>
                                    <td>{{$payment_details->Zone ?? ""}}</td>
                                </tr>
                                <tr>
                                    <th>Freight</th>
                                    <td>{{$payment_details->BillingCurrencyCode}} {{$payment_details->FRTAmt ?? ""}}</td>
                                </tr>
                                <tr>
                                    <th>FSC</th>
                                    <td>{{$payment_details->BillingCurrencyCode}} {{$payment_details->FSCAmt ?? ""}}</td>
                                </tr>
                                <tr>
                                    <th>Insurance </th>
                                    <td>{{$payment_details->BillingCurrencyCode}} {{number_format($payment_details->INSQty , 2)?? "-"}}</td>
                                </tr>
                                <tr>
                                    <th>VAT</th>
                                    <td>{{$payment_details->BillingCurrencyCode}} {{number_format($payment_details->VAT , 2)?? "-"}}</td>
                                </tr>
                                <tr>
                                    <th>TOTAL AMOUNT PAYED</th>
                                    <td>{{$payment_details->BillingCurrencyCode}} {{number_format($payment_details->AmtPaid , 2)?? "-"}}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')

@endsection
