@extends('layouts.app')

@section('title', 'SCM Dashboard')

@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous">
    </script>
    <style>
        .accordion-button {
            color: white;
            background-color: rgb(68, 114, 196)
        }
    </style>

    <style>
        .modal-lg {
            max-width: 900px;
        }

        .modal-body {
            max-height: calc(100vh - 170px);
            /* Reduced from 180px to give more form space */
            overflow-y: auto;
            margin-bottom: 0 !important;
            padding: 0.4rem;
            margin-top: 0.1rem;
            /* Added to minimize gap above body */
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
            /* Reduced from 0.2rem 0.6rem */
            margin-bottom: 0.1rem;
            /* Reduced from 0.15rem */
        }

        .modal-footer {
            padding: 0.15rem 0.5rem;
            /* Reduced from 0.2rem 0.6rem */
            margin-top: 0.1rem;
            /* Added to minimize gap below body */
            margin-bottom: 0;
        }

        .modal-title {
            font-size: 1rem;
            /* Reduced from 1.1rem */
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
            /* Reduced from 0.85rem */
            padding: 0.2rem 0.4rem;
            /* Reduced from 0.25rem 0.5rem */
        }

        /* Media query for screens <720px */
        @media (max-height: 720px) {
            .modal-body {
                max-height: calc(100vh - 150px);
                /* Further reduced from 160px */
                padding: 0.3rem;
                margin-top: 0.05rem;
                /* Tighter gap above body */
            }

            .modal-header {
                padding: 0.1rem 0.4rem;
                /* Tighter padding */
                margin-bottom: 0.05rem;
                /* Tighter gap below header */
            }

            .modal-footer {
                padding: 0.1rem 0.4rem;
                margin-top: 0.05rem;
                /* Tighter gap above footer */
            }

            .modal-title {
                font-size: 0.9rem;
                /* Further reduced */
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
                /* Further reduced */
                padding: 0.15rem 0.3rem;
                /* Tighter padding */
            }

            .text-muted {
                font-size: 0.7rem;
            }
        }
    </style>

@endsection


