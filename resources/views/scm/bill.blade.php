@extends('layouts.app')

@section('title', 'SCM Dashboard')



@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="card card-body text-center">
                <a target="billTab" href="{{ URL::signedRoute('shipment.show', [$shipmentData[0]->Id]) }}"
                    class="h3">{{ $shipmentData[0]->UPSShipmentNo }}</a>
            </div>
            <div class="accordion mt-2" id="leftAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#packageInformation" aria-expanded="false" aria-controls="packageInformation">
                            PACKAGE INFORMATION
                        </button>
                    </h2>
                    <div id="packageInformation" class="accordion-collapse collapse show" data-bs-parent="#leftAccordion">
                        <div class="accordion-body">
                            <table class="table table-striped table-sm">
                                <tbody>
                                    <tr>
                                        <th>Total GrossWeight</th>
                                        <td>{{ number_format($shipmentData[0]->TotalGrossWeight, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Total VolumeWeight</th>
                                        <td>{{ number_format($shipmentData[0]->TotalVolumeWeight, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Total Volume</th>
                                        <td>{{ number_format($shipmentData[0]->TotalVolume, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Total ChgWeight</th>
                                        <td>{{ number_format($shipmentData[0]->TotalChgWeight, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Total Declared Value</th>
                                        <td>{{ $shipmentData[0]->TotalDeclaredValueCurr }}
                                            {{ number_format($shipmentData[0]->TotalDeclaredValue, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Insurance Required</th>
                                        <td><input type="checkbox" disabled
                                                {{ $shipmentData[0]->IsInsured == 1 ? 'checked' : '' }}>
                                            {{ $shipmentData[0]->IsInsured == 1 ? 'YES' : 'NO' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#origin"
                            aria-expanded="true" aria-controls="origin">
                            SHIPMENT MOVEMENT
                        </button>
                    </h2>
                    <div id="origin" class="accordion-collapse collapse" data-bs-parent="#leftAccordion">
                        <div class="accordion-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th></th>
                                    <th>Origin</th>
                                    <th>Destination</th>
                                </tr>
                                <tr>
                                    <th>Country</th>
                                    <td>{{ $shipmentData[1]->Country }}</td>
                                    <td>{{ $shipmentData[2]->Country }}</td>
                                </tr>
                                <tr>
                                    <th>City</th>
                                    <td>{{ $shipmentData[1]->City }}</td>
                                    <td>{{ $shipmentData[2]->City }}</td>
                                </tr>
                                <tr>
                                    <th>State/Province</th>
                                    <td>{{ $shipmentData[1]->Province }}</td>
                                    <td>{{ $shipmentData[2]->Province }}</td>
                                </tr>
                                <tr>
                                    <th>Postal/Zipcode</th>
                                    <td>{{ $shipmentData[1]->PinCode }}</td>
                                    <td>{{ $shipmentData[2]->PinCode }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#service-provider" aria-expanded="false" aria-controls="service-provider">
                            SERVICE PROVIDER
                        </button>
                    </h2>
                    <div id="service-provider" class="accordion-collapse collapse" data-bs-parent="#leftAccordion">
                        <div class="accordion-body table-responsive">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Service Name</th>
                                    <td>{{ $shipmentData[0]->ServiceProviderCode }}</td>
                                </tr>
                                <tr>
                                    <th>Service Type</th>
                                    <td>{{ $shipmentData[0]->ServiceLevel ?? 'Economy' }}</td>
                                </tr>
                                <tr>
                                    <th>Freight Type</th>
                                    <td>{{ $shipmentData[0]->PaymentTermsName ?? 'Prepaid' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#intergration-report" aria-expanded="false" aria-controls="intergration-report">
                            INTEGRATION REPORT
                        </button>
                    </h2>
                    <div id="intergration-report" class="accordion-collapse collapse" data-bs-parent="#leftAccordion">
                        <div class="accordion-body table-responsive">
                            <table class="table table-bordered">
                                <tr>
                                    <th>SHIPMENT</th>
                                    <td>{{ $shipmentData[3]->FileRespondReceived ?? 'Not Integrated' }}</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th>CHARGES</th>
                                    <td>
                                        @if (str_contains($shipmentData[3]->AddChargeRespond ?? '', 'Successfully') ||
                                                str_contains($shipmentData[3]->AddChargeRespond ?? '', 'Sucessfully') ||
                                                str_contains($shipmentData[3]->AddChargeRespond ?? '', 'Success') ||
                                                ($shipmentData[3]->Status ?? '') == 'Completed')
                                            Success
                                        @else
                                            {{ $shipmentData[3]->AddChargeRespond == null ? 'Not Integrated' : 'Failed' }}
                                        @endif
                                    </td>
                                    <td>
                                        @if (str_contains($shipmentData[3]->FileRespondReceived ?? '', 'Success') ||
                                                str_contains($shipmentData[3]->FileRespondReceived ?? '', 'Sucessfully'))
                                            @if (
                                                !(str_contains($shipmentData[3]->AddChargeRespond ?? '', 'Successfully') ||
                                                    str_contains($shipmentData[3]->AddChargeRespond ?? '', 'Sucessfully') ||
                                                    str_contains($shipmentData[3]->AddChargeRespond ?? '', 'Success') ||
                                                    ($shipmentData[3]->Status ?? '') == 'Completed'
                                                ))
                                                <a href="#" id="errors" code="{{ $shipmentData[3]->Id }}"
                                                    criteria="AddChargeRespond" data-toggle="tooltip" title="View">
                                                    <span class="text-danger">Fail</span>
                                                    <i class="mdi mdi-eye"></i>
                                                </a>
                                                <small>
                                                    <a
                                                        href="{{ URL::signedRoute('push-charges', [$shipmentData[0]->Id]) }}">
                                                        <i class="fa fa-refresh" aria-hidden="true" data-toggle="tooltip"
                                                            title="Re-Trigger"></i>
                                                    </a>
                                                </small>
                                            @endif
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th>DOCUMENTS</th>
                                    <td>
                                        @if (
                                            !(str_contains($shipmentData[3]->DocumentRespond, 'Sucessfully') ||
                                                str_contains($shipmentData[3]->DocumentRespond, 'Success')
                                            ))
                                            {{ $shipmentData[3]->DocumentRespond == null ? 'Not Integrated' : 'Failed' }}
                                        @else
                                            Success
                                        @endif
                                    </td>
                                    <td>
                                        @if (str_contains($shipmentData[3]->AddChargeRespond, 'Sucessfully') ||
                                                str_contains($shipmentData[3]->AddChargeRespond, 'Success'))
                                            @if (
                                                !(str_contains($shipmentData[3]->DocumentRespond, 'Sucessfully') ||
                                                    str_contains($shipmentData[3]->DocumentRespond, 'Success')
                                                ))
                                                <a href="#" id="errors" code="{{ $shipmentData[3]->Id }}"
                                                    criteria="DocumentRespond" data-toggle="tooltip" title="View">
                                                    <span class="text-danger">Fail</span>
                                                    <i class="mdi mdi-eye"></i>
                                                </a>
                                                <small>
                                                    <a
                                                        href="{{ URL::signedRoute('push-documents', [$shipmentData[0]->Id]) }}">
                                                        <i class="fa fa-refresh" aria-hidden="true" data-toggle="tooltip"
                                                            title="Re-Trigger"></i>
                                                    </a>
                                                </small>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card card-body">
                <div class="accordion accordion-flush" id="accordionExample">
                    {{-- Billing Header --}}
                    <div class="accordion-item position-relative">
                        <h2 class="accordion-header d-flex justify-content-between align-items-center">
                            <button class="accordion-button collapsed rounded" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                BILLING HEADER
                            </button>
                        </h2>

                        <div id="collapseThree" class="accordion-collapse collapse show"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body table-responsive">

                                <!-- Button aligned to the right -->
                                @if (!str_contains($shipmentData[3]->FileRespondReceived, 'Success'))
                                    <div class="d-flex justify-content-end mb-2">
                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                            id="editBillPartyBtn">
                                            Edit
                                        </button>
                                    </div>
                                @endif

                                <table class="table table-striped table-sm align-middle">
                                    <tbody>
                                        <tr>
                                            <th>Client Name</th>
                                            <td>{{ $shipmentData[1]->CompanyName }}</td>
                                            <th>Code</th>
                                            <td>{{ $shipmentData[1]->UPSCode }}</td>
                                        </tr>
                                        <tr>
                                            <th>Bill Party</th>
                                            <td>
                                                <span id="billPartyDisplay">{{ $shipmentData[0]->BillTo }}</span>
                                                <input type="text" id="billingHeaderBillParty"
                                                    class="form-control form-control-sm d-none mt-1"
                                                    value="{{ $shipmentData[0]->BillTo }}">
                                                <input type="hidden" id="billingHeaderBillPartyCode"
                                                    value="{{ $shipmentData[0]->BillToPartyCode }}">
                                            </td>
                                            <th>Code</th>
                                            <td id="billPartyCodeDisplay">{{ $shipmentData[0]->BillToPartyCode }}</td>
                                        </tr>
                                        <tr>
                                            <th>Shipper</th>
                                            <td>{{ $shipmentData[1]->CompanyName }}</td>
                                            <th>Consignee</th>
                                            <td>{{ $shipmentData[2]->CompanyName }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>



                    <!-- Revenue Accordion -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold position-relative" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                aria-controls="collapseTwo">
                                REVENUE
                                <span class="position-absolute end-0 me-3 badge bg-light text-dark fs-6"
                                    id="revenueTotal">
                                    {{ number_format($revenue_total, 2) }}
                                </span>
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <div class="d-flex justify-content-end mb-2">
                                    <button
                                        class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1 rounded-pill px-3 py-1 toggle-columns"
                                        data-table="revenueTable" style="font-weight: 500;" aria-expanded="false"
                                        aria-controls="revenueTable">
                                        <span class="toggle-label">Show More</span>
                                        <i class="mdi mdi-chevron-down"></i>
                                    </button>
                                </div>
                                <div class="table-responsive">
                                    <table class="table custom-table table-hover table-sm align-middle" id="revenueTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Charge Name</th>
                                                <th>Bill to Party</th>
                                                <th>Description</th>
                                                <th class="optional-column text-end">Quantity</th>
                                                <th class="optional-column">Based On</th>
                                                <th class="optional-column">UOM</th>
                                                <th class="optional-column text-end">Rate</th>
                                                <th>Currency</th>
                                                <th class="text-end">Amount</th>
                                                <th class="text-end">Base Amount</th>
                                                <th class="text-center" style="width: 100px; min-width: 100px;">Actions
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($revenue as $item)
                                                @php
                                                    // Normalize BasedOnCode and BasedOnUOM
                                                    if ($item->IsManual ?? false) {
                                                        $basedOnCode = $item->BasedOnCode ?? 'Unknown';
                                                        $basedOnUOM = $item->BasedOnUOM ?? 'Unknown';
                                                    } else {
                                                        $basedOnCode =
                                                            $item->BasedOnId === 'C2D05D30-2375-4B86-976E-E5A5845CD70F'
                                                                ? 'Chargeable'
                                                                : ($item->BasedOnId ===
                                                                'F84684EC-8FFA-47D3-A61D-78F783103F54'
                                                                    ? 'Fixed'
                                                                    : 'Unknown');
                                                        $basedOnUOM = $basedOnCode === 'Chargeable' ? 'KGS' : '';
                                                    }
                                                    $chgCurr =
                                                        $item->EstChargeCurrencyId ===
                                                        '28F69677-E4F1-44A2-89E4-E8698433750E'
                                                            ? 'KES'
                                                            : $item->ChgCurr ?? 'USD';
                                                    $amtInBaseCurr = $item->BaseAmount ?? ($item->AmtInBaseCurr ?? 0);
                                                    // Normalize data-charge fields
                                                    $item->ChgCurr = $chgCurr;
                                                    $item->AmtInBaseCurr = $amtInBaseCurr;
                                                    $item->ChargeName =
                                                        $item->ChargeName ?? ($item->ChargeCode ?? 'Unknown');
                                                    $item->BasedOnCode = $basedOnCode;
                                                    $item->BasedOnUOM = $basedOnUOM;
                                                    $item->BaseExchRate = $item->BaseExchRate ?? 1;
                                                    $item->EstChargeRate = $item->EstChargeRate ?? 0;
                                                    $item->EstChargeAmount = $item->EstChargeAmount ?? 0;
                                                    $item->Quantity = $item->Quantity ?? 0;
                                                    $item->Remarks = $item->Remarks ?? '';
                                                    $item->PartyName = $item->PartyName ?? '';
                                                    $item->PartyCode = $item->PartyCode ?? '';
                                                    $item->IsManual = $item->IsManual ?? false;
                                                    $item->IsReimbursed = $item->IsReimbursed ?? false;
                                                    $item->IsAccrued = $item->IsAccrued ?? false;
                                                    // Use ChargeCodeId for auto charges, Id for manual
                                                    $item->ChargeCodeId = $item->ChargeCodeId ?? '';
                                                    $item->Id = $item->IsManual
                                                        ? $item->Id ?? ''
                                                        : $item->ChargeCodeId ?? '';
                                                @endphp
                                                <tr data-charge='@json($item)' data-type="Revenue"
                                                    data-charge-id="{{ $item->Id }}"
                                                    data-is-secondary="{{ $item->IsReimbursed || $item->IsAccrued ? 'true' : 'false' }}">
                                                    <td class="align-middle">
                                                        {{ $item->ChargeName }} @if (!$item->IsManual)
                                                            (Auto)
                                                        @endif
                                                    </td>
                                                    <td class="align-middle bill-to-party"
                                                        data-party-code="{{ $item->PartyCode }}">
                                                        {{ $item->PartyName }}
                                                    </td>
                                                    <td class="align-middle">{{ $item->Remarks }}</td>
                                                    <td class="optional-column text-end align-middle">
                                                        {{ number_format($item->Quantity, 2) }}</td>
                                                    <td class="optional-column align-middle">{{ $basedOnCode }}</td>
                                                    <td class="optional-column align-middle">{{ $basedOnUOM }}</td>
                                                    <td class="optional-column text-end align-middle">
                                                        {{ number_format($item->EstChargeRate, 2) }}</td>
                                                    <td class="align-middle">{{ $chgCurr }}</td>
                                                    <td class="text-end align-middle">
                                                        {{ number_format($item->EstChargeAmount, 2) }}</td>
                                                    <td class="text-end align-middle">
                                                        {{ number_format($amtInBaseCurr, 2) }}</td>
                                                    <td class="text-center align-middle">
                                                        <div class="btn-group btn-group-sm" role="group">
                                                            @if (!str_contains($shipmentData[3]->FileRespondReceived, 'Success'))
                                                                <button class="btn btn-outline-primary edit-charge"
                                                                    title="Edit"
                                                                    data-edit-mode="{{ $item->IsManual ? 'full' : 'bill-to-party' }}">
                                                                    <i class="mdi mdi-pencil"></i>
                                                                </button>
                                                            @endif

                                                            @if (!str_contains($shipmentData[3]->FileRespondReceived, 'Success'))
                                                                <button class="btn btn-outline-danger delete-charge"
                                                                    title="Delete">
                                                                    <i class="mdi mdi-trash-can"></i>
                                                                </button>
                                                            @endif
                                                        </div>
                                                    </td>

                                                </tr>
                                            @endforeach
                                            <tr class="table-active fw-bold">
                                                <td class="text-uppercase">Total Revenue</td>
                                                <td colspan="8"></td>
                                                <td class="text-end fs-5" id="revenueTotalFooter">
                                                    {{ number_format($revenue_total, 2) }}</td>
                                                <td></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cost Accordion -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold position-relative" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true"
                                aria-controls="collapseOne">
                                COST
                                <span class="position-absolute end-0 me-3 badge bg-light text-dark fs-6" id="costTotal">
                                    {{ number_format($cost_total, 2) }}
                                </span>
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <div class="d-flex justify-content-end mb-2">
                                    <button
                                        class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1 rounded-pill px-3 py-1 toggle-columns"
                                        data-table="costTable" style="font-weight: 500;" aria-expanded="false"
                                        aria-controls="costTable">
                                        <span class="toggle-label">Show More</span>
                                        <i class="mdi mdi-chevron-down"></i>
                                    </button>
                                </div>
                                <div class="table-responsive">
                                    <table class="table custom-table table-hover table-sm align-middle" id="costTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Charge Name</th>
                                                <th>Bill to Party</th>
                                                <th>Description</th>
                                                <th class="optional-column text-end">Quantity</th>
                                                <th class="optional-column">Based On</th>
                                                <th class="optional-column">UOM</th>
                                                <th class="optional-column text-end">Rate</th>
                                                <th>Currency</th>
                                                <th class="text-end">Amount</th>
                                                <th class="text-end">Base Amount</th>
                                                <th class="text-center" style="width: 100px; min-width: 100px;">Actions
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($cost as $item)
                                                @php
                                                    // Normalize BasedOnCode and BasedOnUOM
                                                    if ($item->IsManual ?? false) {
                                                        $basedOnCode = $item->BasedOnCode ?? 'Unknown';
                                                        $basedOnUOM = $item->BasedOnUOM ?? 'Unknown';
                                                    } else {
                                                        $basedOnCode =
                                                            $item->BasedOnId === 'C2D05D30-2375-4B86-976E-E5A5845CD70F'
                                                                ? 'Chargeable'
                                                                : ($item->BasedOnId ===
                                                                'F84684EC-8FFA-47D3-A61D-78F783103F54'
                                                                    ? 'Fixed'
                                                                    : 'Unknown');
                                                        $basedOnUOM = $basedOnCode === 'Chargeable' ? 'KGS' : '';
                                                    }
                                                    $chgCurr =
                                                        $item->EstChargeCurrencyId ===
                                                        '28F69677-E4F1-44A2-89E4-E8698433750E'
                                                            ? 'KES'
                                                            : $item->ChgCurr ?? 'USD';
                                                    $amtInBaseCurr = $item->BaseAmount ?? ($item->AmtInBaseCurr ?? 0);
                                                    // Normalize data-charge fields
                                                    $item->ChgCurr = $chgCurr;
                                                    $item->AmtInBaseCurr = $amtInBaseCurr;
                                                    $item->ChargeName =
                                                        $item->ChargeName ?? ($item->ChargeCode ?? 'Unknown');
                                                    $item->BasedOnCode = $basedOnCode;
                                                    $item->BasedOnUOM = $basedOnUOM;
                                                    $item->BaseExchRate = $item->BaseExchRate ?? 1;
                                                    $item->EstChargeRate = $item->EstChargeRate ?? 0;
                                                    $item->EstChargeAmount = $item->EstChargeAmount ?? 0;
                                                    $item->Quantity = $item->Quantity ?? 0;
                                                    $item->Remarks = $item->Remarks ?? '';
                                                    $item->PartyName = $item->PartyName ?? '';
                                                    $item->PartyCode = $item->PartyCode ?? '';
                                                    $item->IsManual = $item->IsManual ?? false;
                                                    $item->IsReimbursed = $item->IsReimbursed ?? false;
                                                    $item->IsAccrued = $item->IsAccrued ?? false;
                                                    // Use ChargeCodeId for auto charges, Id for manual
                                                    $item->ChargeCodeId = $item->ChargeCodeId ?? '';
                                                    $item->Id = $item->IsManual
                                                        ? $item->Id ?? ''
                                                        : $item->ChargeCodeId ?? '';
                                                @endphp
                                                <tr data-charge='@json($item)' data-type="Cost"
                                                    data-charge-id="{{ $item->Id }}"
                                                    data-is-secondary="{{ $item->IsReimbursed || $item->IsAccrued ? 'true' : 'false' }}">
                                                    <td class="align-middle">
                                                        {{ $item->ChargeName }} @if (!$item->IsManual)
                                                            (Auto)
                                                        @endif
                                                    </td>
                                                    <td class="align-middle bill-to-party"
                                                        data-party-code="{{ $item->PartyCode }}">
                                                        {{ $item->PartyName }}
                                                    </td>
                                                    <td class="align-middle">{{ $item->Remarks }}</td>
                                                    <td class="optional-column text-end align-middle">
                                                        {{ number_format($item->Quantity, 2) }}</td>
                                                    <td class="optional-column align-middle">{{ $basedOnCode }}</td>
                                                    <td class="optional-column align-middle">{{ $basedOnUOM }}</td>
                                                    <td class="optional-column text-end align-middle">
                                                        {{ number_format($item->EstChargeRate, 2) }}</td>
                                                    <td class="align-middle">{{ $chgCurr }}</td>
                                                    <td class="text-end align-middle">
                                                        {{ number_format($item->EstChargeAmount, 2) }}</td>
                                                    <td class="text-end align-middle">
                                                        {{ number_format($amtInBaseCurr, 2) }}</td>
                                                    <td class="text-center align-middle">
                                                        <div class="btn-group btn-group-sm" role="group">
                                                            @if (!str_contains($shipmentData[3]->FileRespondReceived, 'Success'))
                                                                <button class="btn btn-outline-primary edit-charge"
                                                                    title="Edit"
                                                                    data-edit-mode="{{ $item->IsManual ? 'full' : 'bill-to-party' }}">
                                                                    <i class="mdi mdi-pencil"></i>
                                                                </button>
                                                            @endif
                                                            @if (!str_contains($shipmentData[3]->FileRespondReceived, 'Success'))
                                                                <button class="btn btn-outline-danger delete-charge"
                                                                    title="Delete">
                                                                    <i class="mdi mdi-trash-can"></i>
                                                                </button>
                                                            @endif
                                                        </div>
                                                    </td>

                                                </tr>
                                            @endforeach
                                            <tr class="table-active fw-bold">
                                                <td class="text-uppercase">Total Cost</td>
                                                <td colspan="8"></td>
                                                <td class="text-end fs-5" id="costTotalFooter">
                                                    {{ number_format($cost_total, 2) }}</td>
                                                <td></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <br>
                    <div class="row">
                        <div class="col-md-6">

                            @if (!str_contains($shipmentData[3]->FileRespondReceived, 'Success'))
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#addChargesModal">
                                    Add Charges <i class="mdi mdi-plus"></i>
                                </button>
                            @endif

                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm table-striped w-100">
                                @php
                                    $return = $revenue_total - $cost_total;
                                @endphp
                                <tr class="fs-4 border bg-white">
                                    <th>
                                        {!! $return > 0
                                            ? '<span class="text-bold" style="color: green">PROFIT</span>'
                                            : '<span class="text-bold" style="color:red">LOSS</span>' !!}
                                    </th>
                                    <td class="fs-4 text-end">
                                        {!! $return > 0
                                            ? '<span class="text-bold" style="color: green">' .
                                                abs((float) number_format(($return / ($cost_total <= 0 ? 1 : $cost_total)) * 100, 2)) .
                                                '%</span>'
                                            : '<span class="text-bold" style="color: red">' .
                                                abs((float) number_format(($return / ($cost_total <= 0 ? 1 : $cost_total)) * 100, 2)) .
                                                '%</span>' !!}
                                    </td>
                                    <td class="fs-4 text-end pe-4">
                                        {!! $return > 0
                                            ? '<span class="text-bold" style="color: green">' . $return . '</span>'
                                            : '<span class="text-bold" style="color: red">' . $return . '</span>' !!}
                                    </td>
                                </tr>
                                <tr>
                                    <th></th>
                                    <td class="d-none" id="progress">
                                        <img src="{{ asset('images/progress.gif') }}" alt="">
                                    </td>
                                    <td class="text-end" id="buttonsTD">
                                        <input type="hidden" id="billId" value="{{ $shipmentData[0]->Id }}">
                                        <button class="btn btn-info btn-sm" id="buttonId">
                                            Show All <i class="mdi mdi-eye"></i>
                                        </button>

                                        {{-- Save Charges button --}}
                                        <button class="btn btn-warning btn-sm" id="saveAllCharges">
                                            Save Charges <i class="mdi mdi-content-save"></i>
                                        </button>


                                        {{-- @if (!str_contains($shipmentData[3]->FileRespondReceived, 'Success')) --}}

                                        <button class="btn btn-outline-success btn-sm" id="bill">
                                            {{ $shipmentData[3] ? (str_contains($shipmentData[3]->FileRespondReceived, 'Success') ? 'Retrigger' : 'Submit') : 'Submit' }}
                                            <i class="mdi mdi-check-all"></i>
                                        </button>
                                        {{-- @endif --}}
                                    </td>
                                    <small id="bill-hint" class="text-muted d-block mt-1">
                                        Please save charges first before submitting.
                                    </small>
                                    <br>
                                </tr>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" tabindex="-1" id="errorModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Errors</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="errorValue"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="mdi mdi-close-circle-outline"></i> Close
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Add Charges Modal --}}

        <div class="modal fade" id="addChargesModal" tabindex="-1" aria-labelledby="addChargesModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title" id="addChargesModalLabel">Add Manual Charges</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="addChargesForm">
                            <input type="hidden" id="chargeId" name="ChargeID" />
                            <!-- Top Row: Revenue/Cost + Base Currency -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="chargeType" id="revenue"
                                            value="revenue" checked>
                                        <label class="form-check-label" for="revenue">Revenue</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="chargeType" id="cost"
                                            value="cost">
                                        <label class="form-check-label" for="cost">Cost</label>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <p class="text-muted mb-0">Base Currency: <strong>KES</strong></p>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Left Column -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="chargeCode" class="form-label"><span class="text-danger">*</span>
                                            Charge Code</label>
                                        <input type="text" class="form-control" id="chargeCode" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="billToParty" class="form-label"><span class="text-danger">*</span>
                                            Bill to Party</label>
                                        <input type="text" class="form-control" id="billToParty" required>
                                        <input type="hidden" class="form-control" id="billToPartyCode"
                                            name="PartyCode" />
                                    </div>
                                    <div class="mb-3">
                                        <label for="basedOn" class="form-label"><span class="text-danger">*</span> Based
                                            On</label>
                                        <select class="form-select" id="basedOn" required>
                                            <option value="">Select</option>
                                        </select>
                                    </div>

                                    <!-- Quantity only -->
                                    <div class="mb-3">
                                        <label for="quantity" class="form-label">Quantity</label>
                                        <input type="number" class="form-control" id="quantity" step="0.01">
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <label for="rate" class="form-label">Rate</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" id="rate"
                                                    step="0.01">
                                                <select class="form-select" id="rateCurrency">
                                                    <option value="">Select</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <label for="amount" class="form-label">Amount</label>
                                            <input type="number" class="form-control" id="amount" step="0.01"
                                                value="0.00" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <label for="exchangeRate" class="form-label"><span
                                                    class="text-danger">*</span> Exchange Rate</label>
                                            <input type="number" class="form-control" id="exchangeRate" readonly>
                                        </div>
                                        <div class="col-6">
                                            <label for="amountInBaseCurrency" class="form-label text-nowrap">Amount in
                                                Base Currency <span class="text-muted">(KES)</span></label>
                                            <input type="number" class="form-control" id="amountInBaseCurrency"
                                                step="0.01" value="0.00" readonly>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Column -->
                                <div class="col-md-6">
                                    <!-- Remark moved here -->
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <input type="text" class="form-control" id="description" readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label for="taxApplicable" class="form-label">Tax Applicable</label>
                                        <input type="number" class="form-control" id="taxApplicable" step="0.01"
                                            readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="basedOn2" class="form-label"><span class="text-danger">*</span> Based
                                            On UOM</label>
                                        <select class="form-select" id="basedOn2" required>
                                            <option value="">Select</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="remark" class="form-label">Remark</label>
                                        <input type="text" class="form-control" id="remark">
                                    </div>

                                    <!-- Checkboxes -->
                                    <div class="mb-3">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" id="isReimbursed"
                                                name="isReimbursed">
                                            <label class="form-check-label fw-semibold" for="isReimbursed">
                                                Is Reimbursed <small class="text-muted">(Adds to Revenue)</small>
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="isAccrued"
                                                name="isAccrued">
                                            <label class="form-check-label fw-semibold" for="isAccrued">
                                                Is Accrued <small class="text-muted">(Adds to Cost)</small>
                                            </label>
                                        </div>

                                        <div class="mb-3" id="secondaryBillToPartyContainer">
                                            <label for="secondaryBillToParty" class="form-label"><span
                                                    class="text-danger">*</span> Secondary Bill To Party</label>
                                            <input type="text" class="form-control" id="secondaryBillToParty"
                                                placeholder="Select Secondary Party">
                                            <input type="hidden" id="secondaryBillToPartyCode">
                                        </div>


                                    </div>


                                </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" id="saveCharges">Save</button>
                        <button type="button" class="btn btn-primary" id="saveAndAddMore">Save & Add More</button>
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>


    </div>

@endsection

@section('styles')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://code.jquery.com/ui/1.13.2/themes/smoothness/jquery-ui.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/billing/styles.css') }}">

    <style>
        input.form-control:focus,
        select.form-select:focus {
            border: 2px solid #4472c4;
            /* Green on focus */
            outline: none;
            box-shadow: 0 0 0 3px rgb(207, 226, 255);
            /* Green glow */
        }

        input.form-control,
        select.form-select,
        textarea.form-control {
            border-width: 2px;
        }


        /* Styling for improved table readability */
        .custom-table {
            border-collapse: separate;
            border-spacing: 0;
            background-color: #fff;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            overflow: hidden;
        }

        .custom-table thead th {
            background-color: #f8f9fa;
            font-weight: 600;
            padding: 0.75rem;
            border-bottom: 1px solid #dee2e6;
            vertical-align: middle;
        }

        .custom-table tbody td {
            padding: 0.65rem 0.75rem;
            border-top: 1px solid #dee2e6;
            vertical-align: middle;
            white-space: nowrap;
        }

        .custom-table tbody tr:nth-child(even) {
            background-color: #fdfdfd;
        }

        .custom-table tbody tr.table-active {
            background-color: #e9ecef !important;
        }

        .custom-table td.text-end,
        .custom-table th.text-end {
            text-align: right;
        }

        .custom-table td.text-center,
        .custom-table th.text-center {
            text-align: center;
        }

        /* Button spacing in actions */
        .custom-table .btn-group .btn {
            padding: 0.25rem 0.5rem;
        }

        /* Badge spacing inside accordion header */
        .accordion-button .badge {
            margin-left: auto;
        }

        /* Accordion tweaks for tighter spacing */
        .accordion-button {
            padding: 0.75rem 1rem;
            font-size: 1rem;
        }

        /* Hide optional columns by default */
        .optional-column {
            display: none;
        }

        /* Show optional columns when toggled */
        .show-optional .optional-column {
            display: table-cell;
        }

        /* Sticky Actions column */
        #revenueTable th:nth-child(11),
        #costTable th:nth-child(11),
        #revenueTable td:nth-child(11),
        #costTable td:nth-child(11) {
            position: sticky;
            right: 0;
            background-color: #fff;
            /* Adjust if custom-table has a different background */
            z-index: 1;
            min-width: 100px;
            width: 100px;
        }

        /* Ensure table-responsive works */
        .table-responsive {
            overflow-x: auto;
        }

        /* Compact columns */
        #revenueTable th,
        #revenueTable td,
        #costTable th,
        #costTable td {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>



@endsection


@section('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>

    <script>
        window.App = {
            SysCountryCode: '{{ Session::get('SysCountryCode', 'UPS') }}',
            CountryId: '{{ Session::get('CountryId', '') }}',
            revenue: @json($revenue ?? []),
            cost: @json($cost ?? []),
            shipmentId: '{{ $shipmentData[0]->Id ?? '' }}',
            authUser: {
                userId: '{{ auth()->check() && auth()->user()->userProfile ? auth()->user()->userProfile->Id : '' }}'
            }
        };
        console.log('window.App:', window.App);
        console.log('Laravel Auth Check:',
            '{{ auth()->check() && auth()->user()->userProfile ? 'Authenticated: UserID=' . auth()->user()->userProfile->Id : 'Not authenticated or no userProfile' }}'
        );
    </script>

    <script src="{{ asset('js/billing/scm-dashboard.js') }}"></script>

    <script>
        $(document).ready(function() {
            let currencyMap = {};

            if (typeof $ === 'undefined') {
                console.error('jQuery is not loaded');
                alert('jQuery is not loaded. Please check the script includes.');
                return;
            }

            // Verify jQuery UI is loaded
            if (typeof $.fn.autocomplete === 'undefined') {
                console.error('jQuery UI Autocomplete is not loaded.');
                Swal.fire({
                    title: 'Error',
                    text: 'Autocomplete functionality is unavailable. Check console for errors.',
                    icon: 'error',
                    confirmButtonText: 'Okay'
                });
                return;
            }

            // Set up CSRF token for AJAX requests
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Function to generate UUID
            function generateUUID() {
                return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function(c) {
                    var r = Math.random() * 16 | 0,
                        v = c === 'x' ? r : (r & 0x3 | 0x8);
                    return v.toString(16);
                }).toUpperCase();
            }

            // Fetch office map for Code-to-ID mapping
            let officeMap = null;
            $.ajax({
                url: 'https://fitexpressuat.freightintime.com/fetch-offices',
                method: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log('Fetch offices response:', data);
                    if (Array.isArray(data) && data.length > 0) {
                        officeMap = {};
                        data.forEach(office => {
                            officeMap[office.Code] = office.ID;
                        });
                        console.log('Office map loaded:', officeMap);
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: 'No offices found.',
                            icon: 'error',
                            confirmButtonText: 'Okay'
                        });
                    }
                },
                error: function(xhr) {
                    console.error('Fetch offices error:', xhr.responseJSON);
                    Swal.fire({
                        title: 'Error',
                        text: xhr.responseJSON?.error || 'Failed to fetch offices.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                }
            });

            // Define getOfficeId
            function getOfficeId() {
                const $selectedOption = $('#SysCountryCode option:selected');
                let officeCode = $selectedOption.length ? $selectedOption.val() :
                    '{{ Session::get('SysCountryCode', 'UPS') }}';
                let officeId = $selectedOption.length ? $selectedOption.attr('id') :
                    '{{ Session::get('CountryId', '') }}';

                if (officeMap && officeMap[officeCode]) {
                    officeId = officeMap[officeCode];
                }

                if (!officeId || !/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i.test(
                        officeId)) {
                    officeCode = 'UPS';
                    officeId = officeMap && officeMap['UPS'] ? officeMap['UPS'] :
                        '3392D0A1-6882-4060-8F3E-AB4400A46C57';
                    console.warn('Invalid or missing OfficeID, falling back to UPS:', officeId);
                }

                console.log('getOfficeId:', {
                    officeId,
                    officeCode
                });
                return {
                    officeId,
                    officeCode
                };
            }

            // Billing Header Bill Party Autocomplete
            $('#billingHeaderBillParty').autocomplete({
                source: function(request, response) {
                    const {
                        officeId,
                        officeCode
                    } = getOfficeId();
                    if (!officeId) {
                        Swal.fire({
                            title: 'Error',
                            text: 'No valid Office ID found for office code: ' + officeCode,
                            icon: 'error',
                            confirmButtonText: 'Okay'
                        });
                        response([]);
                        return;
                    }

                    $.ajax({
                        url: '/api/legalentities',
                        method: 'GET',
                        data: {
                            officeCode: officeCode,
                            chargeType: 'Revenue', // Adjust if needed
                            filter: request.term
                        },
                        dataType: 'json',
                        success: function(data) {
                            console.log('Legal Entities Response:', data);
                            if (Array.isArray(data) && data.length > 0) {
                                const mappedData = data.map(item => ({
                                    label: item.Code + ' - ' + item.Name,
                                    value: item.Name,
                                    code: item.Code
                                }));
                                // Store valid options for validation
                                $('#billingHeaderBillParty').data('validOptions',
                                    mappedData);
                                response(mappedData);
                            } else {
                                Swal.fire({
                                    title: 'No Results',
                                    text: 'No legal entities found for the given criteria.',
                                    icon: 'warning',
                                    confirmButtonText: 'Okay'
                                });
                                $('#billingHeaderBillParty').data('validOptions', []);
                                response([]);
                            }
                        },
                        error: function(xhr) {
                            console.error('Legal Entities API Error:', xhr.responseJSON);
                            Swal.fire({
                                title: 'Error',
                                text: xhr.responseJSON?.error ||
                                    'Failed to fetch legal entities.',
                                icon: 'error',
                                confirmButtonText: 'Okay'
                            });
                            $('#billingHeaderBillParty').data('validOptions', []);
                            response([]);
                        }
                    });
                },
                select: function(event, ui) {
                    $('#billingHeaderBillParty').val(ui.item.value);
                    $('#billingHeaderBillPartyCode').val(ui.item.code);
                    $('#billPartyDisplay').text(ui.item.value);
                    $('#billPartyCodeDisplay').text(ui.item.code);
                    // Mark the input as valid
                    $('#billingHeaderBillParty').data('isValid', true);
                    return false;
                },
                change: function(event, ui) {
                    const inputValue = $(this).val();
                    const validOptions = $(this).data('validOptions') || [];
                    const isValidSelection = ui.item || validOptions.some(option => option.value ===
                        inputValue);

                    if (!isValidSelection) {
                        // If the input doesn't match a valid option, clear all related fields
                        $(this).val('');
                        $('#billingHeaderBillPartyCode').val('');
                        $('#billPartyDisplay').text($('#billPartyDisplay').data('original-value') ||
                            '');
                        $('#billPartyCodeDisplay').text($('#billPartyCodeDisplay').data(
                            'original-code') || '');
                        $('#billingHeaderBillParty').data('isValid', false);
                        Swal.fire({
                            title: 'Invalid Selection',
                            text: 'Please select a Bill to Party from the dropdown.',
                            icon: 'warning',
                            confirmButtonText: 'Okay'
                        });
                    } else {
                        // If ui.item exists (i.e., selected from dropdown), update all fields
                        if (ui.item) {
                            $('#billingHeaderBillPartyCode').val(ui.item.code);
                            $('#billPartyDisplay').text(ui.item.value);
                            $('#billPartyCodeDisplay').text(ui.item.code);
                            $('#billingHeaderBillParty').data('isValid', true);
                        }
                    }
                },
                minLength: 1,
                delay: 300
            }).on('focus', function() {
                $(this).autocomplete('search', $(this).val());
            });


            // Toggle Edit/Save for Bill Party
            $('#editBillPartyBtn').on('click', function() {
                const $input = $('#billingHeaderBillParty');
                const $display = $('#billPartyDisplay');
                const $codeDisplay = $('#billPartyCodeDisplay');
                const isEditing = !$input.hasClass('d-none');

                if (isEditing) {
                    // Save mode: Save changes to FIT_ExpressShipmentInfo
                    const billParty = $input.val();
                    const billPartyCode = $('#billingHeaderBillPartyCode').val();
                    const {
                        officeId,
                        officeCode
                    } = getOfficeId();
                    const shipmentId = window.App.shipmentId;
                    const userId = window.App.authUser.userId;

                    if (!billParty || !billPartyCode || !officeId || !shipmentId || !userId) {
                        Swal.fire({
                            title: 'Error',
                            text: 'Missing required fields: Bill Party, Bill Party Code, Office, Shipment ID, or User ID.',
                            icon: 'error',
                            confirmButtonText: 'Okay'
                        });
                        return;
                    }

                    $.ajax({
                        url: '{{ route('api.saveShipmentInfo') }}',
                        method: 'POST',
                        data: {
                            billParty: billParty,
                            billPartyCode: billPartyCode,
                            officeCode: officeCode,
                            shipmentId: shipmentId,
                            userId: userId
                        },
                        dataType: 'json',
                        beforeSend: function() {
                            $('.overlay').show(); // Show loading overlay
                        },

                        success: function(response) {
                            if (response.status === 'Success') {
                                Swal.fire({
                                    title: 'Success',
                                    text: response.message ||
                                        'Billing information saved successfully!',
                                    icon: 'success',
                                    confirmButtonText: 'Okay'
                                }).then(() => {
                                    // Update display with saved values
                                    $display.text(billParty);
                                    $codeDisplay.text(billPartyCode);
                                    $display.data('original-value', billParty);
                                    $codeDisplay.data('original-code', billPartyCode);

                                    // Switch back to display mode
                                    $display.removeClass('d-none');
                                    $input.addClass('d-none');
                                    $('#editBillPartyBtn').text('Edit');

                                    // Update non-manual charges in UI and window.App
                                    updateNonManualCharges(billParty, billPartyCode);
                                });
                            } else {
                                Swal.fire({
                                    title: 'Error',
                                    text: response.message ||
                                        'Failed to save billing information.',
                                    icon: 'error',
                                    confirmButtonText: 'Okay'
                                });
                            }
                        },
                        error: function(xhr) {
                            console.error('Save Shipment Info Error:', xhr.responseJSON);
                            Swal.fire({
                                title: 'Error',
                                text: xhr.responseJSON?.error?.message ||
                                    'Failed to save billing information.',
                                icon: 'error',
                                confirmButtonText: 'Okay'
                            });
                        },
                        complete: function() {
                            $('.overlay').hide(); // Hide loading overlay
                        }
                    });
                } else {
                    // Edit mode: Store original values and show input
                    $display.data('original-value', $display.text());
                    $codeDisplay.data('original-code', $codeDisplay.text());

                    $input.val($display.text()).removeClass('d-none');
                    $display.addClass('d-none');
                    $('#editBillPartyBtn').text('Save');
                    $input.focus();
                }
            });


            // Function to update non-manual charges in UI and window.App arrays

            function updateNonManualCharges(billParty, billPartyCode) {
                console.log('updateNonManualCharges called at ' + new Date().toLocaleString('en-US', {
                    timeZone: 'Africa/Nairobi'
                }), {
                    billParty,
                    billPartyCode
                });
                console.log('Before update - window.App.revenue:', JSON.stringify(window.App.revenue, null, 2));

                // Update only revenue table UI and data attributes
                $('#revenueTable tbody tr').each(function() {
                    const chargeData = $(this).data('charge');
                    if (chargeData && !chargeData.IsManual) {
                        $(this).find('.bill-to-party')
                            .text(billParty)
                            .attr('data-party-code', billPartyCode);
                        chargeData.PartyName = billParty;
                        chargeData.PartyCode = billPartyCode;
                        $(this).data('charge', chargeData);
                        console.log(`Updated row in revenueTable:`, {
                            ChargeName: chargeData.ChargeName,
                            PartyName: chargeData.PartyName,
                            PartyCode: chargeData.PartyCode
                        });
                    }
                });

                // Update window.App.revenue only
                window.App.revenue = (window.App.revenue || []).map(item => {
                    if (!item.IsManual) {
                        console.log('Updating revenue charge:', {
                            ChargeName: item.ChargeName,
                            OldPartyCode: item.PartyCode,
                            NewPartyCode: billPartyCode
                        });
                        return {
                            ...item,
                            PartyName: billParty,
                            PartyCode: billPartyCode
                        };
                    }
                    return item;
                });

                console.log('After update - window.App.revenue:', JSON.stringify(window.App.revenue, null, 2));
                console.log('window.App.cost left unchanged:', JSON.stringify(window.App.cost, null, 2));
            }

            // Handle chargeType radio button toggle for is reimbursed/accrued
            $('input[name="chargeType"]').off('change').on('change', function() {
                const chargeType = $(this).val();

                // Show/hide the relevant checkbox containers
                if (chargeType === 'revenue') {
                    $('#isAccrued').closest('.form-check').show();
                    $('#isReimbursed').closest('.form-check').hide();
                } else if (chargeType === 'cost') {
                    $('#isAccrued').closest('.form-check').hide();
                    $('#isReimbursed').closest('.form-check').show();
                } else {
                    $('#isAccrued').closest('.form-check').hide();
                    $('#isReimbursed').closest('.form-check').hide();
                }
            });


            // Initialize autocompletes and dropdowns when modal is shown
            $(document).off('shown.bs.modal', '#addChargesModal').on('shown.bs.modal', '#addChargesModal',
            function() {
                console.log('addChargesModal shown event triggered');

                // Prevent multiple bindings by unbinding first
                $('#rateCurrency').off('change.rateCurrency');
                $('#basedOn').off('change.basedOn');

                // Ensure essential inputs exist
                if ($('#chargeCode').length === 0 || $('#billToParty').length === 0 || $('#rateCurrency')
                    .length === 0) {
                    console.error('Missing input(s):', {
                        chargeCode: $('#chargeCode').length,
                        billToParty: $('#billToParty').length,
                        rateCurrency: $('#rateCurrency').length
                    });
                    Swal.fire({
                        title: 'Error',
                        text: 'Required inputs (Charge Code, Bill to Party, or Rate Currency) not found.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }

                // Copy bill party details from billing header to modal only in add mode
                const isEditMode = $('#addChargesModal').data('edit-mode');
                if (!isEditMode) {
                    $('#billToParty').val($('#billingHeaderBillParty').val() || '');
                    $('#billToPartyCode').val($('#billingHeaderBillPartyCode').val() || '');
                }

                const isManual = $('#addChargesModal').data('is-manual');
                const chargeData = $('#addChargesModal').data('charge-data');

                // Set fields as read-only for both Add and Edit modes
                $('#description, #amount, #amountInBaseCurrency, #taxApplicable').prop('readonly', true);

                // Handle manual chargeCode population in edit mode
                if (isEditMode && isManual && $('#chargeCode').val() === '' && chargeData && chargeData
                    .ChargeCodeId) {
                    const chargeType = getChargeType();
                    if (!chargeType) return;

                    const {
                        officeCode
                    } = getOfficeId();
                    if (!officeCode) {
                        Swal.fire({
                            title: 'Error',
                            text: 'No valid Office Code found.',
                            icon: 'error'
                        });
                        return;
                    }

                    $.ajax({
                        url: '/api/chargecodes',
                        method: 'GET',
                        data: {
                            officeCode: officeCode,
                            chargeType: chargeType,
                            id: chargeData.ChargeCodeId
                        },
                        dataType: 'json',
                        success: function(data) {
                            console.log('Fetched Charge Codes for Edit:', data);
                            let item;
                            if (Array.isArray(data) && data.length > 0) {
                                item = data.find(item => item.Id === chargeData.ChargeCodeId);
                            } else if (data && data.Id === chargeData.ChargeCodeId) {
                                item = data;
                            }
                            if (item) {
                                $('#chargeCode').val(item.Code);
                                $('#description').val(item.Name).prop('readonly', true);
                                $('#taxApplicable').val(item.VAT ? parseFloat(item.VAT.split(
                                    '@')[1]) || 0 : 0).prop('readonly', true);
                                const currencyCode = item.Curr;
                                const currencyId = currencyMap[currencyCode];
                                if (currencyId && $('#rateCurrency option[value="' +
                                        currencyId + '"]').length > 0) {
                                    $('#rateCurrency').val(currencyId);
                                    $('#rateCurrency').trigger('change.rateCurrency', [true]);
                                }
                                console.log('Populated chargeCode from fetch:', item.Code);
                            } else {
                                Swal.fire({
                                    title: 'Warning',
                                    text: 'No matching charge code found.',
                                    icon: 'warning'
                                });
                            }
                        },
                        error: function(xhr) {
                            console.error('Charge Codes Fetch Error:', xhr.responseJSON);
                            Swal.fire({
                                title: 'Error',
                                text: 'Failed to fetch charge code details.',
                                icon: 'error'
                            });
                        }
                    });
                }

                // Handle default UOM for Chargeable in manual edit
                if (isEditMode && isManual && chargeData?.BasedOnCode === 'Chargeable' && !chargeData
                    ?.BasedOnUOM) {
                    $('#basedOn2').val('KGS');
                    console.log('Set default UOM to KGS for Chargeable');
                }

                // Helper to get chargeType
                function getChargeType() {
                    let chargeType = $('input[name="chargeType"]:checked').val();
                    if (!chargeType) {
                        Swal.fire({
                            title: 'Error',
                            text: 'Please select a charge type (Revenue or Cost).',
                            icon: 'error',
                            confirmButtonText: 'Okay'
                        });
                        return null;
                    }
                    return chargeType.charAt(0).toUpperCase() + chargeType.slice(1).toLowerCase();
                }

                // Trigger once on open
                $('input[name="chargeType"]:checked').trigger('change');

                // Debounce function to limit API calls
                function debounce(func, wait) {
                    let timeout;
                    return function executedFunction(...args) {
                        const later = () => {
                            clearTimeout(timeout);
                            func(...args);
                        };
                        clearTimeout(timeout);
                        timeout = setTimeout(later, wait);
                    };
                }

                // Populate Currency dropdown
                const populateCurrencyDropdown = debounce(function() {
                    const $dropdown = $('#rateCurrency');
                    if ($dropdown.data('populated') && isEditMode && $dropdown.find(
                            `option[value="${chargeData?.ChgCurr ? currencyMap[chargeData.ChgCurr] : ''}"]`
                            ).length > 0) {
                        console.log(
                            'Currency dropdown already populated, setting value from chargeData'
                            );
                        if (chargeData?.ChgCurr && currencyMap[chargeData.ChgCurr]) {
                            $dropdown.val(currencyMap[chargeData.ChgCurr]);
                            $dropdown.trigger('change.rateCurrency', [true]);
                        }
                        return;
                    }
                    $.ajax({
                        url: '/api/currencies',
                        method: 'GET',
                        data: {
                            officeId: getOfficeId().officeId
                        },
                        dataType: 'json',
                        success: function(data) {
                            console.log('Currency API Response:', data);
                            $dropdown.empty().append(
                            '<option value="">Select</option>');
                            if (Array.isArray(data) && data.length > 0) {
                                currencyMap = {};
                                data.forEach(currency => {
                                    currencyMap[currency.CurrencyCode] =
                                        currency.CurrencyID;
                                    $dropdown.append(
                                        `<option value="${currency.CurrencyID}" data-code="${currency.CurrencyCode}">${currency.CurrencyCode}</option>`
                                        );
                                });
                                console.log('Currency map updated:', currencyMap);
                                $dropdown.data('populated', true);
                                if (isEditMode && chargeData?.ChgCurr && currencyMap[
                                        chargeData.ChgCurr]) {
                                    $dropdown.val(currencyMap[chargeData.ChgCurr]);
                                    $dropdown.trigger('change.rateCurrency', [true]);
                                } else if (isEditMode) {
                                    console.warn('Currency not found for ChgCurr:',
                                        chargeData?.ChgCurr);
                                    $dropdown.val('');
                                }
                            } else {
                                Swal.fire({
                                    title: 'No Currencies Available',
                                    text: 'No currencies are available for the selected office. Defaulting to KES.',
                                    icon: 'warning',
                                    confirmButtonText: 'Okay'
                                });
                                $dropdown.append(
                                    '<option value="28F69677-E4F1-44A2-89E4-E8698433750E" data-code="KES">KES</option>'
                                    );
                                $dropdown.val('28F69677-E4F1-44A2-89E4-E8698433750E');
                                currencyMap['KES'] =
                                    '28F69677-E4F1-44A2-89E4-E8698433750E';
                                if (isEditMode && chargeData?.ChgCurr === 'KES') {
                                    $dropdown.val(
                                        '28F69677-E4F1-44A2-89E4-E8698433750E');
                                    $dropdown.trigger('change.rateCurrency', [true]);
                                }
                            }
                        },
                        error: function(xhr) {
                            console.error('Currency API Error:', xhr.responseJSON);
                            $dropdown.empty().append(
                            '<option value="">Select</option>');
                            if (isEditMode && chargeData?.ChgCurr) {
                                $dropdown.append(
                                    `<option value="${chargeData.ChgCurr}">${chargeData.ChgCurr}</option>`
                                    );
                                $dropdown.val(chargeData.ChgCurr);
                                $dropdown.trigger('change.rateCurrency', [true]);
                            }
                        }
                    });
                }, 300);

                // Populate Based On dropdown
                const populateBasedOnDropdown = debounce(function() {
                    const {
                        officeId,
                        officeCode
                    } = getOfficeId();
                    if (!officeId) {
                        Swal.fire({
                            title: 'Error',
                            text: 'No valid Office ID found for office code: ' + officeCode,
                            icon: 'error',
                            confirmButtonText: 'Okay'
                        });
                        return;
                    }
                    const $basedOn = $('#basedOn');
                    if ($basedOn.data('populated') && isEditMode && $basedOn.find(
                            `option[value="${chargeData?.BasedOnCode || ''}"]`).length > 0) {
                        console.log(
                            'Based On dropdown already populated, setting value from chargeData'
                            );
                        $basedOn.val(chargeData?.BasedOnCode || '');
                        $basedOn.trigger('change.basedOn', [true]);
                        return;
                    }
                    $.ajax({
                        url: '/api/chargecode-based-on',
                        method: 'GET',
                        data: {
                            officeCode: officeCode
                        },
                        dataType: 'json',
                        success: function(data) {
                            console.log('Based On Response:', data);
                            $basedOn.empty().append('<option value="">Select</option>');
                            if (Array.isArray(data) && data.length > 0) {
                                data.forEach(item => {
                                    $basedOn.append($('<option></option>').val(
                                        item.Code).text(item.Name));
                                });
                                $basedOn.data('populated', true);
                                if (isEditMode && chargeData?.BasedOnCode) {
                                    $basedOn.val(chargeData.BasedOnCode);
                                    $basedOn.trigger('change.basedOn', [true]);
                                }
                            } else {
                                Swal.fire({
                                    title: 'Error',
                                    text: data.error ||
                                        'No based on options found.',
                                    icon: 'error'
                                });
                                if (isEditMode && chargeData?.BasedOnCode) {
                                    $basedOn.append($('<option></option>').val(
                                        chargeData.BasedOnCode).text(chargeData
                                        .BasedOnCode));
                                    $basedOn.val(chargeData.BasedOnCode);
                                    $basedOn.trigger('change.basedOn', [true]);
                                }
                            }
                        },
                        error: function(xhr) {
                            console.error('Based On API Error:', xhr.responseJSON);
                            Swal.fire({
                                title: 'Error',
                                text: xhr.responseJSON?.error ||
                                    'Error fetching based on options.',
                                icon: 'error'
                            });
                            if (isEditMode && chargeData?.BasedOnCode) {
                                $basedOn.append($('<option></option>').val(chargeData
                                    .BasedOnCode).text(chargeData.BasedOnCode));
                                $basedOn.val(chargeData.BasedOnCode);
                                $basedOn.trigger('change.basedOn', [true]);
                            }
                        }
                    });
                }, 300);

                // Charge Code Autocomplete
                $('#chargeCode').autocomplete({
                    appendTo: "#addChargesModal",
                    source: function(request, response) {
                        const chargeType = getChargeType();
                        if (!chargeType) return response([]);
                        const {
                            officeId,
                            officeCode
                        } = getOfficeId();
                        if (!officeId) {
                            Swal.fire({
                                title: 'Error',
                                text: 'No valid Office ID found for office code: ' +
                                    officeCode,
                                icon: 'error',
                                confirmButtonText: 'Okay'
                            });
                            return response([]);
                        }
                        $.ajax({
                            url: '/api/chargecodes',
                            method: 'GET',
                            data: {
                                officeCode: officeCode,
                                chargeType: chargeType,
                                filter: request.term
                            },
                            dataType: 'json',
                            success: function(data) {
                                console.log('Charge Codes Response:', data);
                                if (Array.isArray(data) && data.length > 0) {
                                    response(data.map(item => ({
                                        label: item.Code + ' - ' +
                                            item.Name,
                                        value: item.Code,
                                        name: item.Name,
                                        currency: item.Curr,
                                        vat: item.VAT
                                    })));
                                } else {
                                    response([]);
                                }
                            },
                            error: function(xhr, status, error) {
                                console.error('Charge Codes API Error:', xhr
                                    .responseJSON);
                                Swal.fire({
                                    title: 'Error',
                                    text: xhr.responseJSON?.error ||
                                        'Failed to fetch charge codes: ' +
                                        error,
                                    icon: 'error',
                                    confirmButtonText: 'Okay'
                                });
                                response([]);
                            }
                        });
                    },
                    select: function(event, ui) {
                        $('#chargeCode').val(ui.item.value);
                        $('#description').val(ui.item.name).prop('readonly', true);
                        $('#taxApplicable').val(ui.item.vat ? parseFloat(ui.item.vat.split('@')[
                            1]) || 0 : 0).prop('readonly', true);
                        const currencyCode = ui.item.currency;
                        const currencyId = currencyMap[currencyCode];
                        if (currencyId && $('#rateCurrency option[value="' + currencyId + '"]')
                            .length > 0) {
                            $('#rateCurrency').val(currencyId);
                            console.log('Set rateCurrency to:', currencyId,
                                'for currency code:', currencyCode);
                            $('#rateCurrency').trigger('change.rateCurrency', [true]);
                        } else {
                            console.warn('Currency not found for:', currencyCode);
                            $('#rateCurrency').val('');
                            Swal.fire({
                                title: 'Warning',
                                text: `Currency ${currencyCode} not available. Please select a currency manually.`,
                                icon: 'warning',
                                confirmButtonText: 'Okay'
                            });
                        }
                        return false;
                    },
                    minLength: 1,
                    delay: 300
                }).on('focus', function() {
                    $(this).autocomplete('search', $(this).val());
                });

                // Bill To Party and Secondary Bill To Party Autocomplete
                $('#billToParty').autocomplete({
                    appendTo: "#addChargesModal",
                    source: function(request, response) {
                        const chargeType = getChargeType();
                        if (!chargeType) return response([]);
                        const {
                            officeId,
                            officeCode
                        } = getOfficeId();
                        if (!officeId) {
                            Swal.fire({
                                title: 'Error',
                                text: 'No valid Office ID found for office code: ' +
                                    officeCode,
                                icon: 'error',
                                confirmButtonText: 'Okay'
                            });
                            return response([]);
                        }
                        $.ajax({
                            url: '/api/legalentities',
                            method: 'GET',
                            data: {
                                officeCode: officeCode,
                                chargeType,
                                filter: request.term
                            },
                            dataType: 'json',
                            success: function(data) {
                                if (Array.isArray(data) && data.length > 0) {
                                    const mappedData = data.map(item => ({
                                        label: item.Code + ' - ' + item
                                            .Name,
                                        value: item.Name,
                                        code: item.Code
                                    }));
                                    $('#billToParty').data('validOptions',
                                        mappedData);
                                    response(mappedData);
                                } else {
                                    Swal.fire({
                                        title: 'Error',
                                        text: data.error ||
                                            'No legal entities found.',
                                        icon: 'error'
                                    });
                                    $('#billToParty').data('validOptions', []);
                                    response([]);
                                }
                            },
                            error: function(xhr) {
                                console.error('Legal Entities API Error:', xhr
                                    .responseJSON);
                                $('#billToParty').data('validOptions', []);
                                response([]);
                            }
                        });
                    },
                    select: function(event, ui) {
                        $('#billToParty').val(ui.item.value);
                        $('#billToPartyCode').val(ui.item.code);
                        $('#billToParty').data('isValid', true);
                        return false;
                    },
                    change: function(event, ui) {
                        const inputValue = $(this).val();
                        const validOptions = $(this).data('validOptions') || [];
                        const isValidSelection = ui.item || validOptions.some(option => option
                            .value === inputValue);
                        if (!isValidSelection) {
                            $(this).val('');
                            $('#billToPartyCode').val('');
                            $('#billToParty').data('isValid', false);
                            Swal.fire({
                                title: 'Invalid Selection',
                                text: 'Please select a Bill to Party from the dropdown.',
                                icon: 'warning',
                                confirmButtonText: 'Okay'
                            });
                        } else if (ui.item) {
                            $('#billToPartyCode').val(ui.item.code);
                            $('#billToParty').data('isValid', true);
                        }
                    },
                    minLength: 1,
                    delay: 300
                }).on('focus', function() {
                    $(this).autocomplete('search', $(this).val());
                });

                $('#secondaryBillToParty').autocomplete({
                    appendTo: "#addChargesModal",
                    source: function(request, response) {
                        const {
                            officeId,
                            officeCode
                        } = getOfficeId();
                        if (!officeId) {
                            Swal.fire({
                                title: 'Error',
                                text: 'No valid Office ID found for office code: ' +
                                    officeCode,
                                icon: 'error',
                                confirmButtonText: 'Okay'
                            });
                            return response([]);
                        }
                        let chargeType = getChargeType();
                        if ($('#isAccrued').is(':checked') && chargeType === 'Revenue') {
                            chargeType = 'Cost';
                        } else if ($('#isReimbursed').is(':checked') && chargeType === 'Cost') {
                            chargeType = 'Revenue';
                        }
                        $.ajax({
                            url: '/api/legalentities',
                            method: 'GET',
                            data: {
                                officeCode: officeCode,
                                chargeType: chargeType,
                                filter: request.term
                            },
                            dataType: 'json',
                            success: function(data) {
                                if (Array.isArray(data) && data.length > 0) {
                                    const mappedData = data.map(item => ({
                                        label: item.Code + ' - ' + item
                                            .Name,
                                        value: item.Name,
                                        code: item.Code
                                    }));
                                    $('#secondaryBillToParty').data('validOptions',
                                        mappedData);
                                    response(mappedData);
                                } else {
                                    Swal.fire({
                                        title: 'No Results',
                                        text: 'No legal entities found for the given criteria.',
                                        icon: 'warning'
                                    });
                                    $('#secondaryBillToParty').data('validOptions',
                                        []);
                                    response([]);
                                }
                            },
                            error: function(xhr) {
                                console.error('Legal Entities API Error:', xhr
                                    .responseJSON);
                                $('#secondaryBillToParty').data('validOptions', []);
                                response([]);
                            }
                        });
                    },
                    select: function(event, ui) {
                        $('#secondaryBillToParty').val(ui.item.value);
                        $('#secondaryBillToPartyCode').val(ui.item.code);
                        $('#secondaryBillToParty').data('isValid', true);
                        return false;
                    },
                    change: function(event, ui) {
                        const inputValue = $(this).val();
                        const validOptions = $(this).data('validOptions') || [];
                        const isValidSelection = ui.item || validOptions.some(option => option
                            .value === inputValue);
                        if (!isValidSelection) {
                            $(this).val('');
                            $('#secondaryBillToPartyCode').val('');
                            $('#secondaryBillToParty').data('isValid', false);
                            Swal.fire({
                                title: 'Invalid Selection',
                                text: 'Please select a Secondary Bill to Party from the dropdown.',
                                icon: 'warning',
                                confirmButtonText: 'Okay'
                            });
                        } else if (ui.item) {
                            $('#secondaryBillToPartyCode').val(ui.item.code);
                            $('#secondaryBillToParty').data('isValid', true);
                        }
                    },
                    minLength: 1,
                    delay: 300
                }).on('focus', function() {
                    $(this).autocomplete('search', $(this).val());
                });

                // Fetch exchange rate when currency changes
                $('#rateCurrency').on('change.rateCurrency', function(e, isProgrammatic = false) {
                    if (isProgrammatic) {
                        console.log('Programmatic currency change, checking exchange rate');
                    }
                    const currencyCode = $(this).find('option:selected').data('code');
                    const {
                        officeCode
                    } = getOfficeId();
                    if (!currencyCode || !officeCode) {
                        $('#exchangeRate').val('');
                        Swal.fire({
                            title: 'Warning',
                            text: 'Please select a valid office and currency.',
                            icon: 'warning',
                            confirmButtonText: 'Okay'
                        });
                        return;
                    }
                    console.log('Sending officeCode:', officeCode, 'fromCurrency:', currencyCode);
                    $.ajax({
                        url: '/api/exchange-rate',
                        method: 'GET',
                        data: {
                            officeCode: officeCode,
                            fromCurrency: currencyCode
                        },
                        dataType: 'json',
                        success: function(data) {
                            console.log('Exchange Rate Response:', data);
                            if (data.exRate !== null && data.exRate !== undefined && !
                                isNaN(data.exRate)) {
                                $('#exchangeRate').val(data.exRate.toFixed(6));
                            } else {
                                Swal.fire({
                                    title: 'Error',
                                    text: data.error || data.remark ||
                                        `No valid exchange rate found for ${currencyCode}.`,
                                    icon: 'error',
                                    confirmButtonText: 'Okay'
                                });
                                $('#exchangeRate').val('');
                            }
                        },
                        error: function(xhr) {
                            console.error('Exchange Rate API Error:', xhr.responseJSON);
                            Swal.fire({
                                title: 'Error',
                                text: xhr.responseJSON?.error ||
                                    `Failed to fetch exchange rate for ${currencyCode}.`,
                                icon: 'error',
                                confirmButtonText: 'Okay'
                            });
                            $('#exchangeRate').val('');
                        }
                    });
                });

                // Handle BasedOn -> UOM dropdown
                if ($('#basedOn2').length > 0) {
                    $('#basedOn').on('change.basedOn', function(e, isProgrammatic = false) {
                        if (isProgrammatic) {
                            console.log('Programmatic Based On change, checking UOM');
                        }
                        const basedOnValue = $(this).val();
                        const $basedOn2 = $('#basedOn2');
                        if (!basedOnValue) {
                            $basedOn2.empty().append('<option value="">Select</option>').val('');
                            return;
                        }
                        $basedOn2.data('populated', false);
                        $basedOn2.empty().append('<option value="">Select</option>');
                        $.ajax({
                            url: '/api/uom',
                            method: 'GET',
                            data: {
                                basedOn: basedOnValue
                            },
                            dataType: 'json',
                            success: function(data) {
                                console.log('UOM Response:', data);
                                if (Array.isArray(data) && data.length > 0) {
                                    $.each(data, function(index, item) {
                                        $basedOn2.append($('<option></option>')
                                            .val(item.code).text(item.name));
                                    });
                                    $basedOn2.prop('disabled', false);
                                    $basedOn2.data('populated', true);
                                    if (isEditMode && chargeData?.BasedOnUOM) {
                                        if ($basedOn2.find(
                                                `option[value="${chargeData.BasedOnUOM}"]`
                                                ).length > 0) {
                                            $basedOn2.val(chargeData.BasedOnUOM);
                                        } else {
                                            $basedOn2.append($('<option></option>').val(
                                                chargeData.BasedOnUOM).text(
                                                chargeData.BasedOnUOM));
                                            $basedOn2.val(chargeData.BasedOnUOM);
                                            console.log(
                                                'Added and set UOM from chargeData:',
                                                chargeData.BasedOnUOM);
                                        }
                                    } else if (isEditMode && basedOnValue ===
                                        'Chargeable' && !chargeData?.BasedOnUOM) {
                                        $basedOn2.val('KGS');
                                        console.log(
                                            'Set default UOM to KGS for Chargeable');
                                    }
                                } else {
                                    if (isEditMode && chargeData?.BasedOnUOM) {
                                        $basedOn2.empty().append($('<option></option>')
                                            .val(chargeData.BasedOnUOM).text(
                                                chargeData.BasedOnUOM));
                                        $basedOn2.val(chargeData.BasedOnUOM);
                                        $basedOn2.prop('disabled', false);
                                        console.log(
                                            'Set UOM from chargeData due to empty response:',
                                            chargeData.BasedOnUOM);
                                    } else if (isEditMode && basedOnValue ===
                                        'Chargeable') {
                                        $basedOn2.empty().append($('<option></option>')
                                            .val('KGS').text('KGS'));
                                        $basedOn2.val('KGS');
                                        $basedOn2.prop('disabled', false);
                                        console.log(
                                            'Set default UOM to KGS for Chargeable due to empty response'
                                            );
                                    } else {
                                        $basedOn2.prop('disabled', true);
                                    }
                                }
                            },
                            error: function(xhr) {
                                console.error('UOM API Error:', xhr.responseJSON);
                                if (isEditMode && chargeData?.BasedOnUOM) {
                                    $basedOn2.empty().append($('<option></option>').val(
                                        chargeData.BasedOnUOM).text(chargeData
                                        .BasedOnUOM));
                                    $basedOn2.val(chargeData.BasedOnUOM);
                                    $basedOn2.prop('disabled', false);
                                    console.log(
                                        'Set UOM from chargeData due to API error:',
                                        chargeData.BasedOnUOM);
                                } else if (isEditMode && basedOnValue ===
                                    'Chargeable') {
                                    $basedOn2.empty().append($('<option></option>').val(
                                        'KGS').text('KGS'));
                                    $basedOn2.val('KGS');
                                    $basedOn2.prop('disabled', false);
                                    console.log(
                                        'Set default UOM to KGS for Chargeable due to API error'
                                        );
                                } else {
                                    $basedOn2.empty().append(
                                        '<option value="">Select</option>').prop(
                                        'disabled', true);
                                }
                            }
                        });
                    });
                } else {
                    console.warn('#basedOn2 not found, skipping UOM population logic');
                }

                // Calculate Amount and Amount in Base Currency
                function calculateAmounts() {
                    const quantity = parseFloat($('#quantity').val()) || 0;
                    const rate = parseFloat($('#rate').val()) || 0;
                    const exchangeRate = parseFloat($('#exchangeRate').val()) || 1;
                    const amount = quantity * rate;
                    const amountInBaseCurrency = amount * exchangeRate;
                    $('#amount').val(amount.toFixed(2)).prop('readonly', true);
                    $('#amountInBaseCurrency').val(amountInBaseCurrency.toFixed(2)).prop('readonly', true);
                }

                $('#quantity, #rate, #exchangeRate').on('input change', calculateAmounts);

                // Trigger initial population
                populateCurrencyDropdown();
                populateBasedOnDropdown();
            });



            // Reset form on modal close
            $('#addChargesModal').on('hidden.bs.modal', function() {
                console.log('Modal hidden, resetting form');
                $('#addChargesForm')[0].reset();
                $('#chargeId').val('');
                $('#chargeCode').val('');
                $('#billToParty').val('');
                $('#billToPartyCode').val('');
                $('#description').val(''); // Reset value, keep readonly
                $('#taxApplicable').val(''); // Reset value, keep readonly
                $('#rateCurrency').val('');
                $('#exchangeRate').val('1.000000'); // Reset value, keep readonly
                $('#amount').val('0.00'); // Reset value, keep readonly
                $('#amountInBaseCurrency').val('0.00'); // Reset value, keep readonly
                $('#remark').val('');
                $('#basedOn').val('');
                $('#basedOn2').val('');
                // $('#isReimbursed').prop('checked', false).css('display', 'none');
                // $('#isAccrued').prop('checked', false).css('display', 'none');
                $('#addChargesModalLabel').text('Add Charges');
                $('#addChargesModal').data('edit-mode', false);
                $('#saveAndAddMore').prop('disabled', false);
                $('#saveCharges').off('click').on('click', function() {
                    console.log('Save Charges button clicked');
                    addCharge(false);
                });

                // Fix: Re-enable fields, excluding always-readonly fields
                $('#chargeCode, #quantity, #rate, #remark')
                    .prop('readonly', false);
                $('#basedOn, #basedOn2, #isReimbursed, #isAccrued, input[name="chargeType"]')
                    .prop('disabled', false);
            });
            // Error modal handling
            $(document.body).on('click', 'a[id="errors"]', function(e) {
                e.preventDefault();
                let submissionId = $(this).attr('code');
                let submissionCriteria = $(this).attr('criteria');
                $('.overlay').show();
                $.ajax({
                    url: '/submission_errors/' + submissionCriteria + '/' + submissionId,
                    type: 'GET',
                    success: function(response) {
                        $('#errorModal').modal('show');
                        $('#errorValue').empty().append(response);
                    },
                    error: function(error) {
                        console.error('Error Modal AJAX Error:', error);
                        Swal.fire({
                            title: 'Error',
                            text: 'Failed to load error details.',
                            icon: 'error',
                            confirmButtonText: 'Okay'
                        });
                    },
                    complete: function() {
                        $('.overlay').hide();
                    }
                });
            });

            function updateAccordionUI(chargeData, chargeType, isSecondary = false, isReimbursed = false,
                isAccrued = false) {
                // Validate chargeType
                if (!['Revenue', 'Cost'].includes(chargeType)) {
                    console.error('Invalid chargeType:', chargeType);
                    Swal.fire({
                        title: 'Error',
                        text: `Invalid charge type: ${chargeType}. Charge not added.`,
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }

                // Log parameters for debugging
                console.log('updateAccordionUI - Parameters:', {
                    chargeType,
                    isSecondary,
                    isReimbursed,
                    isAccrued,
                    chargeData
                });

                // Determine table based on chargeType
                const tableId = chargeType === 'Revenue' ? '#revenueTable' : '#costTable';
                const totalId = chargeType === 'Revenue' ? '#revenueTotal' : '#costTotal';
                const totalFooterId = chargeType === 'Revenue' ? '#revenueTotalFooter' : '#costTotalFooter';

                // Ensure chargeName reflects secondary charge status
                let chargeName = chargeData.ChargeName || chargeData.ChargeCode || 'Unknown';
                if (isSecondary) {
                    chargeName += isReimbursed ? ' (Reimbursed)' : isAccrued ? ' (Accrued)' : ' (Secondary)';
                }

                // Validate chargeData
                if (!chargeData || !chargeData.AmtInBaseCurr || !chargeData.Quantity || !chargeData.EstChargeRate) {
                    console.error('Invalid chargeData:', chargeData);
                    Swal.fire({
                        title: 'Error',
                        text: 'Invalid charge data provided. Check console for details.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }

                // Add the charge row
                const $tableBody = $(`${tableId} tbody`);
                const $totalRow = $tableBody.find('tr:last');
                const chargeRow = `
                 <tr data-charge='${JSON.stringify(chargeData)}' data-type="${chargeType}" data-charge-id="${chargeData.Id || ''}" data-is-secondary="${isSecondary}">
                 <td>${chargeName}</td>
                 <td>${chargeData.PartyName || ''}</td> <!-- Always show PartyName, even for secondary charges -->
                  <td>${chargeData.Remarks || ''}</td> <!-- Removed optional-column -->
                 <td class="optional-column text-end">${parseFloat(chargeData.Quantity || 0).toFixed(2)}</td>
                 <td class="optional-column">${chargeData.BasedOnCode || ''}</td>
                 <td class="optional-column">${chargeData.BasedOnUOM || ''}</td>
                 <td class="optional-column text-end">${parseFloat(chargeData.EstChargeRate || 0).toFixed(2)}</td>
                 <td>${chargeData.ChgCurr || ''}</td> <!-- Removed optional-column -->
                <td class="text-end">${parseFloat(chargeData.EstChargeAmount || 0).toFixed(2)}</td>
                <td class="text-end">${parseFloat(chargeData.AmtInBaseCurr || 0).toFixed(2)}</td>
                <td class="text-center">
                <button class="btn btn-sm btn-primary edit-charge" title="Edit Charge">
                <i class="mdi mdi-pencil"></i>
                </button>
                <button class="btn btn-sm btn-danger delete-charge" title="Delete Charge">
                <i class="mdi mdi-trash-can"></i>
              </button>
              </td>
             </tr>
                `;
                $totalRow.before(chargeRow);

                // Update total
                let currentTotal = parseFloat($(totalId).text().replace(/,/g, '')) || 0;
                currentTotal += parseFloat(chargeData.AmtInBaseCurr) || 0;
                $(totalId).text(currentTotal.toFixed(2));
                $(totalFooterId).text(currentTotal.toFixed(2));

                // Update profit/loss
                const revenueTotal = parseFloat($('#revenueTotal').text().replace(/,/g, '')) || 0;
                const costTotal = parseFloat($('#costTotal').text().replace(/,/g, '')) || 0;
                const returnValue = revenueTotal - costTotal;
                const percentage = costTotal <= 0 ? 0 : (returnValue / costTotal) * 100;

                const $profitLossRow = $('tr.fs-4.border.bg-white');
                $profitLossRow.find('th').html(returnValue > 0 ?
                    '<span class="text-bold" style="color: green">PROFIT</span>' :
                    '<span class="text-bold" style="color: red">LOSS</span>'
                );
                $profitLossRow.find('td:eq(0)').html(
                    `<span class="text-bold" style="color: ${returnValue > 0 ? 'green' : 'red'}">${Math.abs(percentage).toFixed(2)}%</span>`
                );
                $profitLossRow.find('td:eq(1)').html(
                    `<span class="text-bold" style="color: ${returnValue > 0 ? 'green' : 'red'}">${returnValue.toFixed(2)}</span>`
                );
            }

            // Add Charge
            function addCharge(saveAndAddMore = false) {
                const chargeType = $('input[name="chargeType"]:checked').val();
                if (!chargeType) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Please select a charge type (Revenue or Cost).',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }

                const isReimbursed = chargeType === 'cost' && $('#isReimbursed').is(':checked');
                const isAccrued = chargeType === 'revenue' && $('#isAccrued').is(':checked');

                console.log('addCharge - Input States:', {
                    chargeType,
                    isReimbursed,
                    isAccrued,
                    isAccruedChecked: $('#isAccrued').is(':checked'),
                    isReimbursedChecked: $('#isReimbursed').is(':checked'),
                    secondaryBillToPartyCode: $('#secondaryBillToPartyCode').val()
                });

                const {
                    officeId,
                    officeCode
                } = getOfficeId();
                if (!officeId) {
                    Swal.fire({
                        title: 'Error',
                        text: 'No valid Office ID found for office code: ' + officeCode,
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }

                const chargeId = generateUUID();

                const formData = {
                    Action: 'Add',
                    ChargeID: null,
                    FitShipmentID: window.App.shipmentId,
                    PartyCode: $('#billToPartyCode').val(),
                    RevenueOrCost: chargeType.charAt(0).toUpperCase() + chargeType.slice(1).toLowerCase(),
                    ChargeType: 'Manual',
                    ChargeCode: $('#chargeCode').val(),
                    Quantity: parseFloat($('#quantity').val()) || 0,
                    Rate: parseFloat($('#rate').val()) || 0,
                    AmtInChgCurr: parseFloat($('#amount').val()) || 0,
                    AmtInBaseCurr: parseFloat($('#amountInBaseCurrency').val()) || 0,
                    ExChangeRate: parseFloat($('#exchangeRate').val()) || 1,
                    ChgCurr: $('#rateCurrency').find('option:selected').data('code') || '',
                    BasedOnCode: $('#basedOn').val(),
                    BasedOnUOM: $('#basedOn2').val() || '',
                    ChargeRemark: $('#remark').val(),
                    UserID: window.App.authUser.userId || '',
                    IsReimbursed: isReimbursed,
                    IsAccrued: isAccrued
                };
                console.log('addCharge - formData:', formData);

                // Client-side validation
                if (!formData.FitShipmentID) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Shipment ID cannot be blank.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }
                if (!formData.PartyCode) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Primary Bill To Party Code cannot be blank.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }
                if (!formData.RevenueOrCost || !['Revenue', 'Cost'].includes(formData.RevenueOrCost)) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Charge Type must be Revenue or Cost.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }
                if (!formData.ChargeCode) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Charge Code cannot be blank.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }
                if (formData.Quantity <= 0 || isNaN(formData.Quantity)) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Quantity must be a positive number.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }
                if (formData.Rate <= 0 || isNaN(formData.Rate)) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Rate must be a positive number.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }
                if (formData.AmtInChgCurr <= 0 || isNaN(formData.AmtInChgCurr)) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Amount in Charge Currency must be a positive number.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }
                if (formData.AmtInBaseCurr <= 0 || isNaN(formData.AmtInBaseCurr)) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Amount in Base Currency must be a positive number.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }
                if (formData.ExChangeRate <= 0 || isNaN(formData.ExChangeRate)) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Exchange Rate must be a positive number.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }
                if (!formData.ChgCurr) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Charge Currency cannot be blank.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }
                if (!formData.BasedOnCode) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Charge Based On cannot be blank.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }
                if (formData.ChargeRemark.length > 1000) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Remark cannot exceed 1000 characters.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }
                if (!formData.UserID) {
                    Swal.fire({
                        title: 'Error',
                        text: 'User ID cannot be blank. Please ensure you are logged in.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }
                // Validate secondary Bill To Party if isReimbursed or isAccrued is checked
                if (isReimbursed || isAccrued) {
                    const secondaryPartyCode = $('#secondaryBillToPartyCode').val();
                    if (!secondaryPartyCode) {
                        Swal.fire({
                            title: 'Error',
                            text: 'Secondary Bill To Party Code cannot be blank when Is Reimbursed or Is Accrued is checked.',
                            icon: 'error',
                            confirmButtonText: 'Okay'
                        });
                        return;
                    }
                }

                function submitCharge(chargeData, isSecondary = false, callback) {
                    console.log('Submitting charge:', {
                        isSecondary,
                        chargeData
                    });
                    $.ajax({
                        url: '/api/add-manual-charge',
                        method: 'POST',
                        data: chargeData,
                        dataType: 'json',
                        beforeSend: function() {
                            $('#saveCharges, #saveAndAddMore').prop('disabled', true);
                            $('.overlay').show();
                        },
                        success: function(response) {
                            console.log('Add Manual Charge Response:', response);
                            if (response.Status === 'Success') {
                                updateAccordionUI({
                                        Id: response.OutChargeID,
                                        ChargeName: $('#description').val() || chargeData
                                            .ChargeCode,
                                        ChargeCode: chargeData.ChargeCode,
                                        AmtInBaseCurr: chargeData.AmtInBaseCurr,
                                        PartyCode: chargeData.PartyCode,
                                        PartyName: isSecondary ? $('#secondaryBillToParty').val() :
                                            $('#billToParty').val(),
                                        Quantity: chargeData.Quantity,
                                        EstChargeRate: chargeData.Rate,
                                        EstChargeAmount: chargeData.AmtInChgCurr,
                                        BaseExchRate: chargeData.ExChangeRate,
                                        ChgCurr: chargeData.ChgCurr,
                                        BasedOnCode: chargeData.BasedOnCode,
                                        BasedOnUOM: chargeData.BasedOnUOM,
                                        Remarks: chargeData.ChargeRemark,
                                        IsManual: true,
                                        IsReimbursed: chargeData.IsReimbursed,
                                        IsAccrued: chargeData.IsAccrued
                                    }, chargeData.RevenueOrCost, isSecondary, chargeData
                                    .IsReimbursed, chargeData.IsAccrued);
                                callback(response);
                            } else {
                                Swal.fire({
                                    title: 'Error',
                                    text: response.Remark || 'Failed to add charge.',
                                    icon: 'error',
                                    confirmButtonText: 'Okay'
                                });
                                callback(null);
                            }
                        },
                        error: function(xhr) {
                            console.error('Add Manual Charge API Error:', xhr.responseJSON);
                            Swal.fire({
                                title: 'Error',
                                text: xhr.responseJSON?.Remark || xhr.responseJSON?.error ||
                                    'Failed to add charge.',
                                icon: 'error',
                                confirmButtonText: 'Okay'
                            });
                            callback(null);
                        },
                        complete: function() {
                            $('#saveCharges, #saveAndAddMore').prop('disabled', false);
                            $('.overlay').hide();
                        }
                    });
                }

                // Submit primary charge
                submitCharge(formData, false, function(primaryResponse) {
                    if (!primaryResponse) return;

                    // Submit secondary charge only if explicitly required
                    if ((chargeType === 'revenue' && isAccrued) || (chargeType === 'cost' &&
                            isReimbursed)) {
                        const secondaryFormData = {
                            ...formData,
                            PartyCode: $('#secondaryBillToPartyCode').val(),
                            RevenueOrCost: chargeType === 'revenue' ? 'Cost' : 'Revenue',
                            ChargeType: 'Manual',
                            IsReimbursed: chargeType === 'cost' && isReimbursed,
                            IsAccrued: chargeType === 'revenue' && isAccrued
                        };
                        console.log('Submitting secondary charge:', secondaryFormData);
                        submitCharge(secondaryFormData, true, function(secondaryResponse) {
                            if (secondaryResponse) {
                                Swal.fire({
                                    title: 'Success',
                                    text: `Primary and secondary (${chargeType === 'revenue' ? 'Cost' : 'Revenue'}) charges added successfully.`,
                                    icon: 'success',
                                    confirmButtonText: 'Okay'
                                }).then(() => {
                                    if (!saveAndAddMore) {
                                        $('#addChargesModal').modal('hide');
                                    } else {
                                        $('#addChargesForm')[0].reset();
                                        $('#chargeId').val('');
                                        $('#chargeCode').val('');
                                        $('#billToParty').val('');
                                        $('#billToPartyCode').val('');
                                        $('#secondaryBillToParty').val('');
                                        $('#secondaryBillToPartyCode').val('');
                                        $('#description').val('');
                                        $('#taxApplicable').val('');
                                        $('#rateCurrency').val('');
                                        $('#exchangeRate').val('1.000000');
                                        $('#amount').val('0.00');
                                        $('#amountInBaseCurrency').val('0.00');
                                        $('#remark').val('');
                                        $('#basedOn').val('');
                                        $('#basedOn2').val('');
                                        $('#isReimbursed').prop('checked', false);
                                        $('#isAccrued').prop('checked', false);
                                        $('#isReimbursed').closest('.form-check').hide();
                                        $('#isAccrued').closest('.form-check').hide();
                                        $('#secondaryBillToPartyContainer').hide();
                                        $('#addChargesModal').modal('show');
                                        $('input[name="chargeType"]').val(['revenue'])
                                            .trigger('change');
                                    }
                                });
                            }
                        });
                    } else {
                        Swal.fire({
                            title: 'Success',
                            text: 'Charge added successfully.',
                            icon: 'success',
                            confirmButtonText: 'Okay'
                        }).then(() => {
                            if (!saveAndAddMore) {
                                $('#addChargesModal').modal('hide');
                            } else {
                                $('#addChargesForm')[0].reset();
                                $('#chargeId').val('');
                                $('#chargeCode').val('');
                                $('#billToParty').val('');
                                $('#billToPartyCode').val('');
                                $('#secondaryBillToParty').val('');
                                $('#secondaryBillToPartyCode').val('');
                                $('#description').val('');
                                $('#taxApplicable').val('');
                                $('#rateCurrency').val('');
                                $('#exchangeRate').val('1.000000');
                                $('#amount').val('0.00');
                                $('#amountInBaseCurrency').val('0.00');
                                $('#remark').val('');
                                $('#basedOn').val('');
                                $('#basedOn2').val('');
                                $('#isReimbursed').prop('checked', false);
                                $('#isAccrued').prop('checked', false);
                                $('#isReimbursed').closest('.form-check').hide();
                                $('#isAccrued').closest('.form-check').hide();
                                $('#secondaryBillToPartyContainer').hide();
                                $('#addChargesModal').modal('show');
                                $('input[name="chargeType"]').val(['revenue']).trigger('change');
                            }
                        });
                    }
                });
            }

            // Toggle secondary Bill To Party field visibility
            $('#isReimbursed, #isAccrued').off('change').on('change', function() {
                const showSecondary = $('#isReimbursed').is(':checked') || $('#isAccrued').is(
                    ':checked');
                console.log('Toggling secondaryBillToPartyContainer:', showSecondary);
                $('#secondaryBillToPartyContainer').toggle(showSecondary);
            });

            // Initialize modal visibility
            $('#addChargesModal').on('shown.bs.modal', function() {
                console.log('addChargesModal shown event triggered');

                // Determine the charge type, defaulting to 'revenue'
                const chargeType = $('input[name="chargeType"]:checked').val() || 'revenue';

                // Ensure the correct radio button is checked
                $(`input[name="chargeType"][value="${chargeType}"]`).prop('checked', true);

                // Reset checkbox states and secondary bill-to-party fields
                $('#isReimbursed').prop('checked', false);
                $('#isAccrued').prop('checked', false);
                $('#secondaryBillToPartyContainer').hide();
                $('#secondaryBillToParty').val('');
                $('#secondaryBillToPartyCode').val('');

                // Trigger the chargeType change event to set visibility
                // $('input[name="chargeType"]').trigger('change');
            });



            // Delete Charge
            $(document).on('click', '.delete-charge', function() {
                const $row = $(this).closest('tr');
                const chargeData = $row.data('charge');
                const chargeType = $row.data('type');
                const chargeId = $row.data('charge-id'); // ChargeCodeId for auto charges, Id for manual
                const isSecondary = $row.data('is-secondary');
                const isManual = chargeData.IsManual ?? false;

                const confirmMessage = isManual ?
                    `Are you sure you want to delete the charge "${chargeData.ChargeName || chargeData.ChargeCode || 'Unknown'}"?` :
                    `This is an auto-generated charge "${chargeData.ChargeName || chargeData.ChargeCode || 'Unknown'}". It will be removed from the current view. Proceed?`;

                Swal.fire({
                    title: isManual ? 'Confirm Delete' : 'Confirm Delete Auto Charge',
                    text: confirmMessage,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Delete',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    if (isManual) {
                        // Manual charges: Require ChargeID and make API call
                        if (!chargeId || !window.App.shipmentId) {
                            Swal.fire({
                                title: 'Error',
                                text: 'Missing Charge ID or Shipment ID for manual charge.',
                                icon: 'error',
                                confirmButtonText: 'Okay'
                            });
                            return;
                        }

                        $.ajax({
                            url: '/api/add-manual-charge',
                            method: 'POST',
                            data: {
                                Action: 'Delete',
                                ChargeID: chargeId,
                                FitShipmentID: window.App.shipmentId,
                                UserID: window.App.authUser.userId
                            },
                            dataType: 'json',
                            beforeSend: function() {
                                $('.overlay').show();
                            },
                            success: function(response) {
                                console.log('Delete Charge Response:', response);
                                if (response.Status === 'Success') {
                                    handleDeleteSuccess();
                                } else {
                                    Swal.fire({
                                        title: 'Error',
                                        text: response.Remark ||
                                            'Failed to delete charge.',
                                        icon: 'error',
                                        confirmButtonText: 'Okay'
                                    });
                                }
                            },
                            error: function(xhr) {
                                console.error('Delete Charge API Error:', xhr
                                    .responseJSON);
                                Swal.fire({
                                    title: 'Error',
                                    text: xhr.responseJSON?.Remark || xhr
                                        .responseJSON?.error ||
                                        'Failed to delete charge.',
                                    icon: 'error',
                                    confirmButtonText: 'Okay'
                                });
                            },
                            complete: function() {
                                $('.overlay').hide();
                            }
                        });
                    } else {
                        // Auto charges: No ChargeID required, remove client-side only
                        if (!window.App.shipmentId) {
                            Swal.fire({
                                title: 'Error',
                                text: 'Missing Shipment ID.',
                                icon: 'error',
                                confirmButtonText: 'Okay'
                            });
                            return;
                        }
                        handleDeleteSuccess();
                    }

                    function handleDeleteSuccess() {
                        Swal.fire({
                            title: 'Success',
                            text: 'Charge deleted successfully.',
                            icon: 'success',
                            confirmButtonText: 'Okay'
                        }).then(() => {
                            // Remove the charge row
                            $row.remove();

                            // Update window.App arrays using ChargeCodeId for auto charges, Id for manual
                            if (chargeType === 'Revenue') {
                                window.App.revenue = window.App.revenue.filter(item => (item
                                    .Id || item.ChargeCodeId) !== chargeId);
                                console.log('Updated window.App.revenue:', window.App
                                    .revenue);
                            } else if (chargeType === 'Cost') {
                                window.App.cost = window.App.cost.filter(item => (item.Id ||
                                    item.ChargeCodeId) !== chargeId);
                                console.log('Updated window.App.cost:', window.App.cost);
                            }

                            // Update totals
                            const tableId = chargeType === 'Revenue' ? '#revenueTable' :
                                '#costTable';
                            const totalId = chargeType === 'Revenue' ? '#revenueTotal' :
                                '#costTotal';
                            const totalFooterId = chargeType === 'Revenue' ?
                                '#revenueTotalFooter' : '#costTotalFooter';
                            let currentTotal = parseFloat($(totalId).text().replace(/,/g,
                                '')) || 0;
                            currentTotal -= parseFloat(chargeData.AmtInBaseCurr) || 0;
                            $(totalId).text(currentTotal.toFixed(2));
                            $(totalFooterId).text(currentTotal.toFixed(2));

                            // Update profit/loss
                            const revenueTotal = parseFloat($('#revenueTotal').text()
                                .replace(/,/g, '')) || 0;
                            const costTotal = parseFloat($('#costTotal').text().replace(
                                /,/g, '')) || 0;
                            const returnValue = revenueTotal - costTotal;
                            const percentage = costTotal <= 0 ? 0 : (returnValue /
                                costTotal) * 100;

                            const $profitLossRow = $('tr.fs-4.border.bg-white');
                            $profitLossRow.find('th').html(
                                returnValue > 0 ?
                                '<span class="text-bold" style="color: green">PROFIT</span>' :
                                '<span class="text-bold" style="color: red">LOSS</span>'
                            );
                            $profitLossRow.find('td:eq(0)').html(
                                `<span class="text-bold" style="color: ${returnValue > 0 ? 'green' : 'red'}">${Math.abs(percentage).toFixed(2)}%</span>`
                            );
                            $profitLossRow.find('td:eq(1)').html(
                                `<span class="text-bold" style="color: ${returnValue > 0 ? 'green' : 'red'}">${returnValue.toFixed(2)}</span>`
                            );
                        });
                    }
                });
            });



            // Edit Charge (used)
            $(document).on('click', '.edit-charge', function() {
                const $row = $(this).closest('tr');
                const chargeData = $row.data('charge');
                const chargeType = $row.data('type');
                const chargeId = $row.data('charge-id');
                const isSecondary = $row.data('is-secondary');
                const isManual = chargeData.IsManual ?? false;
                const editMode = $(this).data('edit-mode');

                console.log('Edit Charge Data:', chargeData, 'Edit Mode:', editMode);

                // Validate ChargeID for manual charges
                if (isManual && !chargeId) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Missing Charge ID for manual charge.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }

                // Warn for auto charges
                if (!isManual) {
                    Swal.fire({
                        title: 'Editing Auto Charge',
                        text: `You are editing the Bill to Party for auto-generated charge "${chargeData.ChargeName || chargeData.ChargeCode || 'Unknown'}". Changes will apply when saved. Proceed?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, Edit',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (!result.isConfirmed) return;
                        proceedWithEdit();
                    });
                } else {
                    proceedWithEdit();
                }

                function proceedWithEdit() {
                    // Set edit mode
                    $('#addChargesModal').data('edit-mode', editMode);
                    $('#addChargesModal').data('charge-row', $row);
                    $('#addChargesModal').data('charge-type', chargeType);
                    $('#addChargesModal').data('is-secondary', isSecondary);
                    $('#addChargesModal').data('is-manual', isManual);
                    $('#addChargesModal').data('charge-data', chargeData);
                    $('#addChargesModalLabel').text(isManual ? 'Edit Charge' : 'Edit Bill to Party');
                    $('#saveAndAddMore').prop('disabled', true);

                    // Populate form fields (excluding select elements handled in shown.bs.modal)
                    $('#chargeId').val(chargeId);
                    $('#chargeCodeId').val(isManual ? '' : (chargeData.ChargeCodeId || chargeId));
                    $('#chargeCode').val(isManual ? (chargeData.ChargeCode || '') : (chargeData
                        .ChargeName || chargeData.ChargeCode || ''));
                    $('#description').val(chargeData.ChargeName ? chargeData.ChargeName.replace(
                        / \(Reimbursed\)| \(Accrued\)| \(Auto\)/, '') : '').prop('readonly', true);
                    $('#billToParty').val(chargeData.PartyName || '');
                    $('#billToPartyCode').val(isSecondary ? null : (chargeData.PartyCode || ''));
                    $('#quantity').val(chargeData.Quantity || 0);
                    $('#rate').val(chargeData.EstChargeRate || 0).prop('readonly', false);
                    $('#amount').val(chargeData.EstChargeAmount || 0).prop('readonly', true);
                    $('#amountInBaseCurrency').val(chargeData.AmtInBaseCurr || 0).prop('readonly', true);
                    $('#exchangeRate').val(chargeData.BaseExchRate || 1);
                    $('#remark').val(chargeData.Remarks || '');
                    $('#taxApplicable').val(chargeData.VAT ? parseFloat(chargeData.VAT.split('@')[1]) || 0 :
                        0).prop('readonly', true);
                    $(`input[name="chargeType"][value="${chargeType.toLowerCase()}"]`).prop('checked',
                        true);
                    $('#isReimbursed').prop('checked', chargeData.IsReimbursed || false);
                    $('#isAccrued').prop('checked', chargeData.IsAccrued || false);

                    // Restrict fields based on mode
                    if (!isManual && editMode === 'bill-to-party') {
                        $('#chargeCode, #description, #quantity, #rate, #amount, #amountInBaseCurrency, #exchangeRate, #taxApplicable, #billToPartyCode')
                            .prop('readonly', true);
                        $('#basedOn, #basedOn2, #isReimbursed, #isAccrued, input[name="chargeType"]').prop(
                            'disabled', true);
                        $('#billToParty, #remark').prop('readonly', false).prop('disabled', false);
                    } else {
                        // For manual charges, only specific fields are read-only
                        $('#description, #amount, #amountInBaseCurrency, #taxApplicable').prop(
                            'readonly', true);
                        $('#chargeCode, #quantity, #exchangeRate, #remark, #billToParty, #billToPartyCode')
                            .prop('readonly', false);
                        $('#basedOn, #basedOn2, #isReimbursed, #isAccrued, input[name="chargeType"]').prop(
                            'disabled', false);
                    }

                    // Adjust chargeType for secondary charges
                    if (isSecondary) {
                        const secondaryChargeType = chargeType === 'Revenue' ? 'cost' : 'revenue';
                        $(`input[name="chargeType"][value="${secondaryChargeType}"]`).prop('checked', true);
                        $('input[name="chargeType"]').prop('disabled', true);
                    }

                    // Trigger chargeType change
                    $('input[name="chargeType"]').trigger('change');

                    // Open modal
                    $('#addChargesModal').modal('show');

                    // Update Save button
                    $('#saveCharges').off('click').on('click', function() {
                        console.log('Save Charges (Edit) button clicked');
                        editCharge();
                    });
                }
            });


            // Edit Charge Function
            function editCharge() {
                const chargeType = $('input[name="chargeType"]:checked').val();
                const isSecondary = $('#addChargesModal').data('is-secondary');
                const editMode = $('#addChargesModal').data('edit-mode');
                const isManual = $('#addChargesModal').data('charge-row').data('charge').IsManual ?? false;

                if (!chargeType) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Please select a charge type (Revenue or Cost).',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }

                const isReimbursed = chargeType === 'cost' && $('#isReimbursed').is(':checked');
                const isAccrued = chargeType === 'revenue' && $('#isAccrued').is(':checked');

                const {
                    officeId,
                    officeCode
                } = getOfficeId();
                if (!officeId) {
                    Swal.fire({
                        title: 'Error',
                        text: 'No valid Office ID found for office code: ' + officeCode,
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }

                const formData = {
                    Action: 'Edit',
                    ChargeID: $('#chargeId').val(),
                    ChargeCodeId: $('#chargeCodeId').val(), // For auto charges
                    FitShipmentID: window.App.shipmentId,
                    PartyCode: $('#billToPartyCode').val(),
                    RevenueOrCost: chargeType.charAt(0).toUpperCase() + chargeType.slice(1).toLowerCase(),
                    ChargeType: isManual ? 'Manual' : 'Contract',
                    ChargeCode: $('#chargeCode').val(),
                    Quantity: parseFloat($('#quantity').val()) || 0,
                    Rate: parseFloat($('#rate').val()) || 0,
                    AmtInChgCurr: parseFloat($('#amount').val()) || 0,
                    AmtInBaseCurr: parseFloat($('#amountInBaseCurrency').val()) || 0,
                    ExChangeRate: parseFloat($('#exchangeRate').val()) || 1,
                    ChgCurr: $('#rateCurrency').find('option:selected').data('code') || '',
                    BasedOnCode: $('#basedOn').val(),
                    BasedOnUOM: $('#basedOn2').val() || '',
                    ChargeRemark: $('#remark').val(),
                    UserID: window.App.authUser.userId || '',
                    IsReimbursed: isReimbursed,
                    IsAccrued: isAccrued
                };

                console.log('editCharge formData:', formData);

                // Client-side validation for manual charges
                if (isManual && !formData.ChargeID) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Charge ID cannot be blank for manual charge.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }

                // Validation for auto charges: Ensure Bill to Party is not blank
                if (!isManual && !formData.PartyCode) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Bill to Party cannot be blank for auto charges.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }

                function submitCharge(chargeData, isSecondary, callback) {
                    $.ajax({
                        url: '/api/add-manual-charge',
                        method: 'POST',
                        data: chargeData,
                        dataType: 'json',
                        beforeSend: function() {
                            $('#saveCharges, #saveAndAddMore').prop('disabled', true);
                            $('.overlay').show();
                        },
                        success: function(response) {
                            console.log('Edit Charge Response:', response);
                            if (response.Status === 'Success') {
                                callback(response);
                            } else {
                                Swal.fire({
                                    title: 'Error',
                                    text: response.Remark || 'Failed to update charge.',
                                    icon: 'error',
                                    confirmButtonText: 'Okay'
                                });
                                callback(null);
                            }
                        },
                        error: function(xhr) {
                            console.error('Edit Charge API Error:', xhr.responseJSON);
                            Swal.fire({
                                title: 'Error',
                                text: xhr.responseJSON?.Remark || xhr.responseJSON?.error ||
                                    'Failed to update charge.',
                                icon: 'error',
                                confirmButtonText: 'Okay'
                            });
                            callback(null);
                        },
                        complete: function() {
                            $('#saveCharges, #saveAndAddMore').prop('disabled', false);
                            $('.overlay').hide();
                        }
                    });
                }

                function handleEditSuccess(response) {
                    // Prepare updated charge data
                    const chargeType = $('#addChargesModal').data('charge-type');
                    const $row = $('#addChargesModal').data('charge-row');
                    const chargeData = $row.data('charge');
                    const oldAmount = parseFloat(chargeData.AmtInBaseCurr) || 0;

                    const updatedChargeData = {
                        Id: formData.ChargeID,
                        ChargeCodeId: isManual ? formData.ChargeID : formData
                            .ChargeCodeId, // Use ChargeCodeId for auto charges
                        ChargeCode: isManual ? formData.ChargeCode : (chargeData.ChargeName || chargeData
                            .ChargeCode),
                        ChargeName: isManual ? ($('#description').val() || formData.ChargeCode) : (chargeData
                            .ChargeName || chargeData.ChargeCode),
                        AmtInBaseCurr: isManual ? formData.AmtInBaseCurr : chargeData.AmtInBaseCurr,
                        PartyCode: formData.PartyCode,
                        PartyName: $('#billToParty').val(),
                        Quantity: isManual ? formData.Quantity : chargeData.Quantity,
                        EstChargeRate: isManual ? formData.Rate : chargeData.EstChargeRate,
                        EstChargeAmount: isManual ? formData.AmtInChgCurr : chargeData.EstChargeAmount,
                        BaseExchRate: isManual ? formData.ExChangeRate : chargeData.BaseExchRate,
                        ChgCurr: isManual ? formData.ChgCurr : chargeData.ChgCurr,
                        BasedOnCode: isManual ? formData.BasedOnCode : chargeData.BasedOnCode,
                        BasedOnUOM: isManual ? formData.BasedOnUOM : chargeData.BasedOnUOM,
                        Remarks: formData.ChargeRemark,
                        IsManual: isManual,
                        IsReimbursed: isManual ? formData.IsReimbursed : chargeData.IsReimbursed,
                        IsAccrued: isManual ? formData.IsAccrued : chargeData.IsAccrued
                    };

                    // Update window.App arrays
                    if (chargeType === 'Revenue') {
                        window.App.revenue = window.App.revenue.map(item =>
                            (item.Id || item.ChargeCodeId) === (isManual ? formData.ChargeID : formData
                                .ChargeCodeId) ? updatedChargeData : item
                        );
                        console.log('Updated window.App.revenue:', window.App.revenue);
                    } else if (chargeType === 'Cost') {
                        window.App.cost = window.App.cost.map(item =>
                            (item.Id || item.ChargeCodeId) === (isManual ? formData.ChargeID : formData
                                .ChargeCodeId) ? updatedChargeData : item
                        );
                        console.log('Updated window.App.cost:', window.App.cost);
                    }

                    // Create new row HTML
                    let chargeName = updatedChargeData.ChargeName || updatedChargeData.ChargeCode || 'Unknown';
                    if (isSecondary) {
                        chargeName += formData.IsReimbursed ? ' (Reimbursed)' : formData.IsAccrued ? ' (Accrued)' :
                            ' (Secondary)';
                    } else if (!isManual) {
                        chargeName += ' (Auto)';
                    }

                    const newRow = `
                     <tr data-charge='${JSON.stringify(updatedChargeData)}' data-type="${chargeType}" data-charge-id="${updatedChargeData.Id || updatedChargeData.ChargeCodeId}" data-is-secondary="${isSecondary}">
                     <td>${chargeName}</td>
                   <td class="bill-to-party" data-party-code="${updatedChargeData.PartyCode || ''}">${updatedChargeData.PartyName || ''}</td>
                    <td>${updatedChargeData.Remarks || ''}</td>
                    <td class="optional-column text-end">${parseFloat(updatedChargeData.Quantity || 0).toFixed(2)}</td>
                    <td class="optional-column">${updatedChargeData.BasedOnCode || ''}</td>
                    <td class="optional-column">${updatedChargeData.BasedOnUOM || ''}</td>
                    <td class="optional-column text-end">${parseFloat(updatedChargeData.EstChargeRate || 0).toFixed(2)}</td>
                 <td>${updatedChargeData.ChgCurr || ''}</td>
                 <td class="text-end">${parseFloat(updatedChargeData.EstChargeAmount || 0).toFixed(2)}</td>
                 <td class="text-end">${parseFloat(updatedChargeData.AmtInBaseCurr || 0).toFixed(2)}</td>
                    <td class="text-center">
                    <div class="btn-group btn-group-sm" role="group">
                        <button class="btn btn-outline-primary edit-charge" title="${isManual ? 'Edit' : 'Edit Bill to Party'}" data-edit-mode="${isManual ? 'full' : 'bill-to-party'}">
                            <i class="mdi mdi-pencil"></i>
                        </button>
                        <button class="btn btn-outline-danger delete-charge" title="Delete">
                            <i class="mdi mdi-trash-can"></i>
                        </button>
                    </div>
                 </td>
                 </tr>  `;


                    // Replace the existing row
                    $row.replaceWith(newRow);

                    // Update totals (only if amount changed)
                    if (isManual && oldAmount !== formData.AmtInBaseCurr) {
                        const tableId = chargeType === 'Revenue' ? '#revenueTable' : '#costTable';
                        const totalId = chargeType === 'Revenue' ? '#revenueTotal' : '#costTotal';
                        const totalFooterId = chargeType === 'Revenue' ? '#revenueTotalFooter' : '#costTotalFooter';
                        let currentTotal = parseFloat($(totalId).text().replace(/,/g, '')) || 0;
                        currentTotal = currentTotal - oldAmount + parseFloat(formData.AmtInBaseCurr);
                        $(totalId).text(currentTotal.toFixed(2));
                        $(totalFooterId).text(currentTotal.toFixed(2));

                        // Update profit/loss
                        const revenueTotal = parseFloat($('#revenueTotal').text().replace(/,/g, '')) || 0;
                        const costTotal = parseFloat($('#costTotal').text().replace(/,/g, '')) || 0;
                        const returnValue = revenueTotal - costTotal;
                        const percentage = costTotal <= 0 ? 0 : (returnValue / costTotal) * 100;

                        const $profitLossRow = $('tr.fs-4.border.bg-white');
                        $profitLossRow.find('th').html(
                            returnValue > 0 ?
                            '<span class="text-bold" style="color: green">PROFIT</span>' :
                            '<span class="text-bold" style="color: red">LOSS</span>'
                        );
                        $profitLossRow.find('td:eq(0)').html(
                            `<span class="text-bold" style="color: ${returnValue > 0 ? 'green' : 'red'}">${Math.abs(percentage).toFixed(2)}%</span>`
                        );
                        $profitLossRow.find('td:eq(1)').html(
                            `<span class="text-bold" style="color: ${returnValue > 0 ? 'green' : 'red'}">${returnValue.toFixed(2)}</span>`
                        );
                    }

                    Swal.fire({
                        title: 'Success',
                        text: isManual ? 'Charge updated successfully.' :
                            'Bill to Party updated successfully.',
                        icon: 'success',
                        confirmButtonText: 'Okay'
                    }).then(() => {
                        $('#addChargesModal').modal('hide');
                    });
                }

                if (isManual) {
                    // Manual charges: Update via API
                    submitCharge(formData, isSecondary, function(response) {
                        if (response) {
                            handleEditSuccess(response);
                        }
                    });
                } else {
                    // Auto charges: Update client-side only
                    handleEditSuccess(null);
                }
            }


            // Save Charges button
            $('#saveCharges').click(function() {
                console.log('Save Charges button clicked, edit mode:', $('#addChargesModal').data(
                    'edit-mode'));
                if ($('#addChargesModal').data('edit-mode')) {
                    editCharge();
                } else {
                    addCharge(false);
                }
            });

            // Save and Add More button
            $('#saveAndAddMore').click(function() {
                console.log('Save & Add More button clicked');
                addCharge(true);
            });

            function collectAllCharges() {
                console.log("📦 Collecting charges...");
                console.log("Raw window.App.revenue:", window.App.revenue);
                console.log("Raw window.App.cost:", window.App.cost);

                // ✅ Validation: check revenue charges for missing PartyCode
                const invalidRevenue = (window.App.revenue || []).filter(
                    r => !r.IsManual && (!r.PartyCode || r.PartyCode.trim() === '')
                );

                if (invalidRevenue.length > 0) {
                    console.warn(`⚠️ ${invalidRevenue.length} revenue charges missing PartyCode.`);
                    Swal.fire({
                        icon: 'warning',
                        title: 'Missing Bill Party',
                        text: 'Add bill party to revenue charges first.',
                    });
                    return []; // stop here → save won't run
                }

                const charges = [
                    // 📌 Revenue charges (must have PartyCode)
                    ...(window.App.revenue || [])
                    .filter(item => !item.IsManual && item.PartyCode && item.PartyCode.trim() !== '')
                    .map(item => ({
                        Action: 'Add',
                        ChargeID: item.Id || null,
                        FitShipmentID: window.App.shipmentId,
                        PartyCode: item.PartyCode, // guaranteed non-empty
                        RevenueOrCost: 'Revenue',
                        ChargeType: 'Contract',
                        ChargeCode: item.ChargeCode || item.ChargeName || '',
                        Quantity: parseFloat(item.Quantity) || 0,
                        Rate: parseFloat(item.EstChargeRate) || 0,
                        AmtInChgCurr: parseFloat(item.EstChargeAmount) || 0,
                        AmtInBaseCurr: parseFloat(item.BaseAmount) || parseFloat(item.AmtInBaseCurr) ||
                            0,
                        ExChangeRate: parseFloat(item.BaseExchRate) || 1,
                        ChgCurr: item.ChgCurr || (
                            item.EstChargeCurrencyId === '28F69677-E4F1-44A2-89E4-E8698433750E' ?
                            'KES' :
                            'USD'
                        ),
                        BasedOnCode: item.BasedOnCode || (
                            item.BasedOnId === 'C2D05D30-2375-4B86-976E-E5A5845CD70F' ?
                            'Chargeable' :
                            item.BasedOnId === 'F84684EC-8FFA-47D3-A61D-78F783103F54' ?
                            'Fixed' :
                            ''
                        ),
                        BasedOnUOM: item.BasedOnUOM || (item.BasedOnCode === 'Chargeable' ? 'KGS' : ''),
                        ChargeRemark: item.Remarks || '',
                        UserID: window.App.authUser.userId || '',
                        IsReimbursed: item.IsReimbursed || false,
                        IsAccrued: item.IsAccrued || false
                    })),

                    // 📌 Cost charges (PartyCode optional → default null)
                    ...(window.App.cost || [])
                    .filter(item => !item.IsManual) // no PartyCode check
                    .map(item => ({
                        Action: 'Add',
                        ChargeID: item.Id || null,
                        FitShipmentID: window.App.shipmentId,
                        PartyCode: item.PartyCode || null, // allow null
                        RevenueOrCost: 'Cost',
                        ChargeType: 'Contract',
                        ChargeCode: item.ChargeCode || item.ChargeName || '',
                        Quantity: parseFloat(item.Quantity) || 0,
                        Rate: parseFloat(item.EstChargeRate) || 0,
                        AmtInChgCurr: parseFloat(item.EstChargeAmount) || 0,
                        AmtInBaseCurr: parseFloat(item.BaseAmount) || parseFloat(item.AmtInBaseCurr) ||
                            0,
                        ExChangeRate: parseFloat(item.BaseExchRate) || 1,
                        ChgCurr: item.ChgCurr || (
                            item.EstChargeCurrencyId === '28F69677-E4F1-44A2-89E4-E8698433750E' ?
                            'KES' :
                            'USD'
                        ),
                        BasedOnCode: item.BasedOnCode || (
                            item.BasedOnId === 'C2D05D30-2375-4B86-976E-E5A5845CD70F' ?
                            'Chargeable' :
                            item.BasedOnId === 'F84684EC-8FFA-47D3-A61D-78F783103F54' ?
                            'Fixed' :
                            ''
                        ),
                        BasedOnUOM: item.BasedOnUOM || (item.BasedOnCode === 'Chargeable' ? 'KG' : ''),
                        ChargeRemark: item.Remarks || '',
                        UserID: window.App.authUser.userId || '',
                        IsReimbursed: item.IsReimbursed || false,
                        IsAccrued: item.IsAccrued || false
                    }))
                ];

                console.log("➡️ Contract charges collected:", charges);
                return charges;
            }


            // Initially disable submit and show hint
            // $("#bill").prop("disabled", true);
            $("#bill-hint").show();

            // Save Charges button handler
            $('#saveAllCharges').on('click', function() {
                console.log("💾 Save All Charges button clicked");

                const charges = collectAllCharges();

                if (charges.length === 0) {
                    console.warn("⚠️ No charges found to save.");
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Charges',
                        text: 'Add bill party to charges firt.',
                    });
                    return;
                }

                console.log(`🚀 Sending ${charges.length} charges to API...`);

                const savePromises = charges.map((charge, i) => {
                    console.log(`➡️ Sending charge ${i + 1}:`, charge);
                    return $.ajax({
                        url: '/api/add-manual-charge',
                        method: 'POST',
                        data: JSON.stringify(charge),
                        contentType: 'application/json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    }).then(res => {
                        console.log(`✅ Response for charge ${i + 1}:`, res);
                        return res;
                    }).catch(err => {
                        console.error(`❌ Error for charge ${i + 1}:`, err);
                        throw err;
                    });
                });

                Promise.all(savePromises)
                    .then(responses => {
                        console.log("📥 All API responses:", responses);

                        const success = responses.every(res => res.Status === 'Success');
                        if (success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: 'All charges saved successfully!',
                            }).then(() => {
                                console.log("🔄 Refreshing UI...");

                                // Enable the Submit button + hide hint
                                $("#bill").prop("disabled", false);
                                $("#bill-hint").hide();

                                if ($.fn.DataTable.isDataTable('#revenueTable') && $.fn
                                    .DataTable.isDataTable('#costTable')) {
                                    console.log("Reloading DataTables...");
                                    $('#revenueTable').DataTable().ajax.reload();
                                    $('#costTable').DataTable().ajax.reload();
                                } else {
                                    console.log("Reloading page for static tables...");
                                    window.location.reload();
                                }
                            });
                        } else {
                            const errors = responses
                                .filter(res => res.Status !== 'Success')
                                .map(res => res.Remark)
                                .join('; ');
                            console.error("⚠️ Some charges failed:", errors);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Some charges failed to save: ' + errors,
                            });
                        }
                    })
                    .catch(error => {
                        console.error("🔥 Fatal error while saving charges:", error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred while saving charges: ' + (error
                                .responseJSON?.Remark || error.statusText),
                        });
                    });
            });


            // Billing function (from original code, adapted to use window.App.revenue/cost)
            function bill(id) {
                return $.ajax({
                    url: '/push-scm/' + id,
                    type: 'POST',
                    data: {
                        'revenue': window.App.revenue,
                        'cost': window.App.cost
                    },
                    dataType: 'json',
                    async: true
                });
            }

            // Toggle processing UI
            function toggleProcessing(status) {

                switch (status) {
                    case 'processing':
                        $('#buttonsTD').addClass('d-none');
                        $('#progress').removeClass('d-none');
                        break;
                    case 'failed':
                        $('#buttonsTD').removeClass('d-none');
                        $('#progress').addClass('d-none');
                        break;
                    case 'success':
                        $('#buttonsTD').addClass('d-none');
                        $('#progress').addClass('d-none');
                        break;
                    default:
                        $('#buttonsTD').removeClass('d-none');
                        $('#progress').addClass('d-none');
                        break;
                }
            }


            // Toggle show more/less columns
            $(document).on('click', '.toggle-columns', function() {
                const tableId = $(this).data('table');
                const $table = $(`#${tableId}`);
                const isShowingMore = $table.hasClass('show-optional');
                console.log('Toggle button clicked for table:', tableId, 'isShowingMore:', isShowingMore,
                    'Table found:', $table.length ? 'Yes' : 'No', 'Optional columns:', $table.find(
                        '.optional-column').length);

                if (isShowingMore) {
                    $table.removeClass('show-optional');
                    $(this).html(
                        '<span class="toggle-label">Show More</span><i class="mdi mdi-chevron-down"></i>'
                    );
                } else {
                    $table.addClass('show-optional');
                    $(this).html(
                        '<span class="toggle-label">Show Less</span><i class="mdi mdi-chevron-up"></i>');
                }
            });

            // Billing button click

            $('#bill').click(function() {
                let id = $('#billId').val();
                toggleProcessing('processing');
                let response = bill(id);

                response.then(resp => {
                    console.log('Bill Response:', resp);
                    if (resp.status) {
                        toggleProcessing('success');
                        Swal.fire({
                            title: resp.title,
                            text: resp.message,
                            icon: 'success',
                            confirmButtonText: 'Okay'
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        toggleProcessing('failed');
                        Swal.fire({
                            title: resp.title,
                            text: resp.message,
                            icon: 'warning',
                            confirmButtonText: 'Okay'
                        }).then(() => {
                            window.location.reload();
                        });
                    }
                }).catch(err => {
                    toggleProcessing('failed');
                    console.error('Bill Error:', err);
                    Swal.fire({
                        title: 'Error',
                        text: 'Failed to process billing.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    }).then(() => {
                        window.location.reload();
                    });
                });
            });


            // Accordion toggle button
            $('#buttonId').click(function() {
                const isShowAll = $(this).text().trim() === 'Show All Sections';
                console.log('Accordion Toggle:', isShowAll ? 'Show All' : 'Hide All');
                $('.accordion-button').each(function() {
                    if (isShowAll) {
                        $(this).removeClass('collapsed').attr('aria-expanded', 'true');
                    } else {
                        $(this).addClass('collapsed').attr('aria-expanded', 'false');
                    }
                });
                $('.accordion-collapse').each(function() {
                    $(this).toggleClass('show', isShowAll);
                });
                $(this).html(isShowAll ? 'Hide All <i class="mdi mdi-eye-off"></i>' :
                    'Show All Sections <i class="mdi mdi-eye"></i>');
            });
        });
    </script>
@endsection
