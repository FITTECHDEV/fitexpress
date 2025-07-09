@extends('layouts.app')

@section('title', 'SCM Dashboard')

@section('styles')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://code.jquery.com/ui/1.13.2/themes/smoothness/jquery-ui.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        .accordion-button {
            color: white;
            background-color: rgb(68, 114, 196);
        }

        .modal-lg {
            max-width: 900px;
        }

        .modal-body {
            max-height: calc(100vh - 170px);
            overflow-y: auto;
            margin-bottom: 0 !important;
            padding: 0.4rem;
            margin-top: 0.1rem;
        }

        .modal-content {
            max-height: 90vh;
            overflow: auto;
        }

        .modal.fade .modal-dialog {
            display: block;
            margin: 8px auto;
        }

        .modal-header {
            padding: 0.15rem 0.5rem;
            margin-bottom: 0.1rem;
        }

        .modal-footer {
            padding: 0.15rem 0.5rem;
            margin-top: 0.1rem;
            margin-bottom: 0;
        }

        .modal-title {
            font-size: 1rem;
        }

        .form-label {
            font-size: 0.8rem;
            margin-bottom: 0.15rem;
        }

        .form-control,
        .form-select {
            font-size: 0.85rem;
            padding: 0.25rem;
            height: auto;
        }

        .mb-3 {
            margin-bottom: 0.4rem !important;
        }

        .form-check {
            margin-bottom: 0.3rem;
        }

        .form-check-label {
            font-size: 0.8rem;
        }

        .text-muted {
            font-size: 0.75rem;
        }

        .btn {
            font-size: 0.8rem;
            padding: 0.2rem 0.4rem;
        }

        @media (max-height: 720px) {
            .modal-body {
                max-height: calc(100vh - 150px);
                padding: 0.3rem;
                margin-top: 0.05rem;
            }

            .modal-header {
                padding: 0.1rem 0.4rem;
                margin-bottom: 0.05rem;
            }

            .modal-footer {
                padding: 0.1rem 0.4rem;
                margin-top: 0.05rem;
            }

            .modal-title {
                font-size: 0.9rem;
            }

            .form-label {
                font-size: 0.75rem;
            }

            .form-control,
            .form-select {
                font-size: 0.8rem;
                padding: 0.2rem;
            }

            .mb-3 {
                margin-bottom: 0.3rem !important;
            }

            .form-check-label {
                font-size: 0.75rem;
            }

            .btn {
                font-size: 0.75rem;
                padding: 0.15rem 0.3rem;
            }

            .text-muted {
                font-size: 0.7rem;
            }
        }

        .ui-autocomplete {
            position: absolute !important;
            z-index: 9999 !important;
            max-height: 200px;
            overflow-y: auto;
            background-color: #fff !important;
            border: 1px solid #ccc !important;
            list-style: none;
            padding: 0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .ui-autocomplete .ui-menu-item {
            padding: 5px 10px;
            cursor: pointer;
            font-size: 0.85rem;
        }

        .ui-autocomplete .ui-menu-item:hover,
        .ui-autocomplete .ui-state-active {
            background-color: #f0f0f0 !important;
            color: #000 !important;
        }
    </style>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="card card-body text-center">
                <a target="_blank" href="{{ URL::signedRoute('shipment.show', [$shipmentData[0]->Id]) }}"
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
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                REVENUE <span class="ms-3">{{ $revenue_total }}</span>
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <table class="table table-striped table-sm">
                                    <tbody>
                                        @foreach ($revenue as $item)
                                            <tr>
                                                <th>{{ $item->ChargeName }}</th>
                                                <td class="text-end">{{ number_format($item->BaseAmount, 2) }}</td>
                                            </tr>
                                        @endforeach
                                        <tr>
                                            <th class="text-uppercase">Total Revenue</th>
                                            <td class="fs-4 text-end">{{ number_format($revenue_total, 2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                COST <span class="ms-5">{{ $cost_total }}</span>
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <table class="table table-striped table-sm">
                                    <tbody>
                                        @foreach ($cost as $item)
                                            <tr>
                                                <th>{{ $item->ChargeName }}</th>
                                                <td class="text-end">{{ number_format($item->BaseAmount, 2) }}</td>
                                            </tr>
                                        @endforeach
                                        <tr>
                                            <th class="text-uppercase">Total Cost</th>
                                            <td class="fs-4 text-end">{{ number_format($cost_total, 2) }}</td>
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
                            <div class="mb-3">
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
                            <div class="row">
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
                                        <input type="hidden" class="form-control" id="billToPartyCode" name="PartyCode" />
                                    </div>
                                    <div class="mb-3">
                                        <label for="basedOn" class="form-label"><span class="text-danger">*</span> Based
                                            On</label>
                                        <select class="form-select" id="basedOn" required>
                                            <option value="">Select</option>
                                        </select>
                                    </div>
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
                                <div class="col-md-6">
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
                                    <p class="text-muted">Base Currency: <strong>KES</strong></p>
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

{{-- @section('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
    <script>
        // Pass Blade variables to JavaScript
        window.App = {
            SysCountryCode: '{{ Session::get('SysCountryCode', 'UPS') }}',
            CountryId: '{{ Session::get('CountryId', '') }}',
            revenue: @json($revenue),
            cost: @json($cost),
            shipmentId: '{{ $shipmentData[0]->Id }}'
        };
    </script>
    <script src="{{ asset('js/billing/scm-dashboard.js') }}"></script>

    <script>
        $(document).ready(function() {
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

            // Fetch office map for Code-to-ID mapping
            let officeMap = null;
            $.ajax({
                url: 'https://fitexpressuat.freightintime.com/fetch-offices',
                method: 'GET',
                dataType: 'json',
                success: function(data) {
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
                    Swal.fire({
                        title: 'Error',
                        text: xhr.responseJSON?.error || 'Failed to fetch offices.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                }
            });

            // Initialize autocompletes and dropdowns when modal is shown
            $('#addChargesModal').on('shown.bs.modal', function() {
                console.log('Modal shown, initializing autocompletes and dropdowns');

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

                // Helper to get OfficeID and OfficeCode
                function getOfficeId() {
                    const $selectedOption = $('#SysCountryCode option:selected');
                    let officeCode = $selectedOption.length ? $selectedOption.val() :
                        '{{ Session::get('SysCountryCode', 'UPS') }}';
                    let officeId = $selectedOption.length ? $selectedOption.attr('id') :
                        '{{ Session::get('CountryId', '') }}';

                    // Use officeMap to get OfficeID
                    if (officeMap && officeMap[officeCode]) {
                        officeId = officeMap[officeCode];
                    }

                    // Fallback to default OfficeID if officeCode is invalid
                    if (!officeId || !/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i
                        .test(officeId)) {
                        officeCode = 'UPS';
                        officeId = officeMap && officeMap['UPS'] ? officeMap['UPS'] :
                            '3392D0A1-6882-4060-8F3E-AB4400A46C57';
                        console.warn('Invalid or missing OfficeID, falling back to UPS:', officeId);
                    }

                    return {
                        officeId,
                        officeCode
                    };
                }

                // Currency mapping for charge code
                let currencyMap = {};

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
                            currencyMap = {};
                            data.forEach(currency => {
                                currencyMap[currency.CurrencyCode] = currency
                                    .CurrencyID;
                                $dropdown.append(
                                    `<option value="${currency.CurrencyID}" data-code="${currency.CurrencyCode}">${currency.CurrencyCode}</option>`
                                );
                            });
                            console.log('Currency map created:', currencyMap);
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

                        // Set rateCurrency using currencyMap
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
                                        value: item.Code,
                                        name: item.Name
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
                                response([]);
                            }
                        });
                    },
                    select: function(event, ui) {
                        $('#billToParty').val(ui.item.name);
                        return false;
                    },
                    minLength: 1,
                    delay: 300
                }).on('focus', function() {
                    $(this).autocomplete('search', $(this).val());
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
                                $('#exchangeRate').val(data.exRate.toFixed(5));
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

                // Handle BasedOn -> UOM dropdown if basedOn2 exists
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
                                $basedOn2.empty().append(
                                    '<option value="">Select</option>');

                                if (Array.isArray(data) && data.length > 0) {
                                    $.each(data, function(index, item) {
                                        $basedOn2.append(
                                            $('<option></option>').val(item
                                                .code).text(item.name)
                                        );
                                    });
                                    $basedOn2.prop('disabled', false);
                                    console.log('UOM options loaded:', data);
                                } else {
                                    $basedOn2.prop('disabled',
                                    true); // ❤ Just disable silently
                                    console.log('No UOMs found for selected Based On');
                                }
                            },
                            error: function(xhr) {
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
            });

            // Reset form on modal close
            $('#addChargesModal').on('hidden.bs.modal', function() {
                console.log('Modal hidden, resetting form');
                $('#addChargesForm')[0].reset();
                $('#chargeCode').val('');
                $('#billToParty').val('');
                $('#description').val('');
                $('#taxApplicable').val('');
                $('#rateCurrency').val('');
                $('#exchangeRate').val('1.00000');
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

            // Billing function
            function bill(id) {
                return $.ajax({
                    url: `/push-scm/` + id,
                    type: 'POST',
                    data: {
                        'revenue': @json($revenue),
                        'cost': @json($cost)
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
@endsection --}}

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
    <script>
        // Pass Blade variables to JavaScript
        window.App = {
            SysCountryCode: '{{ Session::get('SysCountryCode', 'UPS') }}',
            CountryId: '{{ Session::get('CountryId', '') }}',
            revenue: @json($revenue),
            cost: @json($cost),
            shipmentId: '{{ $shipmentData[0]->Id }}'
        };
    </script>
    <script src="{{ asset('js/billing/scm-dashboard.js') }}"></script>

    <script>
        $(document).ready(function() {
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

            // Fetch office map for Code-to-ID mapping
            let officeMap = null;
            $.ajax({
                url: 'https://fitexpressuat.freightintime.com/fetch-offices',
                method: 'GET',
                dataType: 'json',
                success: function(data) {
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
                    Swal.fire({
                        title: 'Error',
                        text: xhr.responseJSON?.error || 'Failed to fetch offices.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                }
            });

            // Define getOfficeId in outer scope
            function getOfficeId() {
                const $selectedOption = $('#SysCountryCode option:selected');
                let officeCode = $selectedOption.length ? $selectedOption.val() : '{{ Session::get('SysCountryCode', 'UPS') }}';
                let officeId = $selectedOption.length ? $selectedOption.attr('id') : '{{ Session::get('CountryId', '') }}';

                if (officeMap && officeMap[officeCode]) {
                    officeId = officeMap[officeCode];
                }

                if (!officeId || !/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i.test(officeId)) {
                    officeCode = 'UPS';
                    officeId = officeMap && officeMap['UPS'] ? officeMap['UPS'] : '3392D0A1-6882-4060-8F3E-AB4400A46C57';
                    console.warn('Invalid or missing OfficeID, falling back to UPS:', officeId);
                }

                return { officeId, officeCode };
            }

            // Initialize autocompletes and dropdowns when modal is shown
            $('#addChargesModal').on('shown.bs.modal', function() {
                console.log('Modal shown, initializing autocompletes and dropdowns');

                // Ensure essential inputs exist
                if ($('#chargeCode').length === 0 || $('#billToParty').length === 0 || $('#rateCurrency').length === 0) {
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

                // Currency mapping for charge code
                let currencyMap = {};

                // Populate Currency dropdown
                $.ajax({
                    url: '/api/currencies',
                    method: 'GET',
                    data: { officeId: getOfficeId().officeId },
                    dataType: 'json',
                    success: function(data) {
                        console.log('Currency API Response:', data);
                        const $dropdown = $('#rateCurrency');
                        $dropdown.empty().append('<option value="">Select</option>');
                        if (Array.isArray(data) && data.length > 0) {
                            currencyMap = {};
                            data.forEach(currency => {
                                currencyMap[currency.CurrencyCode] = currency.CurrencyID;
                                $dropdown.append(
                                    `<option value="${currency.CurrencyID}" data-code="${currency.CurrencyCode}">${currency.CurrencyCode}</option>`
                                );
                            });
                            console.log('Currency map created:', currencyMap);
                        } else {
                            Swal.fire({
                                title: 'No Currencies Available',
                                text: 'No currencies are available for the selected office. Defaulting to KES.',
                                icon: 'warning',
                                confirmButtonText: 'Okay'
                            });
                            $dropdown.append('<option value="28F69677-E4F1-44A2-89E4-E8698433750E" data-code="KES">KES</option>');
                            $dropdown.val('28F69677-E4F1-44A2-89E4-E8698433750E');
                            currencyMap['KES'] = '28F69677-E4F1-44A2-89E4-E8698433750E';
                        }
                    },
                    error: function(xhr) {
                        console.error('Currency API Error:', xhr.responseJSON);
                        Swal.fire({
                            title: 'Error',
                            text: xhr.responseJSON?.error || 'Error fetching currencies.',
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

                        const { officeId, officeCode } = getOfficeId();
                        if (!officeId) {
                            Swal.fire({
                                title: 'Error',
                                text: 'No valid Office ID found for office code: ' + officeCode,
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
                                        label: item.Code + ' - ' + item.Name,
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
                                console.error('Charge Codes API Error:', xhr.responseJSON);
                                Swal.fire({
                                    title: 'Error',
                                    text: xhr.responseJSON?.error || 'Failed to fetch charge codes: ' + error,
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
                        $('#taxApplicable').val(ui.item.vat ? parseFloat(ui.item.vat.split('@')[1]) || 0 : 0);

                        const currencyCode = ui.item.currency;
                        const currencyId = currencyMap[currencyCode];
                        if (currencyId && $('#rateCurrency option[value="' + currencyId + '"]').length > 0) {
                            $('#rateCurrency').val(currencyId);
                            console.log('Set rateCurrency to:', currencyId, 'for currency code:', currencyCode);
                            $('#rateCurrency').trigger('change');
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

                // Bill To Party Autocomplete
                $('#billToParty').autocomplete({
                    appendTo: "#addChargesModal",
                    source: function(request, response) {
                        const chargeType = getChargeType();
                        if (!chargeType) return response([]);

                        const { officeId, officeCode } = getOfficeId();
                        if (!officeId) {
                            Swal.fire({
                                title: 'Error',
                                text: 'No valid Office ID found for office code: ' + officeCode,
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
                                        label: item.Code + ' - ' + item.Name,
                                        value: item.Code,
                                        name: item.Name
                                    })));
                                } else {
                                    Swal.fire({
                                        title: 'Error',
                                        text: data.error || 'No legal entities found.',
                                        icon: 'error'
                                    });
                                    response([]);
                                }
                            },
                            error: function(xhr) {
                                response([]);
                            }
                        });
                    },
                    select: function(event, ui) {
                        $('#billToParty').val(ui.item.value);
                        return false;
                    },
                    minLength: 1,
                    delay: 300
                }).on('focus', function() {
                    $(this).autocomplete('search', $(this).val());
                });

                // Populate Based On dropdown
                const { officeId, officeCode } = getOfficeId();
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
                    data: { officeCode: officeCode },
                    dataType: 'json',
                    success: function(data) {
                        const $basedOn = $('#basedOn');
                        $basedOn.empty().append('<option value="">Select</option>');
                        if (Array.isArray(data) && data.length > 0) {
                            data.forEach(item => {
                                $basedOn.append($('<option></option>').val(item.Code).text(item.Name));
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
                        Swal.fire({
                            title: 'Error',
                            text: xhr.responseJSON?.error || 'Error fetching based on options.',
                            icon: 'error'
                        });
                    }
                });

                // Fetch exchange rate when currency changes
                $('#rateCurrency').on('change', function() {
                    const currencyCode = $(this).find('option:selected').data('code');
                    const { officeCode } = getOfficeId();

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
                            if (data.exRate !== null && data.exRate !== undefined && !isNaN(data.exRate)) {
                                $('#exchangeRate').val(data.exRate.toFixed(6)); // Match stored procedure precision
                            } else {
                                Swal.fire({
                                    title: 'Error',
                                    text: data.error || data.remark || `No valid exchange rate found for ${currencyCode}.`,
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
                                text: xhr.responseJSON?.error || `Failed to fetch exchange rate for ${currencyCode}.`,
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
                            data: { basedOn: basedOnValue },
                            dataType: 'json',
                            success: function(data) {
                                $basedOn2.empty().append('<option value="">Select</option>');
                                if (Array.isArray(data) && data.length > 0) {
                                    $.each(data, function(index, item) {
                                        $basedOn2.append($('<option></option>').val(item.code).text(item.name));
                                    });
                                    $basedOn2.prop('disabled', false);
                                    console.log('UOM options loaded:', data);
                                } else {
                                    $basedOn2.prop('disabled', true);
                                    console.log('No UOMs found for selected Based On');
                                }
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    title: 'Error',
                                    text: xhr.responseJSON?.error || 'Error fetching UOMs.',
                                    icon: 'error'
                                });
                                $basedOn2.empty().append('<option value="">Select</option>').prop('disabled', true);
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
                $('#chargeCode').val('');
                $('#billToParty').val('');
                $('#description').val('');
                $('#taxApplicable').val('');
                $('#rateCurrency').val('');
                $('#exchangeRate').val('1.000000');
                $('#amount').val('0.00');
                $('#amountInBaseCurrency').val('0.00');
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

            // Function to call stored procedure for adding charges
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

                const { officeId, officeCode } = getOfficeId();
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
                    FitShipmentID: window.App.shipmentId,
                    PartyCode: $('#billToParty').val(),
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
                    ChargeRemark: $('#description').val(),
                    UserID: '{{ auth()->user()->email ?? 'system' }}' // Adjust as needed
                };

                // Client-side validation to match stored procedure checks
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
                if (!formData.BasedOnUOM) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Charge Based On UOM cannot be blank.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }
                if (!formData.UserID) {
                    Swal.fire({
                        title: 'Error',
                        text: 'User ID cannot be blank.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });
                    return;
                }

                $.ajax({
                    url: '/api/add-manual-charge',
                    method: 'POST',
                    data: formData,
                    dataType: 'json',
                    beforeSend: function() {
                        $('#saveCharges, #saveAndAddMore').prop('disabled', true);
                        $('.overlay').show();
                    },
                    success: function(response) {
                        console.log('Add Manual Charge Response:', response);
                        if (response.Status === 'Success') {
                            Swal.fire({
                                title: 'Success',
                                text: response.Remark || 'Charge added successfully.',
                                icon: 'success',
                                confirmButtonText: 'Okay'
                            }).then(() => {
                                if (!saveAndAddMore) {
                                    $('#addChargesModal').modal('hide');
                                    window.location.reload(); // Refresh to update revenue/cost tables
                                } else {
                                    $('#addChargesForm')[0].reset();
                                    $('#chargeCode').val('');
                                    $('#billToParty').val('');
                                    $('#description').val('');
                                    $('#taxApplicable').val('');
                                    $('#rateCurrency').val('');
                                    $('#exchangeRate').val('1.000000');
                                    $('#amount').val('0.00');
                                    $('#amountInBaseCurrency').val('0.00');
                                    // Ensure modal remains open
                                    $('#addChargesModal').modal('show');
                                }
                            });
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: response.Remark || 'Failed to add charge.',
                                icon: 'error',
                                confirmButtonText: 'Okay'
                            });
                        }
                    },
                    error: function(xhr) {
                        console.error('Add Manual Charge API Error:', xhr.responseJSON);
                        Swal.fire({
                            title: 'Error',
                            text: xhr.responseJSON?.Remark || xhr.responseJSON?.error || 'Failed to add charge.',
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
                addCharge(false);
            });

            // Save and Add More button
            $('#saveAndAddMore').click(function() {
                addCharge(true);
            });

            // Billing function
            function bill(id) {
                return $.ajax({
                    url: `/push-scm/` + id,
                    type: 'POST',
                    data: {
                        'revenue': @json($revenue),
                        'cost': @json($cost)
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
                $(this).html(isShowAll ? 'Hide All <i class="mdi mdi-eye-off"></i>' : 'Show All Sections <i class="mdi mdi-eye"></i>');
            });
        });
    </script>
@endsection
