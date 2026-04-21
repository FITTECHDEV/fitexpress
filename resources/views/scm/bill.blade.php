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
                                                        $basedOnUOM = $item->BasedOnUOM ?? ''; // CHANGED: Fallback to '' (blank) instead of 'Unknown'
                                                        // OPTIONAL: If you want 'N/A' for clarity, use: $basedOnUOM = $item->BasedOnUOM ?? 'N/A';
                                                    } else {
                                                        $basedOnCode =
                                                            $item->BasedOnId === 'C2D05D30-2375-4B86-976E-E5A5845CD70F'
                                                                ? 'Chargeable'
                                                                : ($item->BasedOnId ===
                                                                'F84684EC-8FFA-47D3-A61D-78F783103F54'
                                                                    ? 'Fixed'
                                                                    : '');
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
                                                    // Do not overwrite Id for non-manual charges; preserve backend value or set to null
                                                    $item->Id = $item->IsManual ? $item->Id ?? '' : $item->Id ?? null;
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
                                                        $basedOnUOM = $item->BasedOnUOM ?? ''; // CHANGED: Fallback to '' (blank) instead of 'Unknown'
                                                        // OPTIONAL: If you want 'N/A' for clarity, use: $basedOnUOM = $item->BasedOnUOM ?? 'N/A';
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
                                                    // Do not overwrite Id for non-manual charges; preserve backend value or set to null
                                                    $item->Id = $item->IsManual ? $item->Id ?? '' : $item->Id ?? null;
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
                                        <div id="loader" style="display:none; text-align:center; margin-top:10px;">
                                            <i class="fas fa-spinner fa-spin fa-3x"></i>
                                            <p>Saving charges, please wait...</p>
                                        </div>

                                        {{-- @if (!str_contains($shipmentData[3]->FileRespondReceived, 'Success')) --}}

                                        <button class="btn btn-outline-success btn-sm" id="bill">
                                            {{ $shipmentData[3] ? (str_contains($shipmentData[3]->FileRespondReceived, 'Success') ? 'Retrigger' : 'Submit') : 'Submit' }}
                                            <i class="mdi mdi-check-all"></i>
                                        </button>
                                        {{-- @endif --}}
                                    </td>
                                    <small id="bill-hint" class="text-muted d-block mt-1 fs-5 fw-semibold">
                                        Please add bill to party first before submitting.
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
                            <input type="hidden" id="FITExpressChargeID" name="FITExpressChargeID" />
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
                url: 'https://fitexpress.freightintime.com/fetch-offices',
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
                    // Swal.fire({
                    //     title: 'Error',
                    //     text: xhr.responseJSON?.error || 'Failed to fetch offices.',
                    //     icon: 'error',
                    //     confirmButtonText: 'Okay'
                    // });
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


            // Handle dependent fields only AFTER modal is fully shown
            $('#addChargesModal').off('shown.bs.modal').on('shown.bs.modal', function() {
                console.log('addChargesModal shown event triggered (first script)');

                const modal = $(this);
                const chargeData = modal.data('charge-data');
                const chargeType = modal.data('charge-type') || $('input[name="chargeType"]:checked')
                    .val() || 'revenue';
                const isSecondary = modal.data('is-secondary');
                const isManual = modal.data('is-manual');
                const editMode = modal.data('edit-mode');

                // Log modal data and initial charge type
                console.log('Modal shown — binding dependent fields:', chargeData);
                console.log('Initial charge type data:', {
                    chargeType,
                    isSecondary,
                    editMode,
                    isManual
                });
                console.log('Radio button state before adjustments:', {
                    revenueChecked: $('input[name="chargeType"][value="revenue"]').is(':checked'),
                    costChecked: $('input[name="chargeType"][value="cost"]').is(':checked')
                });

                // Prevent multiple bindings by unbinding first
                $('#rateCurrency').off('change.rateCurrency');
                $('#basedOn').off('change.basedOn');
                $('input[name="chargeType"]').off('change.chargeType');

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

                // Set fields as read-only for both Add and Edit modes
                $('#description, #amount, #amountInBaseCurrency, #taxApplicable').prop('readonly', true);

                // Restrict fields based on mode
                if (!isManual && editMode === 'bill-to-party') {
                    $('#chargeCode, #description, #quantity, #rate, #amount, #amountInBaseCurrency, #exchangeRate, #taxApplicable, #billToPartyCode')
                        .prop('readonly', true);
                    $('#basedOn, #basedOn2, #isReimbursed, #isAccrued, input[name="chargeType"]').prop(
                        'disabled', true);
                    $('#billToParty, #remark').prop('readonly', false).prop('disabled', false);
                } else {
                    $('#description, #amount, #amountInBaseCurrency, #taxApplicable, #exchangeRate').prop(
                        'readonly', true);
                    $('#chargeCode, #quantity, #remark, #billToParty, #billToPartyCode').prop('readonly',
                        false);
                    $('#basedOn, #basedOn2, #isReimbursed, #isAccrued, input[name="chargeType"]').prop(
                        'disabled', false);
                }

                // Adjust chargeType for secondary charges only if necessary
                let effectiveChargeType = chargeType;
                if (isSecondary) {
                    effectiveChargeType = chargeType === 'Revenue' ? 'cost' : 'revenue';
                    $(`input[name="chargeType"][value="${effectiveChargeType}"]`).prop('checked', true);
                    $('input[name="chargeType"]').prop('disabled', true);
                    console.log('Secondary charge detected, adjusted charge type:', effectiveChargeType);
                } else {
                    console.log('No secondary charge, retaining charge type:', effectiveChargeType);
                    // Respect existing radio button state (set by second script)
                    if (!$('input[name="chargeType"]:checked').val()) {
                        $(`input[name="chargeType"][value="${effectiveChargeType}"]`).prop('checked', true);
                    }
                }
                console.log('After charge type adjustment, radio button state:', {
                    revenueChecked: $('input[name="chargeType"][value="revenue"]').is(':checked'),
                    costChecked: $('input[name="chargeType"][value="cost"]').is(':checked')
                });

                // Log checkbox visibility after charge type setup
                console.log('Checkbox visibility after setup:', {
                    isAccruedVisible: $('#isAccrued').closest('.form-check').is(':visible'),
                    isReimbursedVisible: $('#isReimbursed').closest('.form-check').is(':visible'),
                    isAccruedDisplay: $('#isAccrued').closest('.form-check').css('display'),
                    isReimbursedDisplay: $('#isReimbursed').closest('.form-check').css('display')
                });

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

                // Handle manual chargeCode population in edit mode
                if (editMode && isManual && $('#chargeCode').val() === '' && chargeData && chargeData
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


                // Populate Currency dropdown
                const populateCurrencyDropdown = debounce(function() {
                    const $dropdown = $('#rateCurrency');
                    if ($dropdown.data('populated') && editMode && $dropdown.find(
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
                                if (editMode && chargeData?.ChgCurr && currencyMap[
                                        chargeData.ChgCurr]) {
                                    $dropdown.val(currencyMap[chargeData.ChgCurr]);
                                    $dropdown.trigger('change.rateCurrency', [true]);
                                } else if (editMode) {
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
                                if (editMode && chargeData?.ChgCurr === 'KES') {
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
                            if (editMode && chargeData?.ChgCurr) {
                                $dropdown.append(
                                    `<option value="${chargeData.ChgCurr}">${chargeData.ChgCurr}</option>`
                                );
                                $dropdown.val(chargeData.ChgCurr);
                                $dropdown.trigger('change.rateCurrency', [true]);
                            }
                        }
                    });
                }, 300);

                // Populate Based On dropdown with guard for UOM
                const populateBasedOnDropdown = debounce(function(callback) {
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
                    if ($basedOn.data('populated') && editMode && $basedOn.find(
                            `option[value="${chargeData?.BasedOnCode || ''}"]`).length > 0) {
                        console.log(
                            'Based On dropdown already populated, setting value from chargeData'
                        );
                        $basedOn.val(chargeData?.BasedOnCode || '');
                        $basedOn.trigger('change.basedOn', [true]);
                        if (callback) callback();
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
                                if (editMode && chargeData?.BasedOnCode) {
                                    $basedOn.val(chargeData.BasedOnCode);
                                    $basedOn.trigger('change.basedOn', [true]);
                                }
                                if (callback) callback();
                            } else {
                                Swal.fire({
                                    title: 'Error',
                                    text: data.error ||
                                        'No based on options found.',
                                    icon: 'error'
                                });
                                if (editMode && chargeData?.BasedOnCode) {
                                    $basedOn.append($('<option></option>').val(
                                        chargeData.BasedOnCode).text(chargeData
                                        .BasedOnCode));
                                    $basedOn.val(chargeData.BasedOnCode);
                                    $basedOn.trigger('change.basedOn', [true]);
                                }
                                if (callback) callback();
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
                            if (editMode && chargeData?.BasedOnCode) {
                                $basedOn.append($('<option></option>').val(chargeData
                                    .BasedOnCode).text(chargeData.BasedOnCode));
                                $basedOn.val(chargeData.BasedOnCode);
                                $basedOn.trigger('change.basedOn', [true]);
                            }
                            if (callback) callback();
                        }
                    });
                }, 300);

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
                                    if (editMode && chargeData?.BasedOnUOM) {
                                        let uomToSet = chargeData.BasedOnUOM;
                                        if (uomToSet === 'KG' && $basedOn2.find(
                                                `option[value="KGS"]`).length > 0) {
                                            uomToSet = 'KGS';
                                            console.log(
                                                'Normalized UOM from KG to KGS');
                                        }
                                        if ($basedOn2.find(
                                                `option[value="${uomToSet}"]`).length >
                                            0) {
                                            $basedOn2.val(uomToSet);
                                            console.log(
                                                `Set UOM from chargeData: ${uomToSet}`
                                            );
                                        } else {
                                            let uomText = uomToSet;
                                            if (uomToSet === 'KG' || uomToSet ===
                                                'KGS') {
                                                uomText = 'Kilograms';
                                            }
                                            $basedOn2.append($('<option></option>').val(
                                                uomToSet).text(uomText));
                                            $basedOn2.val(uomToSet);
                                            console.log(
                                                `Added and set UOM from chargeData: ${uomToSet} (${uomText})`
                                            );
                                        }
                                    } else if (editMode && basedOnValue ===
                                        'Chargeable' && !chargeData?.BasedOnUOM) {
                                        if ($basedOn2.find(`option[value="KGS"]`)
                                            .length > 0) {
                                            $basedOn2.val('KGS');
                                        } else {
                                            $basedOn2.append($('<option></option>').val(
                                                'KGS').text('Kilograms'));
                                            $basedOn2.val('KGS');
                                        }
                                        console.log(
                                            'Set default UOM to KGS for Chargeable');
                                    }
                                } else {
                                    if (editMode && chargeData?.BasedOnUOM) {
                                        let uomToSet = chargeData.BasedOnUOM;
                                        if (uomToSet === 'KG' && basedOnValue ===
                                            'Chargeable') {
                                            uomToSet = 'KGS';
                                        }
                                        let uomText = uomToSet;
                                        if (uomToSet === 'KG' || uomToSet === 'KGS') {
                                            uomText = 'Kilograms';
                                        }
                                        $basedOn2.empty().append($('<option></option>')
                                            .val(uomToSet).text(uomText));
                                        $basedOn2.val(uomToSet);
                                        $basedOn2.prop('disabled', false);
                                        console.log(
                                            `Set UOM from chargeData due to empty response: ${uomToSet} (${uomText})`
                                        );
                                    } else if (editMode && basedOnValue ===
                                        'Chargeable') {
                                        $basedOn2.empty().append($('<option></option>')
                                            .val('KGS').text('Kilograms'));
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
                                if (editMode && chargeData?.BasedOnUOM) {
                                    let uomToSet = chargeData.BasedOnUOM;
                                    if (uomToSet === 'KG' && basedOnValue ===
                                        'Chargeable') {
                                        uomToSet = 'KGS';
                                    }
                                    let uomText = uomToSet;
                                    if (uomToSet === 'KG' || uomToSet === 'KGS') {
                                        uomText = 'Kilograms';
                                    }
                                    $basedOn2.empty().append($('<option></option>').val(
                                        uomToSet).text(uomText));
                                    $basedOn2.val(uomToSet);
                                    $basedOn2.prop('disabled', false);
                                    console.log(
                                        `Set UOM from chargeData due to API error: ${uomToSet} (${uomText})`
                                    );
                                } else if (editMode && basedOnValue === 'Chargeable') {
                                    $basedOn2.empty().append($('<option></option>').val(
                                        'KGS').text('Kilograms'));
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
                                    // Swal.fire({
                                    //     title: 'Error',
                                    //     text: data.error ||
                                    //         'No legal entities found.',
                                    //     icon: 'error'
                                    // });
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

                // Trigger initial population and set BasedOn/UOM with guard
                populateCurrencyDropdown();
                if (chargeData?.BasedOnCode) {
                    populateBasedOnDropdown(() => {
                        if (chargeData?.BasedOnUOM) {
                            $('#basedOn').val(chargeData.BasedOnCode).trigger('change.basedOn', [
                                true
                            ]);
                        }
                    });
                } else {
                    populateBasedOnDropdown();
                }

                // Avoid triggering change event to prevent overriding second script's setup
                console.log('Skipping chargeType change trigger to preserve second script settings');
            });

            // Reset form on modal close
            $('#addChargesModal').on('hidden.bs.modal', function() {
                console.log('Modal hidden, resetting form');
                $('#addChargesForm')[0].reset();
                $('#FITExpressChargeID').val('');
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

                // CRITICAL ADDITIONS: Clear dropdown population cache and data
                console.log('Clearing dropdown cache and data');

                // Remove populated flags that prevent re-population
                $('#rateCurrency').removeData('populated');
                $('#basedOn').removeData('populated');
                $('#basedOn2').removeData('populated');

                // Clear autocomplete data
                $('#billToParty').removeData('validOptions isValid');
                $('#secondaryBillToParty').removeData('validOptions isValid');

                // Clear ALL modal data to prevent contamination
                $(this).removeData();

                // Reset dropdowns to clean state with only default option
                $('#rateCurrency').empty().append('<option value="">Select</option>');
                $('#basedOn').empty().append('<option value="">Select</option>');
                $('#basedOn2').empty().append('<option value="">Select</option>');

                // Clear currencyMap if it exists globally (optional but recommended)
                if (typeof currencyMap !== 'undefined') {
                    currencyMap = {};
                    console.log('Cleared currencyMap');
                }

                console.log('Modal cleanup completed - dropdowns reset to unpopulated state');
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

                // Normalize BasedOnUOM to 'KGS' if 'KG'
                if (chargeData.BasedOnUOM === 'KG') {
                    chargeData.BasedOnUOM = 'KGS';
                    console.log('Normalized BasedOnUOM from KG to KGS in UI update');
                }

                // FIXED: Use chargeData.Id as-is; set data-charge-id to empty string if Id is null
                const uniqueChargeId = chargeData.Id || '';

                // Add the charge row
                const $tableBody = $(`${tableId} tbody`);
                const $totalRow = $tableBody.find('tr:last');
                const chargeRow = `
                <tr data-charge='${JSON.stringify(chargeData)}' data-type="${chargeType}" data-charge-id="${uniqueChargeId}" data-is-secondary="${isSecondary}">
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

            // Add Charge 2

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

                // FIXED: Set Id to null instead of generating UUID
                const FITExpressChargeID = null;

                const formData = {
                    Id: FITExpressChargeID, // Set Id to null
                    FitShipmentID: window.App.shipmentId,
                    PartyCode: $('#billToPartyCode').val(),
                    PartyName: $('#billToParty').val(),
                    RevenueOrCost: chargeType.charAt(0).toUpperCase() + chargeType.slice(1).toLowerCase(),
                    ChargeType: 'Manual',
                    ChargeCode: $('#chargeCode').val(),
                    ChargeName: $('#description').val() || $('#chargeCode').val(),
                    Quantity: parseFloat($('#quantity').val()) || 0,
                    EstChargeRate: parseFloat($('#rate').val()) || 0,
                    EstChargeAmount: parseFloat($('#amount').val()) || 0,
                    AmtInBaseCurr: parseFloat($('#amountInBaseCurrency').val()) || 0,
                    BaseExchRate: parseFloat($('#exchangeRate').val()) || 1,
                    ChgCurr: $('#rateCurrency').find('option:selected').data('code') || '',
                    BasedOnCode: $('#basedOn').val(),
                    BasedOnUOM: $('#basedOn2').val() || '',
                    Remarks: $('#remark').val(),
                    UserID: window.App.authUser.userId || '',
                    IsReimbursed: isReimbursed,
                    IsAccrued: isAccrued,
                    IsManual: true
                };

                if (formData.BasedOnUOM === 'KG') {
                    formData.BasedOnUOM = 'KGS';
                }

                // Client-side validations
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
                if (formData.EstChargeRate <= 0 || isNaN(formData.EstChargeRate)) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Rate must be a positive number.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }
                if (formData.EstChargeAmount <= 0 || isNaN(formData.EstChargeAmount)) {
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
                if (formData.BaseExchRate <= 0 || isNaN(formData.BaseExchRate)) {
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
                if (formData.Remarks.length > 1000) {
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

                // Update window.App and UI for primary charge
                if (formData.RevenueOrCost === 'Revenue') {
                    window.App.revenue = window.App.revenue || [];
                    window.App.revenue.push(formData);
                    console.log('Added to window.App.revenue:', formData);
                } else if (formData.RevenueOrCost === 'Cost') {
                    window.App.cost = window.App.cost || [];
                    window.App.cost.push(formData);
                    console.log('Added to window.App.cost:', formData);
                }

                updateAccordionUI(formData, formData.RevenueOrCost, false, isReimbursed, isAccrued);

                // Handle secondary charge (reimbursed or accrued)
                if ((chargeType === 'revenue' && isAccrued) || (chargeType === 'cost' && isReimbursed)) {
                    const secondaryFormData = {
                        ...formData,
                        Id: null, // FIXED: Set Id to null for secondary charge
                        PartyCode: $('#secondaryBillToPartyCode').val(),
                        PartyName: $('#secondaryBillToParty').val(),
                        RevenueOrCost: chargeType === 'revenue' ? 'Cost' : 'Revenue',
                        IsReimbursed: chargeType === 'cost' && isReimbursed,
                        IsAccrued: chargeType === 'revenue' && isAccrued
                    };

                    if (secondaryFormData.BasedOnUOM === 'KG') {
                        secondaryFormData.BasedOnUOM = 'KGS';
                    }

                    // Update window.App for secondary charge
                    if (secondaryFormData.RevenueOrCost === 'Revenue') {
                        window.App.revenue = window.App.revenue || [];
                        window.App.revenue.push(secondaryFormData);
                        console.log('Added secondary to window.App.revenue:', secondaryFormData);
                    } else if (secondaryFormData.RevenueOrCost === 'Cost') {
                        window.App.cost = window.App.cost || [];
                        window.App.cost.push(secondaryFormData);
                        console.log('Added secondary to window.App.cost:', secondaryFormData);
                    }

                    updateAccordionUI(secondaryFormData, secondaryFormData.RevenueOrCost, true, isReimbursed,
                        isAccrued);
                }

                Swal.fire({
                    title: 'Success',
                    text: (isReimbursed || isAccrued) ?
                        `Primary and secondary (${chargeType === 'revenue' ? 'Cost' : 'Revenue'}) charges added successfully.` :
                        'Charge added successfully.',
                    icon: 'success',
                    confirmButtonText: 'Okay'
                }).then(() => {
                    if (!saveAndAddMore) {
                        // Normal save - just close modal
                        $('#addChargesModal').modal('hide');
                    } else {
                        // Save and Add More - force hide/show cycle

                        // First, hide the modal completely
                        $('#addChargesModal').modal('hide');

                        // Wait for modal hide animation to complete, then reopen fresh
                        setTimeout(() => {
                            // Clear ALL modal data to prevent contamination from previous state
                            $('#addChargesModal').removeData();

                            // Reopen modal fresh - this will trigger shown.bs.modal event
                            // which will repopulate all dropdowns automatically
                            $('#addChargesModal').modal('show');
                        }, 350); // 350ms allows Bootstrap's fade animation to complete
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
                console.log('addChargesModal shown event triggered (second script)');

                // Log modal data attributes
                const modal = $(this);
                console.log('Modal data attributes:', {
                    chargeType: modal.data('charge-type'),
                    isSecondary: modal.data('is-secondary'),
                    editMode: modal.data('edit-mode')
                });

                // Set a flag to prevent immediate change events from overriding initial setup
                let isInitialSetup = true;
                console.log('Initial setup flag set:', isInitialSetup);

                // Determine the charge type, defaulting to 'revenue'
                let chargeType = $('input[name="chargeType"]:checked').val() || 'revenue';
                console.log('Initial charge type from radio or default:', chargeType);

                // Ensure the correct radio button is checked
                $(`input[name="chargeType"][value="${chargeType}"]`).prop('checked', true);
                console.log('After setting radio button, checked state:', {
                    revenueChecked: $('input[name="chargeType"][value="revenue"]').is(':checked'),
                    costChecked: $('input[name="chargeType"][value="cost"]').is(':checked')
                });

                // Log presence of checkboxes
                console.log('Checkbox elements presence:', {
                    isAccruedExists: $('#isAccrued').length,
                    isReimbursedExists: $('#isReimbursed').length,
                    isAccruedParent: $('#isAccrued').closest('.form-check').length,
                    isReimbursedParent: $('#isReimbursed').closest('.form-check').length
                });

                // Reset checkbox states and secondary bill-to-party fields
                $('#isReimbursed').prop('checked', false);
                $('#isAccrued').prop('checked', false);
                $('#secondaryBillToPartyContainer').hide();
                $('#secondaryBillToParty').val('');
                $('#secondaryBillToPartyCode').val('');
                console.log('After reset, checkbox checked state:', {
                    isAccruedChecked: $('#isAccrued').is(':checked'),
                    isReimbursedChecked: $('#isReimbursed').is(':checked')
                });

                // Toggle visibility of isAccrued and isReimbursed based on charge type
                console.log('Toggling checkboxes based on charge type:', chargeType);
                if (chargeType === 'revenue') {
                    console.log('Showing isAccrued, hiding isReimbursed');
                    $('#isAccrued').closest('.form-check').css('display', 'block');
                    $('#isReimbursed').closest('.form-check').css('display', 'none');
                    $('#isReimbursed').prop('checked', false);
                } else if (chargeType === 'cost') {
                    console.log('Showing isReimbursed, hiding isAccrued');
                    $('#isAccrued').closest('.form-check').css('display', 'none');
                    $('#isReimbursed').closest('.form-check').css('display', 'block');
                    $('#isAccrued').prop('checked', false);
                }
                console.log('After initial toggle, checkbox visibility:', {
                    isAccruedVisible: $('#isAccrued').closest('.form-check').is(':visible'),
                    isReimbursedVisible: $('#isReimbursed').closest('.form-check').is(':visible'),
                    isAccruedDisplay: $('#isAccrued').closest('.form-check').css('display'),
                    isReimbursedDisplay: $('#isReimbursed').closest('.form-check').css('display')
                });

                // Allow change events to process after a short delay to avoid first script interference
                setTimeout(() => {
                    isInitialSetup = false;
                    console.log('Initial setup complete, enabling change events:', isInitialSetup);
                }, 500);

                // Bind change event to maintain visibility on user-initiated charge type changes
                $('input[name="chargeType"]').off('change.chargeType').on('change.chargeType', function() {
                    if (isInitialSetup) {
                        console.log('Ignoring change event during initial setup');
                        return;
                    }
                    const selectedChargeType = $(this).val();
                    console.log('Charge type changed to:', selectedChargeType);
                    if (selectedChargeType === 'revenue') {
                        console.log('Change event: showing isAccrued, hiding isReimbursed');
                        $('#isAccrued').closest('.form-check').css('display', 'block');
                        $('#isReimbursed').closest('.form-check').css('display', 'none');
                        $('#isReimbursed').prop('checked', false);
                    } else if (selectedChargeType === 'cost') {
                        console.log('Change event: showing isReimbursed, hiding isAccrued');
                        $('#isAccrued').closest('.form-check').css('display', 'none');
                        $('#isReimbursed').closest('.form-check').css('display', 'block');
                        $('#isAccrued').prop('checked', false);
                    }
                    console.log('After change event, checkbox visibility:', {
                        isAccruedVisible: $('#isAccrued').closest('.form-check').is(
                            ':visible'),
                        isReimbursedVisible: $('#isReimbursed').closest('.form-check').is(
                            ':visible'),
                        isAccruedDisplay: $('#isAccrued').closest('.form-check').css(
                            'display'),
                        isReimbursedDisplay: $('#isReimbursed').closest('.form-check').css(
                            'display')
                    });
                });
            });

            $(document).on('click', '.delete-charge', function() {
                const $row = $(this).closest('tr');
                const chargeData = $row.data('charge');
                const chargeType = $row.data('type'); // Revenue or Cost
                const FITExpressChargeID = $row.data('charge-id'); // ChargeCodeId (auto) or Id (manual)
                const isManual = chargeData.IsManual ?? false;

                const confirmMessage = isManual ?
                    `Are you sure you want to delete the charge "${chargeData.ChargeName || chargeData.ChargeCode || 'Unknown'}"?` :
                    `This is an auto-generated charge "${chargeData.ChargeName || chargeData.ChargeCode || 'Unknown'}". Proceed to delete?`;

                Swal.fire({
                    title: 'Confirm Delete',
                    text: confirmMessage,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Delete',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    // Function to handle UI and window.App updates
                    function handleDeleteSuccess() {
                        Swal.fire({
                            title: 'Success',
                            text: 'Charge deleted successfully.',
                            icon: 'success',
                            confirmButtonText: 'Okay'
                        }).then(() => {
                            // Remove row from table
                            $row.remove();

                            console.group(`🗑️ Deleting ${chargeType} charge`);
                            console.log("Before update - window.App.revenue:", window.App
                                .revenue);
                            console.log("Before update - window.App.cost:", window.App
                                .cost);

                            if (chargeType === 'Revenue') {
                                window.App.revenue = (window.App.revenue || []).filter(
                                    item =>
                                    FITExpressChargeID ?
                                    (item.Id || item.ChargeCodeId) !==
                                    FITExpressChargeID :
                                    item.ChargeCode !== chargeData.ChargeCode || item
                                    .PartyCode !== chargeData.PartyCode
                                );
                                console.log("✅ Updated window.App.revenue:", window.App
                                    .revenue);
                            } else if (chargeType === 'Cost') {
                                window.App.cost = (window.App.cost || []).filter(item =>
                                    FITExpressChargeID ?
                                    (item.Id || item.ChargeCodeId) !==
                                    FITExpressChargeID :
                                    item.ChargeCode !== chargeData.ChargeCode || item
                                    .PartyCode !== chargeData.PartyCode
                                );
                                console.log("✅ Updated window.App.cost:", window.App.cost);
                            }

                            console.groupEnd();

                            // Update totals
                            const totalId = chargeType === 'Revenue' ? '#revenueTotal' :
                                '#costTotal';
                            const totalFooterId = chargeType === 'Revenue' ?
                                '#revenueTotalFooter' : '#costTotalFooter';

                            let currentTotal = parseFloat($(totalId).text().replace(/,/g,
                                '')) || 0;
                            currentTotal -= parseFloat(chargeData.AmtInBaseCurr) || 0;
                            $(totalId).text(currentTotal.toFixed(2));
                            $(totalFooterId).text(currentTotal.toFixed(2));

                            // Recalculate P/L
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

                            console.log("📊 Totals recalculated -> Revenue:", revenueTotal,
                                " Cost:", costTotal, " P/L:", returnValue.toFixed(2));
                        });
                    }

                    // Check if charge has FITExpressChargeID
                    if (!FITExpressChargeID || !window.App.shipmentId) {
                        // Unsaved charge: remove from window.App and update UI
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
                    } else {
                        // Saved charge: proceed with API deletion
                        $.ajax({
                            url: '/api/add-manual-charge',
                            method: 'POST',
                            data: {
                                Action: 'Delete',
                                FITExpressChargeID: FITExpressChargeID,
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
                    }
                });
            });

            // Edit Charge (used)
            $(document).on('click', '.edit-charge', function() {
                const $row = $(this).closest('tr');
                const chargeData = $row.data('charge');
                const chargeType = $row.data('type');
                const FITExpressChargeID = $row.data('charge-id');
                const isSecondary = $row.data('is-secondary');
                const isManual = chargeData.IsManual ?? false;
                const editMode = $(this).data('edit-mode');

                console.log('Edit Charge Data:', chargeData, 'Edit Mode:', editMode);

                // DEBUG: Log the critical dropdown values
                console.log('ChargeData dropdown values:', {
                    ChgCurr: chargeData.ChgCurr,
                    BasedOnCode: chargeData.BasedOnCode,
                    BasedOnUOM: chargeData.BasedOnUOM,
                    EstChargeCurrencyId: chargeData.EstChargeCurrencyId,
                    BasedOnId: chargeData.BasedOnId
                });

                // Normalize UOM in chargeData for edit
                if (chargeData.BasedOnUOM === 'KG') {
                    chargeData.BasedOnUOM = 'KGS';
                    $row.data('charge', chargeData);
                    console.log('Normalized BasedOnUOM to KGS for edit');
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
                    // Store context on modal - THIS IS CRITICAL
                    $('#addChargesModal').data({
                        'edit-mode': editMode || 'full', // Set default edit mode if undefined
                        'charge-row': $row,
                        'charge-type': chargeType,
                        'is-secondary': isSecondary,
                        'is-manual': isManual,
                        'charge-data': chargeData // This will be read in shown.bs.modal
                    });

                    console.log('Modal data set:', $('#addChargesModal').data());

                    $('#addChargesModalLabel').text(isManual ? 'Edit Charge' : 'Edit Bill to Party');
                    $('#saveAndAddMore').prop('disabled', true);

                    // Populate immediate fields (non-dropdown)
                    $('#FITExpressChargeID').val(FITExpressChargeID);
                    $('#chargeCodeId').val(isManual ? '' : (chargeData.ChargeCodeId || FITExpressChargeID));
                    $('#chargeCode').val(isManual ? (chargeData.ChargeCode || '') : (chargeData
                        .ChargeName || chargeData.ChargeCode || ''));
                    $('#description').val(chargeData.ChargeName ? chargeData.ChargeName.replace(
                        / \(Reimbursed\)| \(Accrued\)| \(Auto\)/, '') : '').prop('readonly', true);
                    $('#billToParty').val(chargeData.PartyName || '');
                    $('#billToPartyCode').val(chargeData.PartyCode || '');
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

                    // DO NOT set dropdown values here - let shown.bs.modal handle them
                    console.log('Opening modal - dropdowns will be populated in shown.bs.modal');

                    // Open modal - this will trigger shown.bs.modal which populates dropdowns
                    $('#addChargesModal').modal('show');

                    // Update Save button
                    $('#saveCharges').off('click').on('click', function() {
                        console.log('Save Charges (Edit) button clicked');
                        editCharge();
                    });
                }


            });

            // Edit Charge Function
            // Add this mapping at the top of your script
            const chargeNameToCodeMap = {
                'AirFreight Import': 'AF',
                'Fuel Surcharge': 'FS',
                'Insurance charges': 'INS'
                // Add more mappings as needed
            };

            // Helper function to get charge code from charge name
            function getChargeCodeFromName(chargeName) {
                return chargeNameToCodeMap[chargeName] || chargeName;
            }

            // Updated editCharge - unified API path + robust client update
            // 🔗 Charge Name → Code mapping
            const chargeMap = {
                "Fuel Surcharge": "FS",
                "Insurance charges": "INS",
                "AirFreight Import": "AF"
            };

            // 🔗 Reverse mapping (Code → Name)
            const chargeMapReverse = Object.fromEntries(
                Object.entries(chargeMap).map(([name, code]) => [code, name])
            );

            // Updated editCharge - unified API path + robust client update
            function editCharge() {
                const chargeTypeRadio = $('input[name="chargeType"]:checked').val();
                const isSecondary = $('#addChargesModal').data('is-secondary');
                const editMode = $('#addChargesModal').data('edit-mode');
                const $modalRow = $('#addChargesModal').data('charge-row');
                const chargeRowData = $modalRow && $modalRow.data ? $modalRow.data('charge') : null;
                const isManual = (chargeRowData && (chargeRowData.IsManual === true || chargeRowData.IsManual ===
                    'true')) || false;

                if (!chargeTypeRadio) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Please select a charge type (Revenue or Cost).',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }

                const isReimbursed = chargeTypeRadio === 'cost' && $('#isReimbursed').is(':checked');
                const isAccrued = chargeTypeRadio === 'revenue' && $('#isAccrued').is(':checked');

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

                const rawName = $('#chargeCode option:selected').text().trim();
                const rawCodeOrName = $('#chargeCode').val();
                const selectedChargeName = chargeMapReverse[rawCodeOrName] || rawName;
                const selectedChargeCode = chargeMap[rawName] || chargeMap[rawCodeOrName] || rawCodeOrName;

                // Debugging logs for charge code mapping
                console.log('Debug: rawName:', rawName);
                console.log('Debug: rawCodeOrName:', rawCodeOrName);
                console.log('Debug: chargeMapReverse[rawCodeOrName]:', chargeMapReverse[rawCodeOrName]);
                console.log('Debug: chargeMap[rawName]:', chargeMap[rawName]);
                console.log('Debug: selectedChargeName:', selectedChargeName);
                console.log('Debug: selectedChargeCode:', selectedChargeCode);

                const formData = {
                    Action: 'Edit',
                    FITExpressChargeID: $('#FITExpressChargeID').val() || null,
                    ChargeCodeId: selectedChargeName || null,
                    FitShipmentID: window.App.shipmentId || window.App.requestId || null,
                    PartyCode: $('#billToPartyCode').val() || (chargeRowData && chargeRowData.PartyCode) || '',
                    RevenueOrCost: (chargeTypeRadio ? (chargeTypeRadio.charAt(0).toUpperCase() + chargeTypeRadio
                        .slice(1).toLowerCase()) : ''),
                    ChargeType: isManual ? 'Manual' : 'Contract',
                    ChargeCode: selectedChargeCode || '',
                    Quantity: parseFloat($('#quantity').val()) || 0,
                    Rate: parseFloat($('#rate').val()) || 0,
                    AmtInChgCurr: parseFloat($('#amount').val()) || 0,
                    AmtInBaseCurr: parseFloat($('#amountInBaseCurrency').val()) || 0,
                    ExChangeRate: parseFloat($('#exchangeRate').val()) || 1,
                    ChgCurr: ($('#rateCurrency').find('option:selected').data('code')) || $('#rateCurrency')
                        .val() || '',
                    BasedOnCode: $('#basedOn').val() || '',
                    BasedOnUOM: $('#basedOn2').val() || '',
                    ChargeRemark: $('#remark').val() || '',
                    UserID: (window.App && window.App.authUser && window.App.authUser.userId) ? window.App
                        .authUser.userId : '',
                    IsReimbursed: !!isReimbursed,
                    IsAccrued: !!isAccrued
                };

                if (formData.BasedOnUOM === 'KG') {
                    formData.BasedOnUOM = 'KGS';
                    console.log('Normalized BasedOnUOM to KGS before editing');
                }

                console.log('editCharge formData:', formData, 'chargeRowData:', chargeRowData);

                if (!isManual && !formData.PartyCode) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Bill to Party cannot be blank for contract (auto) charges.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }

                $('#saveCharges, #saveAndAddMore').prop('disabled', true);
                $('.overlay').show();

                const updatedChargeData = {
                    Id: formData.FITExpressChargeID,
                    ChargeCodeId: formData.ChargeCodeId || selectedChargeName,
                    ChargeCode: selectedChargeCode,
                    ChargeName: selectedChargeName,
                    AmtInBaseCurr: parseFloat(formData.AmtInBaseCurr) || (chargeRowData && parseFloat(
                        chargeRowData.AmtInBaseCurr)) || 0,
                    PartyCode: formData.PartyCode,
                    PartyName: $('#billToParty').val() || (chargeRowData && chargeRowData.PartyName) || '',
                    Quantity: parseFloat(formData.Quantity) || (chargeRowData && parseFloat(chargeRowData
                        .Quantity)) || 0,
                    EstChargeRate: parseFloat(formData.Rate) || (chargeRowData && parseFloat(chargeRowData
                        .EstChargeRate)) || 0,
                    EstChargeAmount: parseFloat(formData.AmtInChgCurr) || (chargeRowData && parseFloat(
                        chargeRowData.EstChargeAmount)) || 0,
                    BaseExchRate: parseFloat(formData.ExChangeRate) || (chargeRowData && parseFloat(
                        chargeRowData.BaseExchRate)) || 1,
                    ChgCurr: formData.ChgCurr || (chargeRowData && chargeRowData.ChgCurr) || '',
                    BasedOnCode: formData.BasedOnCode || (chargeRowData && chargeRowData.BasedOnCode) || '',
                    BasedOnUOM: (formData.BasedOnUOM || (chargeRowData && chargeRowData.BasedOnUOM) || '') ===
                        'KG' ? 'KGS' : (formData.BasedOnUOM || (chargeRowData && chargeRowData.BasedOnUOM) ||
                            ''),
                    Remarks: formData.ChargeRemark || (chargeRowData && chargeRowData.Remarks) || '',
                    IsManual: formData.ChargeType === 'Manual',
                    IsReimbursed: !!formData.IsReimbursed,
                    IsAccrued: !!formData.IsAccrued
                };

                const appArray = (formData.RevenueOrCost || (chargeRowData && chargeRowData.RevenueOrCost) ||
                        'Revenue') === 'Revenue' ?
                    (window.App.revenue = window.App.revenue || []) :
                    (window.App.cost = window.App.cost || []);

                const oldIdentifier = (chargeRowData && (chargeRowData.Id || chargeRowData.ChargeCodeId)) || null;

                const matchIndex = appArray.findIndex(item => {
                    if (!item) return false;
                    if (oldIdentifier && (item.Id === oldIdentifier || item.ChargeCodeId === oldIdentifier))
                        return true;
                    const itemChargeCode = item.ChargeCode || item.ChargeName || '';
                    const itemParty = item.PartyCode || '';
                    const targetChargeCode = chargeRowData && (chargeRowData.ChargeCode || chargeRowData
                        .ChargeName) || updatedChargeData.ChargeCode;
                    const targetParty = chargeRowData && chargeRowData.PartyCode || updatedChargeData
                        .PartyCode;
                    if (targetChargeCode && itemChargeCode === targetChargeCode && itemParty === (
                            targetParty || '')) return true;
                    return false;
                });

                if (!formData.FITExpressChargeID) {
                    // Update window.App directly if no charge ID
                    if (matchIndex !== -1) {
                        appArray[matchIndex] = Object.assign({}, appArray[matchIndex], updatedChargeData);
                        console.log('Updated existing item in window.App array at index', matchIndex, appArray[
                            matchIndex]);
                    } else {
                        appArray.push(updatedChargeData);
                        console.log('Pushed new item into window.App array', updatedChargeData);
                    }

                    let $existingRow = $modalRow && $modalRow.length ? $modalRow : null;
                    if (!$existingRow || !$existingRow.length) {
                        const selectorId = (chargeRowData && (chargeRowData.Id || chargeRowData.ChargeCodeId)) ||
                            updatedChargeData.ChargeCodeId;
                        if (selectorId) {
                            $existingRow = $(`tr[data-charge-id="${selectorId}"]`).first();
                        }
                    }

                    let chargeName = updatedChargeData.ChargeName || updatedChargeData.ChargeCode || 'Unknown';
                    if (isSecondary) {
                        chargeName += updatedChargeData.IsReimbursed ? ' (Reimbursed)' : updatedChargeData
                            .IsAccrued ? ' (Accrued)' : ' (Secondary)';
                    } else if (!updatedChargeData.IsManual) {
                        chargeName += ' (Auto)';
                    }

                    const $newRow = $('<tr>');
                    $newRow.attr('data-charge', JSON.stringify(updatedChargeData));
                    $newRow.attr('data-type', formData.RevenueOrCost || 'Revenue');
                    $newRow.attr('data-charge-id', updatedChargeData.Id || updatedChargeData.ChargeCodeId || '');
                    $newRow.attr('data-is-secondary', !!isSecondary);

                    $newRow.append(`<td>${chargeName}</td>`);
                    $newRow.append(
                        `<td class="bill-to-party" data-party-code="${updatedChargeData.PartyCode || ''}">${updatedChargeData.PartyName || ''}</td>`
                    );
                    $newRow.append(`<td>${updatedChargeData.Remarks || ''}</td>`);
                    $newRow.append(
                        `<td class="optional-column text-end">${(parseFloat(updatedChargeData.Quantity) || 0).toFixed(2)}</td>`
                    );
                    $newRow.append(`<td class="optional-column">${updatedChargeData.BasedOnCode || ''}</td>`);
                    $newRow.append(`<td class="optional-column">${updatedChargeData.BasedOnUOM || ''}</td>`);
                    $newRow.append(
                        `<td class="optional-column text-end">${(parseFloat(updatedChargeData.EstChargeRate) || 0).toFixed(2)}</td>`
                    );
                    $newRow.append(`<td>${updatedChargeData.ChgCurr || ''}</td>`);
                    $newRow.append(
                        `<td class="text-end">${(parseFloat(updatedChargeData.EstChargeAmount) || 0).toFixed(2)}</td>`
                    );
                    $newRow.append(
                        `<td class="text-end">${(parseFloat(updatedChargeData.AmtInBaseCurr) || 0).toFixed(2)}</td>`
                    );
                    $newRow.append(`
                 <td class="text-center">
                <div class="btn-group btn-group-sm" role="group">
                <button class="btn btn-outline-primary edit-charge" title="${updatedChargeData.IsManual ? 'Edit' : 'Edit Bill to Party'}" data-edit-mode="${updatedChargeData.IsManual ? 'full' : 'bill-to-party'}">
                    <i class="mdi mdi-pencil"></i>
                </button>
                <button class="btn btn-outline-danger delete-charge" title="Delete">
                    <i class="mdi mdi-trash-can"></i>
                </button>
                </div>
                 </td>`);

                    if ($existingRow && $existingRow.length) {
                        $existingRow.replaceWith($newRow);
                    } else {
                        const tableSelector = (formData.RevenueOrCost || 'Revenue') === 'Revenue' ?
                            '#revenueTable tbody' : '#costTable tbody';
                        $(tableSelector).append($newRow);
                    }

                    (function recalcTotals() {
                        const revenueTotal = (window.App.revenue || []).reduce((s, i) => s + (parseFloat(i
                            .AmtInBaseCurr) || 0), 0);
                        const costTotal = (window.App.cost || []).reduce((s, i) => s + (parseFloat(i
                            .AmtInBaseCurr) || 0), 0);

                        $('#revenueTotal, #revenueTotalFooter').text(revenueTotal.toFixed(2));
                        $('#costTotal, #costTotalFooter').text(costTotal.toFixed(2));

                        const returnValue = revenueTotal - costTotal;
                        const percentage = costTotal <= 0 ? 0 : (returnValue / costTotal) * 100;
                        const $profitLossRow = $('tr.fs-4.border.bg-white');

                        if ($profitLossRow.length) {
                            $profitLossRow.find('th').html(returnValue > 0 ?
                                '<span class="text-bold" style="color: green">PROFIT</span>' :
                                '<span class="text-bold" style="color: red">LOSS</span>');
                            $profitLossRow.find('td:eq(0)').html(
                                `<span class="text-bold" style="color: ${returnValue > 0 ? 'green' : 'red'}">${Math.abs(percentage).toFixed(2)}%</span>`
                            );
                            $profitLossRow.find('td:eq(1)').html(
                                `<span class="text-bold" style="color: ${returnValue > 0 ? 'green' : 'red'}">${returnValue.toFixed(2)}</span>`
                            );
                        }
                    })();

                    Swal.fire({
                        title: 'Success',
                        text: updatedChargeData.IsManual ? 'Charge updated successfully.' :
                            'Bill to Party updated successfully.',
                        icon: 'success',
                        confirmButtonText: 'Okay'
                    }).then(() => {
                        $('#addChargesModal').modal('hide');
                    });

                    $('#saveCharges, #saveAndAddMore').prop('disabled', false);
                    $('.overlay').hide();
                    return;
                }

                // API call for when FITExpressChargeID exists
                $.ajax({
                    url: '/api/add-manual-charge',
                    method: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        console.log('Edit Charge API response:', response);

                        if (!response) {
                            Swal.fire({
                                title: 'Error',
                                text: 'Empty server response.',
                                icon: 'error',
                                confirmButtonText: 'Okay'
                            });
                            return;
                        }

                        if (response.Status && response.Status !== 'Success') {
                            const msg = response.Remark || response.message ||
                                'Failed to update charge.';
                            Swal.fire({
                                title: 'Error',
                                text: msg,
                                icon: 'error',
                                confirmButtonText: 'Okay'
                            });
                            return;
                        }

                        const returnedId = response.FITExpressChargeID || response.Id || (response
                            .Data && response.Data.Id) || formData.FITExpressChargeID || null;
                        const returnedChargeCodeId = response.ChargeCodeId || formData.ChargeCodeId || (
                            chargeRowData && chargeRowData.ChargeCodeId) || null;

                        updatedChargeData.Id = returnedId;
                        updatedChargeData.ChargeCodeId = returnedChargeCodeId || selectedChargeName;

                        if (matchIndex !== -1) {
                            appArray[matchIndex] = Object.assign({}, appArray[matchIndex],
                                updatedChargeData);
                            console.log('Updated existing item in window.App array at index',
                                matchIndex, appArray[matchIndex]);
                        } else {
                            appArray.push(updatedChargeData);
                            console.log('Pushed new item into window.App array', updatedChargeData);
                        }

                        let $existingRow = $modalRow && $modalRow.length ? $modalRow : null;
                        if (!$existingRow || !$existingRow.length) {
                            const selectorId = (chargeRowData && (chargeRowData.Id || chargeRowData
                                .ChargeCodeId)) || returnedId || returnedChargeCodeId;
                            if (selectorId) {
                                $existingRow = $(`tr[data-charge-id="${selectorId}"]`).first();
                            }
                        }

                        let chargeName = updatedChargeData.ChargeName || updatedChargeData.ChargeCode ||
                            'Unknown';
                        if (isSecondary) {
                            chargeName += updatedChargeData.IsReimbursed ? ' (Reimbursed)' :
                                updatedChargeData.IsAccrued ? ' (Accrued)' : ' (Secondary)';
                        } else if (!updatedChargeData.IsManual) {
                            chargeName += ' (Auto)';
                        }

                        const $newRow = $('<tr>');
                        $newRow.attr('data-charge', JSON.stringify(updatedChargeData));
                        $newRow.attr('data-type', formData.RevenueOrCost || 'Revenue');
                        $newRow.attr('data-charge-id', updatedChargeData.Id || updatedChargeData
                            .ChargeCodeId || '');
                        $newRow.attr('data-is-secondary', !!isSecondary);

                        $newRow.append(`<td>${chargeName}</td>`);
                        $newRow.append(
                            `<td class="bill-to-party" data-party-code="${updatedChargeData.PartyCode || ''}">${updatedChargeData.PartyName || ''}</td>`
                        );
                        $newRow.append(`<td>${updatedChargeData.Remarks || ''}</td>`);
                        $newRow.append(
                            `<td class="optional-column text-end">${(parseFloat(updatedChargeData.Quantity) || 0).toFixed(2)}</td>`
                        );
                        $newRow.append(
                            `<td class="optional-column">${updatedChargeData.BasedOnCode || ''}</td>`
                        );
                        $newRow.append(
                            `<td class="optional-column">${updatedChargeData.BasedOnUOM || ''}</td>`
                        );
                        $newRow.append(
                            `<td class="optional-column text-end">${(parseFloat(updatedChargeData.EstChargeRate) || 0).toFixed(2)}</td>`
                        );
                        $newRow.append(`<td>${updatedChargeData.ChgCurr || ''}</td>`);
                        $newRow.append(
                            `<td class="text-end">${(parseFloat(updatedChargeData.EstChargeAmount) || 0).toFixed(2)}</td>`
                        );
                        $newRow.append(
                            `<td class="text-end">${(parseFloat(updatedChargeData.AmtInBaseCurr) || 0).toFixed(2)}</td>`
                        );
                        $newRow.append(`
                         <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                        <button class="btn btn-outline-primary edit-charge" title="${updatedChargeData.IsManual ? 'Edit' : 'Edit Bill to Party'}" data-edit-mode="${updatedChargeData.IsManual ? 'full' : 'bill-to-party'}">
                        <i class="mdi mdi-pencil"></i>
                        </button>
                        <button class="btn btn-outline-danger delete-charge" title="Delete">
                        <i class="mdi mdi-trash-can"></i>
                        </button>
                    </div>
                     </td>`);

                        if ($existingRow && $existingRow.length) {
                            $existingRow.replaceWith($newRow);
                        } else {
                            const tableSelector = (formData.RevenueOrCost || 'Revenue') === 'Revenue' ?
                                '#revenueTable tbody' : '#costTable tbody';
                            $(tableSelector).append($newRow);
                        }

                        (function recalcTotals() {
                            const revenueTotal = (window.App.revenue || []).reduce((s, i) => s + (
                                parseFloat(i.AmtInBaseCurr) || 0), 0);
                            const costTotal = (window.App.cost || []).reduce((s, i) => s + (
                                parseFloat(i.AmtInBaseCurr) || 0), 0);

                            $('#revenueTotal, #revenueTotalFooter').text(revenueTotal.toFixed(2));
                            $('#costTotal, #costTotalFooter').text(costTotal.toFixed(2));

                            const returnValue = revenueTotal - costTotal;
                            const percentage = costTotal <= 0 ? 0 : (returnValue / costTotal) * 100;
                            const $profitLossRow = $('tr.fs-4.border.bg-white');

                            if ($profitLossRow.length) {
                                $profitLossRow.find('th').html(returnValue > 0 ?
                                    '<span class="text-bold" style="color: green">PROFIT</span>' :
                                    '<span class="text-bold" style="color: red">LOSS</span>');
                                $profitLossRow.find('td:eq(0)').html(
                                    `<span class="text-bold" style="color: ${returnValue > 0 ? 'green' : 'red'}">${Math.abs(percentage).toFixed(2)}%</span>`
                                );
                                $profitLossRow.find('td:eq(1)').html(
                                    `<span class="text-bold" style="color: ${returnValue > 0 ? 'green' : 'red'}">${returnValue.toFixed(2)}</span>`
                                );
                            }
                        })();

                        Swal.fire({
                            title: 'Success',
                            text: updatedChargeData.IsManual ? 'Charge updated successfully.' :
                                'Bill to Party updated successfully.',
                            icon: 'success',
                            confirmButtonText: 'Okay'
                        }).then(() => {
                            $('#addChargesModal').modal('hide');
                        });
                    },
                    error: function(xhr) {
                        console.error('Edit Charge API error:', xhr);
                        let msg = 'Failed to update charge.';
                        try {
                            const parsed = xhr.responseJSON || (xhr.responseText && JSON.parse(xhr
                                .responseText));
                            msg = parsed && (parsed.Remark || parsed.message || parsed.error) ? (parsed
                                .Remark || parsed.message || parsed.error) : msg;
                        } catch (e) {}
                        Swal.fire({
                            title: 'Error',
                            text: msg,
                            icon: 'error',
                            confirmButtonText: 'Okay'
                        });
                    },
                    complete: function() {
                        $('#saveCharges, #saveAndAddMore').prop('disabled', false);
                        $('.overlay').hide();
                    }
                });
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

            // Collect all charges (manual and contract)
            function collectAllCharges() {
                console.log("📦 Collecting charges with null Id...");
                console.log("Raw window.App.revenue:", window.App.revenue);
                console.log("Raw window.App.cost:", window.App.cost);

                // 📌 Charge dictionary (expand as needed)
                const chargeDictionary = {
                    FSC: "Fuel Surcharge",
                    INC: "Insurance Charges",
                    AF: "AirFreight Import"
                    // add more...
                };

                // 🔎 Helper: map Code <-> Name
                function getChargeDetails(item) {
                    let code = item.ChargeCode || null;
                    let name = item.ChargeName || null;

                    // if only name is given → try to find code
                    if (!code && name) {
                        const foundCode = Object.keys(chargeDictionary)
                            .find(key => chargeDictionary[key].toLowerCase() === name.toLowerCase());
                        if (foundCode) code = foundCode;
                    }

                    // if only code is given → lookup name
                    if (code && !name) {
                        name = chargeDictionary[code] || code;
                    }

                    return {
                        code,
                        name
                    };
                }

                // Normalize UOM
                window.App.revenue = (window.App.revenue || []).map(item => ({
                    ...item,
                    BasedOnUOM: item.BasedOnUOM === 'KG' ? 'KGS' : item.BasedOnUOM
                }));
                window.App.cost = (window.App.cost || []).map(item => ({
                    ...item,
                    BasedOnUOM: item.BasedOnUOM === 'KG' ? 'KGS' : item.BasedOnUOM
                }));

                // ✅ Validation: check revenue charges for missing PartyCode
                const invalidRevenue = (window.App.revenue || [])
                    .filter(item => item.Id === null) // Only check unsaved charges
                    .filter(r => !r.PartyCode || r.PartyCode.trim() === '');

                if (invalidRevenue.length > 0) {
                    console.warn(`⚠️ ${invalidRevenue.length} revenue charges with null Id missing PartyCode.`);
                    return {
                        charges: [],
                        message: 'Add bill party to revenue charges first.'
                    };
                }

                // ✅ Validation: check cost charges for missing PartyCode
                const invalidCost = (window.App.cost || [])
                    .filter(item => item.Id === null) // Only check unsaved charges
                    .filter(c => !c.PartyCode || c.PartyCode.trim() === '');

                if (invalidCost.length > 0) {
                    console.warn(`⚠️ ${invalidCost.length} cost charges with null Id missing PartyCode.`);
                    return {
                        charges: [],
                        message: 'Add bill party to cost charges first.'
                    };
                }

                const charges = [
                    // 📌 Revenue charges (must have PartyCode, only null Id)
                    ...(window.App.revenue || [])
                    .filter(item => item.Id === null)
                    .map(item => {
                        const {
                            code,
                            name
                        } = getChargeDetails(item);
                        return {
                            Action: 'Add',
                            FITExpressChargeID: item.Id || null,
                            FitShipmentID: window.App.shipmentId,
                            PartyCode: item.PartyCode,
                            RevenueOrCost: 'Revenue',
                            ChargeType: item.IsManual ? 'Manual' : 'Contract',
                            ChargeCode: code,
                            ChargeName: name,
                            Quantity: parseFloat(item.Quantity) || 0,
                            Rate: parseFloat(item.EstChargeRate) || 0,
                            AmtInChgCurr: parseFloat(item.EstChargeAmount) || 0,
                            AmtInBaseCurr: parseFloat(item.BaseAmount) || parseFloat(item.AmtInBaseCurr) ||
                                0,
                            ExChangeRate: parseFloat(item.BaseExchRate) || 1,
                            ChgCurr: item.ChgCurr || (
                                item.EstChargeCurrencyId === '28F69677-E4F1-44A2-89E4-E8698433750E' ?
                                'KES' : 'USD'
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
                        };
                    }),

                    // 📌 Cost charges (must have PartyCode, only null Id)
                    ...(window.App.cost || [])
                    .filter(item => item.Id === null)
                    .map(item => {
                        const {
                            code,
                            name
                        } = getChargeDetails(item);
                        return {
                            Action: 'Add',
                            FITExpressChargeID: item.Id || null,
                            FitShipmentID: window.App.shipmentId,
                            PartyCode: item.PartyCode,
                            RevenueOrCost: 'Cost',
                            ChargeType: item.IsManual ? 'Manual' : 'Contract',
                            ChargeCode: code,
                            ChargeName: name,
                            Quantity: parseFloat(item.Quantity) || 0,
                            Rate: parseFloat(item.EstChargeRate) || 0,
                            AmtInChgCurr: parseFloat(item.EstChargeAmount) || 0,
                            AmtInBaseCurr: parseFloat(item.BaseAmount) || parseFloat(item.AmtInBaseCurr) ||
                                0,
                            ExChangeRate: parseFloat(item.BaseExchRate) || 1,
                            ChgCurr: item.ChgCurr || (
                                item.EstChargeCurrencyId === '28F69677-E4F1-44A2-89E4-E8698433750E' ?
                                'KES' : 'USD'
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
                        };
                    })
                ];

                console.log("➡️ Charges with null Id collected (manual and contract):", charges);
                return {
                    charges,
                    message: null
                };
            }

            function proceedWithBilling(id) {
                toggleProcessing('processing');

                bill(id)
                    .then(resp => {
                        console.log('Billing response:', resp);

                        if (resp.status) {
                            toggleProcessing('success');
                            Swal.fire({
                                title: resp.title || 'Success',
                                text: resp.message || 'Submitted successfully!',
                                icon: 'success',
                                confirmButtonText: 'Okay'
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            toggleProcessing('failed');
                            Swal.fire({
                                title: resp.title || 'Warning',
                                text: resp.message || 'Submission did not complete as expected.',
                                icon: 'warning',
                                confirmButtonText: 'Okay'
                            }).then(() => {
                                window.location.reload();
                            });
                        }
                    })
                    .catch(err => {
                        toggleProcessing('failed');
                        console.error('Billing error:', err);
                        Swal.fire({
                            title: 'Error',
                            text: 'Failed to process submission: ' + (err.responseJSON?.message || err
                                .statusText || 'Unknown error'),
                            icon: 'error',
                            confirmButtonText: 'Okay'
                        }).then(() => {
                            window.location.reload();
                        });
                    });
            }

            // Initially disable submit and show hint
            // $("#bill").prop("disabled", true);
            $("#bill-hint").show();

            $('#saveAllCharges').on('click', function() {
                console.log("💾 Save All Charges button clicked");
                const {
                    charges,
                    message
                } = collectAllCharges();

                if (message) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Missing Bill Party',
                        text: message,
                    });
                    return;
                }


                console.log(`🚀 Sending ${charges.length} charges to API...`);

                // 🔹 Show loader
                $('#loader').show();
                $('#saveAllCharges').prop('disabled', true); // prevent double-clicks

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
                                console.log("🔄 Reloading full page after saving charges...");
                                window.location.reload(); // ✅ Full page reload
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
                    })
                    .finally(() => {
                        // 🔹 Hide loader always at the end
                        $('#loader').hide();
                        $('#saveAllCharges').prop('disabled', false);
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

            // $('#bill').click(function() {
            //     let id = $('#billId').val();
            //     toggleProcessing('processing');
            //     let response = bill(id);

            //     response.then(resp => {
            //         console.log('Bill Response:', resp);
            //         if (resp.status) {
            //             toggleProcessing('success');
            //             Swal.fire({
            //                 title: resp.title,
            //                 text: resp.message,
            //                 icon: 'success',
            //                 confirmButtonText: 'Okay'
            //             }).then(() => {
            //                 window.location.reload();
            //             });
            //         } else {
            //             toggleProcessing('failed');
            //             Swal.fire({
            //                 title: resp.title,
            //                 text: resp.message,
            //                 icon: 'warning',
            //                 confirmButtonText: 'Okay'
            //             }).then(() => {
            //                 window.location.reload();
            //             });
            //         }
            //     }).catch(err => {
            //         toggleProcessing('failed');
            //         console.error('Bill Error:', err);
            //         Swal.fire({
            //             title: 'Error',
            //             text: 'Failed to process billing.',
            //             icon: 'error',
            //             confirmButtonText: 'Okay'
            //         }).then(() => {
            //             window.location.reload();
            //         });
            //     });
            // });

            $('#bill').click(function() {
                const billId = $('#billId').val();

                // Collect charges (same validation as the save button)
                const {
                    charges,
                    message
                } = collectAllCharges();

                if (message) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Missing Bill Party',
                        text: message,
                    });
                    return;
                }

                // If no charges to save → go straight to billing
                if (charges.length === 0) {
                    proceedWithBilling(billId);
                    return;
                }

                // There are charges → auto-save them first
                console.log(`Auto-saving ${charges.length} charge(s) before submitting...`);

                $('#loader').show();
                $('#bill').prop('disabled', true);
                $('#saveAllCharges').prop('disabled', true);

                const savePromises = charges.map((charge, i) => {
                    console.log(`Auto-saving charge ${i + 1}:`, charge);
                    return $.ajax({
                        url: '/api/add-manual-charge',
                        method: 'POST',
                        data: JSON.stringify(charge),
                        contentType: 'application/json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    }).then(res => {
                        console.log(`Auto-save success for charge ${i + 1}:`, res);
                        return res;
                    }).catch(err => {
                        console.error(`Auto-save failed for charge ${i + 1}:`, err);
                        throw err;
                    });
                });

                Promise.all(savePromises)
                    .then(responses => {
                        const allSuccessful = responses.every(res => res.Status === 'Success');

                        if (allSuccessful) {
                            console.log("All charges auto-saved → proceeding to bill");
                            // Optional: show a quick message
                            Swal.fire({
                                icon: 'info',
                                title: 'Charges Saved',
                                text: 'Charges saved successfully. Submitting now...',
                                timer: 1800,
                                showConfirmButton: false
                            });

                            proceedWithBilling(billId);
                        } else {
                            const errors = responses
                                .filter(res => res.Status !== 'Success')
                                .map(res => res.Remark || 'Unknown error')
                                .join('; ');
                            throw new Error(`Some charges failed: ${errors}`);
                        }
                    })
                    .catch(error => {
                        console.error("Auto-save failed:", error);
                        let errorMsg = error.responseJSON?.Remark || error.message || 'Unknown error';

                        Swal.fire({
                            icon: 'error',
                            title: 'Save Failed',
                            text: 'Could not save charges: ' + errorMsg,
                        });
                    })
                    .finally(() => {
                        $('#loader').hide();
                        $('#bill').prop('disabled', false);
                        $('#saveAllCharges').prop('disabled', false);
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
