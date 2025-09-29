@extends('layouts.app')

@section('title', 'Reports')

@section('content')
    <div class="mb-3">Provide the Following Data to Generate a Report</div>
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div>
        <form role="form" method="POST" action="{{ route('reports.generate') }}" enctype="multipart/form-data">
            @csrf
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="reportType">Report Type <span style="color: red;">*</span></label>
                    <select class="form-control" id="reportType" name="ReportType" required>
                        <option value="">Select Report Type</option>
                        <option value="Standard">Standard Report</option>
                        <option value="Manifest">Manifest Report</option>
                    </select>
                    @error('ReportType')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="fromDate">From Date <span style="color: red;">*</span></label>
                    <input type="date" class="form-control" id="fromDate" name="FromDate" required />
                    @error('FromDate')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="toDate">To Date <span style="color: red;">*</span></label>
                    <input type="date" class="form-control" id="toDate" name="ToDate" required />
                    @error('ToDate')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="shipmentNumber">Shipment Number</label>
                    <input type="text" class="form-control" id="shipmentNumber" name="ShipmentNumber" />
                </div>
                <div class="col-md-4">
                    <label for="shipper">Shipper</label>
                    <input type="text" class="form-control" id="shipper" name="Shipper" />
                </div>
                <div class="col-md-4">
                    <label for="consignee">Consignee</label>
                    <input type="text" class="form-control" id="consignee" name="Consignee" />
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3">
                    <label for="origin">Origin</label>
                    <select class="form-control" id="origin-country" name="Origin">
                        <option value=""></option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="destination">Destination</label>
                    <select class="form-control" id="destination-country" name="Destination">
                        <option value=""></option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="serviceType">Service Type</label>
                    <select class="form-control" id="serviceType" name="ServiceType">
                        <option value=""></option>
                        <option value="Export">Export</option>
                        <option value="Import">Import</option>
                        <option value="Local">Local</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="documentType">Document Type</label>
                    <select class="form-control" id="documentType" name="DocumentType">
                        <option value=""></option>
                        <option value="ExpSaver">ExpSaver</option>
                        <option value="ExpSaverL">ExpSaverL</option>
                        <option value="ExpSaverD">ExpSaverD</option>
                        <option value="ExpSaverLEO">ExpSaverLEO</option>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3">
                    <label for="serviceProvider">Service Provider</label>
                    <select class="form-control" id="serviceProvider" name="ServiceProvider">
                        <option value=""></option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="chargeableWeight">Chargeable Weight</label>
                    <input type="text" class="form-control" id="chargeableWeight" name="ChargeableWeight" />
                </div>
                <div class="col-md-3">
                    <label for="status">Status</label>
                    <select class="form-control" id="status" name="Status">
                        <option value=""></option>
                        <option value="Pending">Pending</option>
                        <option value="Pending Submition">Pending Submition</option>
                        <option value="Submitted">Submitted</option>
                        <option value="Delivered">Delivered</option>
                        <option value="Pending Cancellation">Pending Cancellation</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="goodsDescription">Goods Description</label>
                    <input type="text" class="form-control" id="goodsDescription" name="GoodsDescription" />
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 text-center">
                    <button type="submit" class="btn btn-primary">Generate Report</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            const defaultCode = ""; // Example default country code
            countryList("#origin-country", defaultCode);
            countryList("#destination-country", defaultCode);
            populateServiceProviders();

            // Optional: Add client-side validation or dynamic form adjustments based on ReportType
            $('#reportType').on('change', function() {
                const reportType = $(this).val();
                // Example: Disable certain fields for Manifest Report if needed
                if (reportType === 'Manifest') {
                    // Add any specific logic, e.g., disable fields not relevant to Manifest
                    console.log('Manifest Report selected');
                } else if (reportType === 'Standard') {
                    console.log('Standard Report selected');
                }
            });
        });

        function countryList(selector, code) {
            $(selector).append('<option value=""></option>');
            $(`${selector} option:not(:first)`).remove();

            $.ajax({
                url: "/country/list",
                type: "GET",
                success: function(response) {
                    response.forEach((element) => {
                        let selected = element.CountCode == code ? "selected" : "";
                        $(selector).append(
                            `<option value="${element.CountryName}" ${selected}>
                                ${element.CountryName}
                            </option>`
                        );
                    });
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching country list:", error);
                },
            });
        }

        function populateServiceProviders() {
            const selector = "#serviceProvider";
            $(selector).append('<option value=""></option>');
            $(`${selector} option:not(:first)`).remove();

            $.ajax({
                url: "/get-service-providers",
                type: "GET",
                success: function(response) {
                    response.forEach((provider) => {
                        $(selector).append(
                            `<option value="${provider.Name}">
                                ${provider.Name}
                            </option>`
                        );
                    });
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching service providers:", error);
                },
            });
        }
    </script>
@endsection
