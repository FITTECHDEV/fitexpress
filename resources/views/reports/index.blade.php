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
            @csrf <!-- Include CSRF token for security -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="fromDate">From Date <span style="color: red;">*</span></label>
                    <input type="date" class="form-control" id="fromDate" name="FromDate" />
                </div>
                <div class="col-md-6">
                    <label for="toDate">To Date <span style="color: red;">*</span></label>
                    <input type="date" class="form-control" id="toDate" name="ToDate" required />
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
                    <select class="form-control" id="origin" name="Origin">
                        <option value=""></option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="destination">Destination</label>
                    <select class="form-control" id="destination" name="Destination">
                        <option value=""></option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="serviceType">Service Type</label>
                    <select class="form-control" id="serviceType" name="ServiceType">
                        <option value="Export">Export</option>
                        <option value="Import">Import</option>
                        <option value="Local">Local</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="documentType">Document Type</label>
                    <select class="form-control" id="documentType" name="DocumentType">
                        <option value=""></option>
                        {{-- <option value="ExpSaver">ExpSaver</option>
                        <option value="ExpSaverL">ExpSaverL</option>
                        <option value="ExpSaverD">ExpSaverD</option>
                        <option value="ExpSaverLEO">ExpSaverLEO</option> --}}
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