@section('content')

    <div class="row">
        <div class="col-md-4">
            <div class="card card-body text-center">
                <a target="__blank" href="{{ URL::SignedRoute('shipment.show', [$shipmentData[0]->Id]) }}"
                    class="h3">{{ $shipmentData[0]->UPSShipmentNo }}</a>
            </div>
            <div class="accordion mt-2" id="leftAccordion">
                {{-- package info --}}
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
                                        <td>{{ $shipmentData[0]->TotalDeclaredValueCurr }} &nbsp;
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
                {{-- Shipment Movement --}}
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
                {{-- Service provider --}}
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
                                <th>Freight Type</th>
                                <td>{{ $shipmentData[0]->PaymentTermsName ?? 'Prepaid' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                {{-- intergration-report --}}
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#intergration-report" aria-expanded="false" aria-controls="intergration-report">
                            INTERGRATION REPORT
                        </button>
                    </h2>
                    <div id="intergration-report" class="accordion-collapse collapse" data-bs-parent="#leftAccordion">
                        <div class="accordion-body table-responsive">
                            <table class="table table-bordered">
                                <tr>
                                    <th>
                                        SHIPMENT
                                    </th>
                                    <td>
                                        {{ $shipmentData[3]->FileRespondReceived ?? 'Not Intergrated' }}
                                    </td>
                                    <td>

                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        CHARGES
                                    </th>
                                    <td>
                                        @if (
                                            !(str_contains($shipmentData[3]->AddChargeRespond, 'Sucessfully') ||
                                                str_contains($shipmentData[3]->AddChargeRespond, 'Success')
                                            ))
                                            {{ $shipmentData[3]->AddChargeRespond == null ? 'Not Intergrated' : 'Failed' }}
                                        @else
                                            Success
                                        @endif
                                    </td>
                                    <td>
                                        @if (str_contains($shipmentData[3]->FileRespondReceived, 'Success') ||
                                                str_contains($shipmentData[3]->FileRespondReceived, 'Successfully'))

                                            @if (
                                                !(str_contains($shipmentData[3]->AddChargeRespond, 'Sucessfully') ||
                                                    str_contains($shipmentData[3]->AddChargeRespond, 'Success')
                                                ))
                                                <a href="#" id="errors" code="{{ $shipmentData[3]->Id }}"
                                                    criteria="AddChargeRespond" data-toggle="tooltip" title="View">
                                                    <span class="text-danger">Fail</span>
                                                    <i class="mdi mdi-eye"></i>
                                                </a>
                                                <small>
                                                    <a
                                                        href='{{ URL::signedRoute('push-charges', [$shipmentData[0]->Id]) }}'>
                                                        <i class="fa fa-refresh" aria-hidden="true" data-toggle="tooltip"
                                                            title="Re-Trigger"></i>
                                                    </a>
                                                </small>
                                            @endif

                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        DOCUMENTS
                                    </th>
                                    <td>

                                        @if (
                                            !(str_contains($shipmentData[3]->DocumentRespond, 'Sucessfully') ||
                                                str_contains($shipmentData[3]->DocumentRespond, 'Success')
                                            ))
                                            {{ $shipmentData[3]->DocumentRespond == null ? 'Not Intergrated' : 'Failed' }}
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
                                                        href='{{ URL::signedRoute('push-documents', [$shipmentData[0]->Id]) }}'><i
                                                            class="fa fa-refresh" aria-hidden="true" data-toggle="tooltip"
                                                            title="Re-Trigger"></i></a>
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


        {{-- right section --}}

        <div class="col-md-8">
            <div class="card card-body">
                <div class="accordion accordion-flush" id="accordionExample">
                    <div class="accordion-item ">
                        <h2 class="accordion-header ">
                            <button class="accordion-button collapsed rounded" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                BILLING HEADER
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse show"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body table-responsive">
                                <table class="table table-striped table-sm ">
                                    <tbody>
                                        <tr>
                                            <th>Client Name </th>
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
                                REVENUE <span class="ml-3">{{ $revenue_total }}</span>
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <table class="table table-striped table-sm">
                                    <tbody>
                                        @foreach ($revenue as $item)
                                            <tr>
                                                <th>{{ $item->ChargeName }}</th>
                                                <td class="float-end">{{ number_format($item->BaseAmount, 2) }}</td>
                                            </tr>
                                        @endforeach
                                        <tr>
                                            <th class="text-uppercase">Total Revenue</th>
                                            <td class="fs-4 float-end">{{ number_format($revenue_total, 2) }}</td>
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
                                COST <span class="ml-5"> {{ $cost_total }}</span>
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <table class="table table-striped table-sm">
                                    <tbody>
                                        @foreach ($cost as $item)
                                            <tr>
                                                <th>{{ $item->ChargeName }}</th>
                                                <td class="float-end">{{ number_format($item->BaseAmount, 2) }}</td>
                                            </tr>
                                        @endforeach
                                        <tr>
                                            <th class="text-uppercase">Total Cost</th>
                                            <td class="fs-4 float-end">{{ number_format($cost_total, 2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <br>
                    <div class="row">
                        <div class="col-md-6">
                            <!-- Add Charges Button on the left -->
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
                                    <td class="fs-4 float-end">
                                        {!! $return > 0
                                            ? '<span class="text-bold" style="color: green">' .
                                                abs((float) number_format(($return / ($cost_total <= 0 ? 1 : $cost_total)) * 100, 2)) .
                                                '%</span>'
                                            : '<span class="text-bold" style="color: red">' .
                                                abs((float) number_format(($return / ($cost_total <= 0 ? 1 : $cost_total)) * 100, 2)) .
                                                '%</span>' !!}
                                    </td>
                                    <td class="float-end fs-4 pr-4">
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
                                    <td class="float-end" id="buttonsTD">
                                        <input type="hidden" id="billId" value="{{ $shipmentData[0]->Id }}">
                                        <button class="btn btn-info btn-sm" id="buttonId">
                                            Show All Sections <i class="mdi mdi-eye"></i>
                                        </button>
                                        @if (!str_contains($shipmentData[3]->FileRespondReceived, 'Success'))
                                            <button class="btn btn-outline-success btn-sm" id="bill">
                                                {{ $shipmentData[3]
                                                    ? (str_contains($shipmentData[3]->FileRespondReceived, 'Success')
                                                        ? 'Retrigger'
                                                        : 'Submit')
                                                    : 'Submit' }}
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
        {{-- error modal --}}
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
                            <i class="mdi mdi-close-circle-outline"></i>Close
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Charges Modal -->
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
                                    </div>
                                    <div class="mb-3">
                                        <label for="basedOn" class="form-label"><span class="text-danger">*</span> Based
                                            On</label>
                                        <select class="form-select" id="basedOn" required>
                                            <option value="">Select</option>
                                            <option value="table">Table</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="quantity" class="form-label">Quantity</label>
                                        <input type="number" class="form-control" id="quantity" step="0.01">
                                    </div>
                                    <!-- Rate and Amount -->
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <label for="rate" class="form-label">Rate</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" id="rate"
                                                    step="0.01">
                                                <select class="form-select" id="rateCurrency">
                                                    <option value="KES">KES</option>
                                                    <option value="USD">USD</option>
                                                    <option value="EUR">EUR</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <label for="amount" class="form-label">Amount</label>
                                            <input type="number" class="form-control" id="amount" step="0.01"
                                                readonly value="0.00">
                                        </div>
                                    </div>
                                    <!-- Exchange Rate and Amount in Base Currency -->
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <label for="exchangeRate" class="form-label"><span
                                                    class="text-danger">*</span> Exchange Rate</label>
                                            <input type="number" class="form-control" id="exchangeRate" value="1"
                                                required step="r">
                                        </div>
                                        <div class="col-6">
                                            <label for="amountInBaseCurrency" class="form-label text-nowrap">Amount in
                                                Base Currency <span class="text-muted">(KES)</span></label>
                                            <input type="number" class="form-control" id="amountInBaseCurrency"
                                                step="0.01" readonly value="0.00">
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Column -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <input type="text" class="form-control" id="description">
                                    </div>
                                    <div class="mb-3">
                                        <label for="taxApplicable" class="form-label">Tax Applicable</label>
                                        <input type="number" class="form-control" id="taxApplicable" step="0.01">
                                    </div>
                                    <div class="mb-3">
                                        <label for="basedOn2" class="form-label"><span class="text-danger">*</span> Based
                                            On</label>
                                        <select class="form-select" id="basedOn2" required>
                                            <option value="">Select</option>
                                            <option value="table">Table</option>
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




    </div>
@endsection

@section('styles')

    <style>
        /* Add to your CSS */
        .modal-lg {
            max-width: 900px;
            /* keep modal wide enough */
        }

        .modal-body {
            max-height: calc(100vh - 250px);
            /* dynamically fits screen */
            overflow-y: auto;
        }

        .modal-content {
            max-height: 90vh;
            overflow: hidden;
        }
    </style>
@endsection



@section('scripts')
    <script>
        /** Errors view*/
        $(document.body).on('click', "a[id='errors']", function(e) {
            e.preventDefault();
            let submissionId = $(this).attr('code');
            let sucmissionCriteria = $(this).attr('criteria');

            $('.overlay').show();
            $.ajax({
                url: '/submission_errors/' + sucmissionCriteria + '/' + submissionId,
                type: 'GET',
                success: function(response) {
                    $('#errorModal').modal('show');
                    $('#errorValue').empty();
                    $('#errorValue').append(response);
                },
                error: function(error) {
                    console.log(error);
                }
            });
            $('.overlay').hide();
        });
        /**
         * Exec billing
         */
        function bill(id) {
            return $.ajax({
                url: `/push-scm/` + id,
                type: 'POST',
                data: {
                    'revenue': @json($revenue),
                    'cost': @json($cost)
                },
                dataType: 'json',
                async: true,
            });
        }
        //   ui formatter
        function toggelProcessing(status) {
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
        //  begin the intergration process
        $('#bill').click(function() {

            let id = $('#billId').val();
            toggelProcessing('processing')

            let response = bill(id);

            response.then(resp => {

                console.log(resp);

                if (resp.status) {
                    toggelProcessing('success')
                    swal({
                        title: resp.title,
                        text: resp.message,
                        icon: "success",
                        button: "Okay",
                    }).then(function() {
                        window.location.reload();
                    });
                    // redirect / refresh page
                } else {
                    toggelProcessing('failed')
                    swal({
                        title: resp.title,
                        text: resp.message,
                        icon: "warning",
                        button: "Okay",
                    }).then(function() {
                        window.location.reload();
                    });
                }


            }).catch(err => {
                toggelProcessing('failed')
                console.log(err)
                swal({
                    title: resp.title,
                    text: resp.message,
                    icon: "danger",
                    button: "Okay",
                });
            })
        });




        $("#buttonId").click(function() {
            console.log($("#buttonId").text().trim());
            $(".accordion-button").each(function() {
                if ($("#buttonId").text().trim() === "Show All") {
                    $(this).removeClass("collapsed")
                    $(this).attr("aria-expanded", true);
                }
                if ($("#buttonId").text().trim() === "Hide All") {
                    $(this).addClass("collapsed")
                    $(this).attr("aria-expanded", false);
                }
            });

            $(".accordion-collapse").each(function() {
                if ($("#buttonId").text().trim() === "Show All") {
                    $(this).addClass('show');
                } else {
                    $(this).removeClass('show');
                }
            });

            if ($("#buttonId").text().trim() === "Show All") {
                // upadte the button to hide all
                $("#buttonId").html('Hide All <i class="mdi mdi mdi-eye-off"></i>');
            } else {
                // upadte the button to hide all
                $("#buttonId").html('Show All <i class="mdi mdi mdi-eye"></i>');
            }

        });
    </script>

    <script>
        // Handle Save Charges button click
        $('#saveCharges').click(function() {
            submitForm(false);
        });

        // Handle Save & Add More button click
        $('#saveAndAddMore').click(function() {
            submitForm(true);
        });

        // Function to submit the form
        function submitForm(addMore) {
            let chargeType = $('input[name="chargeType"]:checked').val();
            let chargeCode = $('#chargeCode').val();
            let billToParty = $('#billToParty').val();
            let basedOn = $('#basedOn').val();
            let quantity = $('#quantity').val() || 0;
            let rate = $('#rate').val() || 0;
            let exchangeRate = $('#exchangeRate').val() || 1;
            let description = $('#description').val();
            let taxApplicable = $('#taxApplicable').val() || 0;
            let discountAmount = $('#discountAmount').val() || 0;
            let amountInBaseCurrency = $('#amountInBaseCurrency').val() || 0;

            if (!chargeCode || !billToParty || !basedOn || !exchangeRate) {
                Swal.fire({
                    title: 'Warning',
                    text: 'Please fill in all required fields.',
                    icon: 'warning',
                    button: 'Okay'
                });
                return;
            }

            $.ajax({
                url: '/add-charges', // Replace with your actual endpoint
                type: 'POST',
                data: {
                    shipmentId: $('#billId').val(),
                    chargeType: chargeType,
                    chargeCode: chargeCode,
                    billToParty: billToParty,
                    basedOn: basedOn,
                    quantity: quantity,
                    rate: rate,
                    exchangeRate: exchangeRate,
                    description: description,
                    taxApplicable: taxApplicable,
                    discountAmount: discountAmount,
                    amountInBaseCurrency: amountInBaseCurrency,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    $('#addChargesModal').modal('hide');
                    Swal.fire({
                        title: 'Success',
                        text: 'Charges added successfully!',
                        icon: 'success',
                        button: 'Okay'
                    }).then(function() {
                        if (!addMore) {
                            window.location.reload(); // Refresh to reflect changes
                        } else {
                            $('#addChargesForm')[0].reset(); // Reset form for adding more
                            $('#addChargesModal').modal('show'); // Show modal again
                        }
                    });
                },
                error: function(error) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Failed to add charges.',
                        icon: 'error',
                        button: 'Okay'
                    });
                }
            });
        }

        // Calculate Amount in Base Currency dynamically
        $('#quantity, #rate, #discountAmount, #exchangeRate').on('input', function() {
            let quantity = parseFloat($('#quantity').val()) || 0;
            let rate = parseFloat($('#rate').val()) || 0;
            let discountAmount = parseFloat($('#discountAmount').val()) || 0;
            let exchangeRate = parseFloat($('#exchangeRate').val()) || 1;
            let amount = (quantity * rate - discountAmount) * exchangeRate;
            $('#amountInBaseCurrency').val(amount.toFixed(2));
        });
    </script>



@endsection
