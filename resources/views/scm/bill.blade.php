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
                                        @if (
                                            !(str_contains($shipmentData[3]->AddChargeRespond, 'Successfully') ||
                                                str_contains($shipmentData[3]->AddChargeRespond, 'Success')
                                            ))
                                            {{ $shipmentData[3]->AddChargeRespond == null ? 'Not Integrated' : 'Failed' }}
                                        @else
                                            Success
                                        @endif
                                    </td>
                                    <td>
                                        @if (str_contains($shipmentData[3]->FileRespondReceived, 'Success') ||
                                                str_contains($shipmentData[3]->FileRespondReceived, 'Successfully'))
                                            @if (
                                                !(str_contains($shipmentData[3]->AddChargeRespond, 'Successfully') ||
                                                    str_contains($shipmentData[3]->AddChargeRespond, 'Success')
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
                                            !(str_contains($shipmentData[3]->DocumentRespond, 'Successfully') ||
                                                str_contains($shipmentData[3]->DocumentRespond, 'Success')
                                            ))
                                            {{ $shipmentData[3]->DocumentRespond == null ? 'Not Integrated' : 'Failed' }}
                                        @else
                                            Success
                                        @endif
                                    </td>
                                    <td>
                                        @if (str_contains($shipmentData[3]->AddChargeRespond, 'Successfully') ||
                                                str_contains($shipmentData[3]->AddChargeRespond, 'Success'))
                                            @if (
                                                !(str_contains($shipmentData[3]->DocumentRespond, 'Successfully') ||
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
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed rounded" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                BILLING HEADER
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse show"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body table-responsive">
                                <table class="table table-striped table-sm">
                                    <tbody>
                                        <tr>
                                            <th>Client Name</th>
                                            <td>{{ $shipmentData[1]->CompanyName }}</td>
                                            <th>Code</th>
                                            <td>{{ $shipmentData[1]->UPSCode }}</td>
                                        </tr>
                                        <tr>
                                            <th>Bill Party</th>
                                            <td>{{ $shipmentData[0]->BillTo }}</td>
                                            <th>Code</th>
                                            <td>{{ $shipmentData[0]->BillToPartyCode }}</td>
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
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                REVENUE <span class="ms-3" id="revenueTotal">{{ $revenue_total }}</span>
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <table class="table table-striped table-sm" id="revenueTable">
                                    <tbody>
                                        @foreach ($revenue as $item)
                                            <tr data-charge='@json($item)' data-type="Revenue"
                                                data-charge-id="{{ $item->Id ?? ($item->ChargeID ?? '') }}">
                                                <th>{{ $item->ChargeName }}</th>
                                                <td class="text-end">{{ number_format($item->BaseAmount, 2) }}</td>
                                                <td>
                                                    <!-- Placeholder: Replace with actual manual charge condition -->
                                                    @if ($item->IsManual ?? false)
                                                        <button class="btn btn-sm btn-primary edit-charge"
                                                            title="Edit Charge">
                                                            <i class="mdi mdi-pencil"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-danger delete-charge"
                                                            title="Delete Charge">
                                                            <i class="mdi mdi-trash-can"></i>
                                                        </button>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                        <tr>
                                            <th class="text-uppercase">Total Revenue</th>
                                            <td class="fs-4 text-end" id="revenueTotalFooter">
                                                {{ number_format($revenue_total, 2) }}</td>
                                            <td></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Cost Accordion -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                COST <span class="ms-5" id="costTotal">{{ $cost_total }}</span>
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <table class="table table-striped table-sm" id="costTable">
                                    <tbody>
                                        @foreach ($cost as $item)
                                            <tr data-charge='@json($item)' data-type="Cost"
                                                data-charge-id="{{ $item->Id ?? ($item->ChargeID ?? '') }}">
                                                <th>{{ $item->ChargeName }}</th>
                                                <td class="text-end">{{ number_format($item->BaseAmount, 2) }}</td>
                                                <td>
                                                    <!-- Placeholder: Replace with actual manual charge condition -->
                                                    @if ($item->IsManual ?? false)
                                                        <button class="btn btn-sm btn-primary edit-charge"
                                                            title="Edit Charge">
                                                            <i class="mdi mdi-pencil"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-danger delete-charge"
                                                            title="Delete Charge">
                                                            <i class="mdi mdi-trash-can"></i>
                                                        </button>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                        <tr>
                                            <th class="text-uppercase">Total Cost</th>
                                            <td class="fs-4 text-end" id="costTotalFooter">
                                                {{ number_format($cost_total, 2) }}</td>
                                            <td></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <br>
                    <div class="row">
                        <div class="col-md-6">
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                data-bs-target="#addChargesModal">
                                Add Charges <i class="mdi mdi-plus"></i>
                            </button>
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
                                            Show All Sections <i class="mdi mdi-eye"></i>
                                        </button>
                                        @if (!str_contains($shipmentData[3]->FileRespondReceived, 'Success'))
                                            <button class="btn btn-outline-success btn-sm" id="bill">
                                                {{ $shipmentData[3] ? (str_contains($shipmentData[3]->FileRespondReceived, 'Success') ? 'Retrigger' : 'Submit') : 'Submit' }}
                                                <i class="mdi mdi-check-all"></i>
                                            </button>
                                        @endif
                                    </td>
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
                        <h2 class="modal-title" id="addChargesModalLabel">Add Charges</h2>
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

            // Initialize autocompletes and dropdowns when modal is shown
            $('#addChargesModal').on('shown.bs.modal', function() {
                console.log('addChargesModal shown event triggered');
                if (!window.App.authUser.userId) {
                    Swal.fire({
                        title: 'Error',
                        text: 'You must be logged in to add charges. Please log in and try again.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    }).then(() => {
                        $('#addChargesModal').modal('hide');
                        window.location.href = '/login';
                    });
                    return;
                }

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

                // Toggle checkbox visibility based on chargeType
 $('input[name="chargeType"]').on('change', function () {
    const chargeType = $(this).val();

    // Corrected logic based on your requirement:
    $('#isAccrued').closest('.form-check').toggle(chargeType === 'revenue');
    $('#isReimbursed').closest('.form-check').toggle(chargeType === 'cost');

}).trigger('change');

 // Trigger on modal open to set initial state

                // Populate Currency dropdown
                $.ajax({
                    url: '/api/currencies',
                    method: 'GET',
                    data: {
                        officeId: getOfficeId().officeId
                    },
                    dataType: 'json',
                    success: function(data) {
                        console.log('Currency API Response:', data);
                        const $dropdown = $('#rateCurrency');
                        $dropdown.empty().append('<option value="">Select</option>');
                        if (Array.isArray(data) && data.length > 0) {
                            currencyMap = {}; // Reset currencyMap
                            data.forEach(currency => {
                                currencyMap[currency.CurrencyCode] = currency
                                    .CurrencyID;
                                $dropdown.append(
                                    `<option value="${currency.CurrencyID}" data-code="${currency.CurrencyCode}">${currency.CurrencyCode}</option>`
                                );
                            });
                            console.log('Currency map updated:', currencyMap);
                            // Trigger change if in edit mode and currency is pre-selected
                            if ($('#addChargesModal').data('edit-mode') && $('#rateCurrency')
                                .val()) {
                                $('#rateCurrency').trigger('change');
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
                            currencyMap['KES'] = '28F69677-E4F1-44A2-89E4-E8698433750E';
                        }
                    },
                    error: function(xhr) {
                        console.error('Currency API Error:', xhr.responseJSON);
                        Swal.fire({
                            title: 'Error',
                            text: xhr.responseJSON?.error ||
                                'Error fetching currencies.',
                            icon: 'error',
                            confirmButtonText: 'Okay'
                        });
                    }
                });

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
                        $('#description').val(ui.item.name);
                        $('#taxApplicable').val(ui.item.vat ? parseFloat(ui.item.vat.split('@')[
                            1]) || 0 : 0);

                        const currencyCode = ui.item.currency;
                        const currencyId = currencyMap[currencyCode];
                        if (currencyId && $('#rateCurrency option[value="' + currencyId + '"]')
                            .length > 0) {
                            $('#rateCurrency').val(currencyId);
                            console.log('Set rateCurrency to:', currencyId,
                                'for currency code:', currencyCode);
                            $('#rateCurrency').trigger('change');
                        } else {
                            console.warn('Currency not found for:', currencyCode);
                            $('#rateCurrency').val('');
                            Swal.fire({
                                title: 'Warning',
                                text: `Currency ${currencyCode} not available. Please select a currency manually.`,
                                icon: 'warning',
                                confirBmuttonText: 'Okay'
                            });
                        }
                        return false;
                    },
                    minLength: 1,
                    delay: 300
                }).on('focus', function() {
                    $(this).autocomplete('search', $(this).val());
                });

                // Bill To Party Autocomplete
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
                                    response(data.map(item => ({
                                        label: item.Code + ' - ' +
                                            item.Name,
                                        value: item.Name,
                                        code: item.Code
                                    })));
                                } else {
                                    Swal.fire({
                                        title: 'Error',
                                        text: data.error ||
                                            'No legal entities found.',
                                        icon: 'error'
                                    });
                                    response([]);
                                }
                            },
                            error: function(xhr) {
                                console.error('Legal Entities API Error:', xhr
                                    .responseJSON);
                                response([]);
                            }
                        });
                    },
                    select: function(event, ui) {
                        $('#billToParty').val(ui.item.value);
                        $('#billToPartyCode').val(ui.item.code);
                        return false;
                    },
                    minLength: 1,
                    delay: 300
                }).on('focus', function() {
                    $(this).autocomplete('search', $(this).val());
                }).on('change', function() {
                    if (!$(this).val()) {
                        $('#billToPartyCode').val('');
                    }
                });

                // Populate Based On dropdown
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

                $.ajax({
                    url: '/api/chargecode-based-on',
                    method: 'GET',
                    data: {
                        officeCode: officeCode
                    },
                    dataType: 'json',
                    success: function(data) {
                        console.log('Based On Response:', data);
                        const $basedOn = $('#basedOn');
                        $basedOn.empty().append('<option value="">Select</option>');
                        if (Array.isArray(data) && data.length > 0) {
                            data.forEach(item => {
                                $basedOn.append($('<option></option>').val(item.Code)
                                    .text(item.Name));
                            });
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: data.error || 'No based on options found.',
                                icon: 'error'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Based On API Error:', xhr.responseJSON);
                        Swal.fire({
                            title: 'Error',
                            text: xhr.responseJSON?.error ||
                                'Error fetching based on options.',
                            icon: 'error'
                        });
                    }
                });

                // Fetch exchange rate when currency changes
                $('#rateCurrency').on('change', function() {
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
                    $('#basedOn').on('change', function() {
                        const basedOnValue = $(this).val();
                        const $basedOn2 = $('#basedOn2');

                        if (!basedOnValue) {
                            $basedOn2.empty().append('<option value="">Select</option>');
                            return;
                        }

                        $.ajax({
                            url: '/api/uom',
                            method: 'GET',
                            data: {
                                basedOn: basedOnValue
                            },
                            dataType: 'json',
                            success: function(data) {
                                console.log('UOM Response:', data);
                                $basedOn2.empty().append(
                                    '<option value="">Select</option>');
                                if (Array.isArray(data) && data.length > 0) {
                                    $.each(data, function(index, item) {
                                        $basedOn2.append($('<option></option>')
                                            .val(item.code).text(item.name));
                                    });
                                    $basedOn2.prop('disabled', false);
                                    console.log('UOM options loaded:', data);
                                } else {
                                    $basedOn2.prop('disabled', true);
                                    console.log('No UOMs found for selected Based On');
                                }
                            },
                            error: function(xhr) {
                                console.error('UOM API Error:', xhr.responseJSON);
                                Swal.fire({
                                    title: 'Error',
                                    text: xhr.responseJSON?.error ||
                                        'Error fetching UOMs.',
                                    icon: 'error'
                                });
                                $basedOn2.empty().append(
                                    '<option value="">Select</option>').prop(
                                    'disabled', true);
                            }
                        });
                    });

                    if ($('#basedOn').val()) {
                        $('#basedOn').trigger('change');
                    }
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

                    $('#amount').val(amount.toFixed(2));
                    $('#amountInBaseCurrency').val(amountInBaseCurrency.toFixed(2));
                }

                $('#quantity, #rate, #exchangeRate').on('input change', calculateAmounts);
            });

            // Reset form on modal close
            $('#addChargesModal').on('hidden.bs.modal', function() {
                console.log('Modal hidden, resetting form');
                $('#addChargesForm')[0].reset();
                $('#chargeId').val('');
                $('#chargeCode').val('');
                $('#billToParty').val('');
                $('#billToPartyCode').val('');
                $('#description').val('');
                $('#taxApplicable').val('');
                $('#rateCurrency').val('');
                $('#exchangeRate').val('1.000000');
                $('#amount').val('0.00');
                $('#amountInBaseCurrency').val('0.00');
                $('#remark').val('');
                $('#basedOn').val('');
                $('#basedOn2').val('');
                $('#isReimbursed').prop('checked', false).css('display', 'none');
                $('#isAccrued').prop('checked', false).css('display', 'none');
                $('#addChargesModalLabel').text('Add Charges');
                $('#addChargesModal').data('edit-mode', false);
                $('#saveAndAddMore').prop('disabled', false);
                $('#saveCharges').off('click').on('click', function() {
                    console.log('Save Charges button clicked');
                    addCharge(false);
                });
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

            // Update accordion UI
            function updateAccordionUI(chargeData, chargeType, isSecondary = false, isReimbursed = false,
                isAccrued = false) {
                const tableId = chargeType === 'Revenue' ? '#revenueTable' : '#costTable';
                const totalId = chargeType === 'Revenue' ? '#revenueTotal' : '#costTotal';
                const totalFooterId = chargeType === 'Revenue' ? '#revenueTotalFooter' : '#costTotalFooter';

                // Determine charge name with suffix
                let chargeName = chargeData.ChargeName || chargeData.ChargeCode;
                if (isReimbursed) chargeName += ' (Reimbursed)';
                if (isAccrued) chargeName += ' (Accrued)';

                // Append new charge to the table
                const $tableBody = $(`${tableId} tbody`);
                const $totalRow = $tableBody.find('tr:last');
                const chargeRow = `
                <tr data-charge='${JSON.stringify(chargeData)}' data-type="${chargeType}" data-charge-id="${chargeData.Id || ''}" data-is-secondary="${isSecondary}">
                    <th>${chargeName}</th>
                    <td class="text-end">${parseFloat(chargeData.AmtInBaseCurr).toFixed(2)}</td>
                    <td>
                        <button class="btn btn-sm btn-primary edit-charge" title="Edit Charge" ${isSecondary ? 'style="display: none;"' : ''}>
                            <i class="mdi mdi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-danger delete-charge" title="Delete Charge" ${isSecondary ? 'style="display: none;"' : ''}>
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

                // Generate a single ChargeID for both primary and secondary charges
                const chargeId = generateUUID();

                const formData = {
                    Action: 'Add',
                    ChargeID: chargeId,
                    FitShipmentID: window.App.shipmentId,
                    PartyCode: $('#billToPartyCode').val(),
                    RevenueOrCost: chargeType.charAt(0).toUpperCase() + chargeType.slice(1).toLowerCase(),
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

                console.log('addCharge formData:', formData);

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
                        text: 'Bill To Party Code cannot be blank.',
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

                // Function to submit charge
                function submitCharge(chargeData, isSecondary = false, callback) {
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
                                // Update UI with new charge
                                updateAccordionUI({
                                        Id: response.OutChargeID,
                                        ChargeName: $('#description').val() || chargeData
                                            .ChargeCode,
                                        ChargeCode: chargeData.ChargeCode,
                                        AmtInBaseCurr: chargeData.AmtInBaseCurr,
                                        PartyCode: chargeData.PartyCode,
                                        PartyName: $('#billToParty').val(),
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

                    // If isReimbursed or isAccrued, submit secondary charge
                    if (isReimbursed || isAccrued) {
                        const secondaryFormData = {
                            ...formData
                        };
                        secondaryFormData.RevenueOrCost = isReimbursed ? 'Revenue' : 'Cost';
                        secondaryFormData.IsReimbursed = isReimbursed;
                        secondaryFormData.IsAccrued = isAccrued;
                        submitCharge(secondaryFormData, true, function(secondaryResponse) {
                            if (secondaryResponse) {
                                Swal.fire({
                                    title: 'Success',
                                    text: `Primary and secondary (${isReimbursed ? 'Revenue' : 'Cost'}) charges added successfully.`,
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
                                        $('#addChargesModal').modal('show');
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
                                $('#addChargesModal').modal('show');
                            }
                        });
                    }
                });
            }

            // Delete Charge
            $(document).on('click', '.delete-charge', function() {
                const $row = $(this).closest('tr');
                const chargeData = $row.data('charge');
                const chargeType = $row.data('type');
                const chargeId = $row.data('charge-id');

                if (!chargeId || !window.App.shipmentId) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Missing Charge ID or Shipment ID.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }

                if ($row.data('is-secondary')) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Secondary charges (Reimbursed or Accrued) cannot be deleted independently. Delete the primary charge to remove both.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Confirm Delete',
                    text: `Are you sure you want to delete the charge "${chargeData.ChargeName || chargeData.ChargeCode || 'Unknown'}"? This will also delete any associated ${chargeType === 'Revenue' ? 'Accrued Cost' : 'Reimbursed Revenue'} charge.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Delete',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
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
                                    Swal.fire({
                                        title: 'Success',
                                        text: response.Remark ||
                                            'Charge(s) deleted successfully.',
                                        icon: 'success',
                                        confirmButtonText: 'Okay'
                                    }).then(() => {
                                        // Remove the primary charge row
                                        $row.remove();

                                        // Remove the secondary charge row (if exists)
                                        const secondaryTableId = chargeType ===
                                            'Revenue' ? '#costTable' :
                                            '#revenueTable';
                                        const $secondaryRow = $(
                                            `${secondaryTableId} tbody tr[data-charge-id="${chargeId}"]`
                                        );
                                        if ($secondaryRow.length) {
                                            $secondaryRow.remove();
                                        }

                                        // Update totals for primary table
                                        const tableId = chargeType ===
                                            'Revenue' ? '#revenueTable' :
                                            '#costTable';
                                        const totalId = chargeType ===
                                            'Revenue' ? '#revenueTotal' :
                                            '#costTotal';
                                        const totalFooterId = chargeType ===
                                            'Revenue' ? '#revenueTotalFooter' :
                                            '#costTotalFooter';
                                        let currentTotal = parseFloat($(totalId)
                                            .text().replace(/,/g, '')) || 0;
                                        currentTotal -= parseFloat(chargeData
                                            .AmtInBaseCurr) || 0;
                                        $(totalId).text(currentTotal.toFixed(
                                            2));
                                        $(totalFooterId).text(currentTotal
                                            .toFixed(2));

                                        // Update totals for secondary table if secondary row was removed
                                        if ($secondaryRow.length) {
                                            const secondaryTotalId =
                                                chargeType === 'Revenue' ?
                                                '#costTotal' : '#revenueTotal';
                                            const secondaryTotalFooterId =
                                                chargeType === 'Revenue' ?
                                                '#costTotalFooter' :
                                                '#revenueTotalFooter';
                                            let secondaryTotal = parseFloat($(
                                                    secondaryTotalId).text()
                                                .replace(/,/g, '')) || 0;
                                            secondaryTotal -= parseFloat(
                                                    chargeData.AmtInBaseCurr) ||
                                                0;
                                            $(secondaryTotalId).text(
                                                secondaryTotal.toFixed(2));
                                            $(secondaryTotalFooterId).text(
                                                secondaryTotal.toFixed(2));
                                        }

                                        // Update profit/loss
                                        const revenueTotal = parseFloat($(
                                                '#revenueTotal').text()
                                            .replace(/,/g, '')) || 0;
                                        const costTotal = parseFloat($(
                                                '#costTotal').text()
                                            .replace(/,/g, '')) || 0;
                                        const returnValue = revenueTotal -
                                            costTotal;
                                        const percentage = costTotal <= 0 ? 0 :
                                            (returnValue / costTotal) * 100;

                                        const $profitLossRow = $(
                                            'tr.fs-4.border.bg-white');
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

            // Edit Charge
            $(document).on('click', '.edit-charge', function() {
                const $row = $(this).closest('tr');
                const chargeData = $row.data('charge');
                const chargeType = $row.data('type');
                const chargeId = $row.data('charge-id');

                console.log('Edit Charge Data:', chargeData);

                if (!chargeId || !window.App.shipmentId) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Missing Charge ID or Shipment ID.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }

                if ($row.data('is-secondary')) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Secondary charges (Reimbursed or Accrued) cannot be edited independently. Edit the primary charge instead.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }

                // Set edit mode
                $('#addChargesModal').data('edit-mode', true);
                $('#addChargesModal').data('charge-row', $row);
                $('#addChargesModal').data('charge-type', chargeType);
                $('#addChargesModalLabel').text('Edit Charge');
                $('#saveAndAddMore').prop('disabled', true);

                // Populate form fields
                $('#chargeId').val(chargeId);
                $('#chargeCode').val(chargeData.ChargeCode || '');
                $('#description').val(chargeData.ChargeName ? chargeData.ChargeName.replace(
                    / \(Reimbursed\)| \(Accrued\)/, '') : '');
                $('#billToParty').val(chargeData.PartyName || '');
                $('#billToPartyCode').val(chargeData.PartyCode || '');
                $('#quantity').val(chargeData.Quantity || 0);
                $('#rate').val(chargeData.EstChargeRate || 0);
                $('#amount').val(chargeData.EstChargeAmount || 0);
                $('#amountInBaseCurrency').val(chargeData.AmtInBaseCurr || 0);
                $('#exchangeRate').val(chargeData.BaseExchRate || 1);
                $('#basedOn').val(chargeData.BasedOnCode || '');
                $('#basedOn2').val(chargeData.BasedOnUOM || '');
                $('#remark').val(chargeData.Remarks || '');
                $('#taxApplicable').val(chargeData.VAT ? parseFloat(chargeData.VAT.split('@')[1]) || 0 : 0);
                $(`input[name="chargeType"][value="${chargeType.toLowerCase()}"]`).prop('checked', true);
                $('#isReimbursed').prop('checked', chargeData.IsReimbursed || false);
                $('#isAccrued').prop('checked', chargeData.IsAccrued || false);

                // Trigger chargeType change to set checkbox visibility
                $('input[name="chargeType"]').trigger('change');

                // Open modal
                $('#addChargesModal').modal('show');

                // Set currency after modal is shown
                $('#addChargesModal').one('shown.bs.modal', function() {
                    if (chargeData.ChgCurr && currencyMap[chargeData.ChgCurr]) {
                        $('#rateCurrency').val(currencyMap[chargeData.ChgCurr]);
                        $('#rateCurrency').trigger('change');
                    } else {
                        $('#rateCurrency').val('');
                        console.warn('Currency not found for ChgCurr:', chargeData.ChgCurr);
                        Swal.fire({
                            title: 'Warning',
                            text: `Currency ${chargeData.ChgCurr || 'unknown'} not available. Please select a currency.`,
                            icon: 'warning',
                            confirmButtonText: 'Okay'
                        });
                    }
                    $('#basedOn').trigger('change');
                });

                // Update Save button
                $('#saveCharges').off('click').on('click', function() {
                    console.log('Save Charges (Edit) button clicked');
                    editCharge();
                });
            });

            // Edit Charge Function
            function editCharge() {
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

                const formData = {
                    Action: 'Edit',
                    ChargeID: $('#chargeId').val(),
                    FitShipmentID: window.App.shipmentId,
                    PartyCode: $('#billToPartyCode').val(),
                    RevenueOrCost: chargeType.charAt(0).toUpperCase() + chargeType.slice(1).toLowerCase(),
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

                // Client-side validation
                if (!formData.ChargeID) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Charge ID cannot be blank.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }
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
                        text: 'Bill To Party Code cannot be blank.',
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

                // Function to submit charge
                function submitCharge(chargeData, isSecondary = false, callback) {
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

                // Check if secondary charge exists
                const secondaryTableId = chargeType === 'Revenue' ? '#costTable' : '#revenueTable';
                const $secondaryRow = $(`${secondaryTableId} tbody tr[data-charge-id="${formData.ChargeID}"]`);
                const secondaryExists = $secondaryRow.length > 0;

                // Submit primary charge
                submitCharge(formData, false, function(primaryResponse) {
                    if (!primaryResponse) return;

                    // Update primary charge row
                    const $row = $('#addChargesModal').data('charge-row');
                    const chargeType = $('#addChargesModal').data('charge-type');
                    const oldAmount = parseFloat($row.data('charge').AmtInBaseCurr) || 0;

                    $row.data('charge', {
                        Id: formData.ChargeID,
                        ChargeCode: formData.ChargeCode,
                        ChargeName: $('#description').val() || formData.ChargeCode,
                        AmtInBaseCurr: formData.AmtInBaseCurr,
                        PartyCode: formData.PartyCode,
                        PartyName: $('#billToParty').val(),
                        Quantity: formData.Quantity,
                        EstChargeRate: formData.Rate,
                        EstChargeAmount: formData.AmtInChgCurr,
                        BaseExchRate: formData.ExChangeRate,
                        ChgCurr: formData.ChgCurr,
                        BasedOnCode: formData.BasedOnCode,
                        BasedOnUOM: formData.BasedOnUOM,
                        Remarks: formData.ChargeRemark,
                        IsManual: true,
                        IsReimbursed: formData.IsReimbursed,
                        IsAccrued: formData.IsAccrued
                    });
                    $row.find('th').text(($('#description').val() || formData.ChargeCode) +
                        (formData.IsReimbursed ? ' (Reimbursed)' : formData.IsAccrued ? ' (Accrued)' :
                            ''));
                    $row.find('td:eq(0)').text(parseFloat(formData.AmtInBaseCurr).toFixed(2));

                    // Update primary totals
                    const tableId = chargeType === 'Revenue' ? '#revenueTable' : '#costTable';
                    const totalId = chargeType === 'Revenue' ? '#revenueTotal' : '#costTotal';
                    const totalFooterId = chargeType === 'Revenue' ? '#revenueTotalFooter' :
                        '#costTotalFooter';
                    let currentTotal = parseFloat($(totalId).text().replace(/,/g, '')) || 0;
                    currentTotal = currentTotal - oldAmount + parseFloat(formData.AmtInBaseCurr);
                    $(totalId).text(currentTotal.toFixed(2));
                    $(totalFooterId).text(currentTotal.toFixed(2));

                    // Handle secondary charge
                    if (isReimbursed || isAccrued) {
                        const secondaryFormData = {
                            ...formData
                        };
                        secondaryFormData.RevenueOrCost = isReimbursed ? 'Revenue' : 'Cost';
                        if (secondaryExists) {
                            // Update existing secondary charge
                            submitCharge(secondaryFormData, true, function(secondaryResponse) {
                                if (secondaryResponse) {
                                    $secondaryRow.data('charge', {
                                        Id: formData.ChargeID,
                                        ChargeCode: formData.ChargeCode,
                                        ChargeName: $('#description').val() || formData
                                            .ChargeCode,
                                        AmtInBaseCurr: formData.AmtInBaseCurr,
                                        PartyCode: formData.PartyCode,
                                        PartyName: $('#billToParty').val(),
                                        Quantity: formData.Quantity,
                                        EstChargeRate: formData.Rate,
                                        EstChargeAmount: formData.AmtInChgCurr,
                                        BaseExchRate: formData.ExChangeRate,
                                        ChgCurr: formData.ChgCurr,
                                        BasedOnCode: formData.BasedOnCode,
                                        BasedOnUOM: formData.BasedOnUOM,
                                        Remarks: formData.ChargeRemark,
                                        IsManual: true,
                                        IsReimbursed: formData.IsReimbursed,
                                        IsAccrued: formData.IsAccrued
                                    });
                                    $secondaryRow.find('th').text(($('#description').val() ||
                                            formData.ChargeCode) +
                                        (isReimbursed ? ' (Reimbursed)' : ' (Accrued)'));
                                    $secondaryRow.find('td:eq(0)').text(parseFloat(formData
                                        .AmtInBaseCurr).toFixed(2));

                                    // Update secondary totals
                                    const secondaryTotalId = chargeType === 'Revenue' ?
                                        '#costTotal' : '#revenueTotal';
                                    const secondaryTotalFooterId = chargeType === 'Revenue' ?
                                        '#costTotalFooter' : '#revenueTotalFooter';
                                    let secondaryTotal = parseFloat($(secondaryTotalId).text()
                                        .replace(/,/g, '')) || 0;
                                    secondaryTotal = secondaryTotal - oldAmount + parseFloat(
                                        formData.AmtInBaseCurr);
                                    $(secondaryTotalId).text(secondaryTotal.toFixed(2));
                                    $(secondaryTotalFooterId).text(secondaryTotal.toFixed(2));

                                    Swal.fire({
                                        title: 'Success',
                                        text: 'Primary and secondary charges updated successfully.',
                                        icon: 'success',
                                        confirmButtonText: 'Okay'
                                    }).then(() => {
                                        $('#addChargesModal').modal('hide');
                                    });
                                }
                            });
                        } else {
                            // Add new secondary charge
                            submitCharge(secondaryFormData, true, function(secondaryResponse) {
                                if (secondaryResponse) {
                                    Swal.fire({
                                        title: 'Success',
                                        text: 'Primary and secondary charges updated successfully.',
                                        icon: 'success',
                                        confirmButtonText: 'Okay'
                                    }).then(() => {
                                        $('#addChargesModal').modal('hide');
                                    });
                                }
                            });
                        }
                    } else if (secondaryExists) {
                        // Delete existing secondary charge if isReimbursed/isAccrued is unchecked
                        $.ajax({
                            url: '/api/add-manual-charge',
                            method: 'POST',
                            data: {
                                Action: 'Delete',
                                ChargeID: formData.ChargeID,
                                FitShipmentID: window.App.shipmentId,
                                UserID: window.App.authUser.userId
                            },
                            dataType: 'json',
                            success: function(response) {
                                if (response.Status === 'Success') {
                                    $secondaryRow.remove();
                                    const secondaryTotalId = chargeType === 'Revenue' ?
                                        '#costTotal' : '#revenueTotal';
                                    const secondaryTotalFooterId = chargeType === 'Revenue' ?
                                        '#costTotalFooter' : '#revenueTotalFooter';
                                    let secondaryTotal = parseFloat($(secondaryTotalId).text()
                                        .replace(/,/g, '')) || 0;
                                    secondaryTotal -= parseFloat(formData.AmtInBaseCurr) || 0;
                                    $(secondaryTotalId).text(secondaryTotal.toFixed(2));
                                    $(secondaryTotalFooterId).text(secondaryTotal.toFixed(2));

                                    Swal.fire({
                                        title: 'Success',
                                        text: 'Primary charge updated and secondary charge deleted.',
                                        icon: 'success',
                                        confirmButtonText: 'Okay'
                                    }).then(() => {
                                        $('#addChargesModal').modal('hide');
                                    });
                                } else {
                                    Swal.fire({
                                        title: 'Error',
                                        text: response.Remark ||
                                            'Failed to delete secondary charge.',
                                        icon: 'error',
                                        confirmButtonText: 'Okay'
                                    });
                                }
                            },
                            error: function(xhr) {
                                console.error('Delete Secondary Charge API Error:', xhr
                                    .responseJSON);
                                Swal.fire({
                                    title: 'Error',
                                    text: xhr.responseJSON?.Remark || xhr.responseJSON
                                        ?.error ||
                                        'Failed to delete secondary charge.',
                                    icon: 'error',
                                    confirmButtonText: 'Okay'
                                });
                            }
                        });
                    } else {
                        Swal.fire({
                            title: 'Success',
                            text: 'Charge updated successfully.',
                            icon: 'success',
                            confirmButtonText: 'Okay'
                        }).then(() => {
                            $('#addChargesModal').modal('hide');
                        });
                    }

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

            // Billing function
            function bill(id) {
                return $.ajax({
                    url: `/push-scm/` + id,
                    type: 'POST',
                    data: {
                        'revenue': @json($revenue ?? []),
                        'cost': @json($cost ?? [])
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
