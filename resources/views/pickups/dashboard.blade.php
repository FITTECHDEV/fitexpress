@extends('layouts.app')
@section('title', 'Pickup Management')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/pickups/pickups.css') }}">
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-3 col-xl-2 p-1 m-0">
                <div class="card bg-requests order-card mb-1" id="requestsCard">
                    <div class="card-block">
                        <h6 class="m-b-20">Requests</h6>
                        <h2 class="text-right">
                            <i class="fa fa-inbox f-left"></i>
                            <span>{{ $stats->requests ?? 0 }}</span>
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-xl-2 p-1 m-0">
                <div class="card bg-allocated order-card mb-1" id="allocatedCard">
                    <div class="card-block">
                        <h6 class="m-b-20">Allocated</h6>
                        <h2 class="text-right">
                            <i class="fa fa-truck f-left"></i>
                            <span>{{ $stats->allocated ?? 0 }}</span>
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-xl-2 p-1 m-0">
                <div class="card bg-picked order-card mb-1" id="pickedCard">
                    <div class="card-block">
                        <h6 class="m-b-20">Picked</h6>
                        <h2 class="text-right">
                            <i class="fa fa-check-circle f-left"></i>
                            <span>{{ $stats->picked ?? 0 }}</span>
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-xl-2 p-1 m-0">
                <div class="card bg-delivered order-card mb-1" id="deliveredCard">
                    <div class="card-block">
                        <h6 class="m-b-20">Delivered</h6>
                        <h2 class="text-right">
                            <i class="fa fa-check-square f-left"></i>
                            <span>{{ $stats->delivered ?? 0 }}</span>
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-xl-2 p-1 m-0">
                <div class="card bg-total order-card mb-1" id="totalCard">
                    <div class="card-block">
                        <h6 class="m-b-20">Total Pickups</h6>
                        <h2 class="text-right">
                            <i class="fa fa-list f-left"></i>
                            <span>{{ $stats->total ?? 0 }}</span>
                        </h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm w-100" id="pickupsTable">
                    <thead>
                        <tr>
                            <th>Pickup ID</th>
                            <th>Customer</th>
                            <th>Address</th>
                            <th>Request Date</th>
                            <th>Pickup Date</th>
                            <th>Status</th>
                            <th>Driver</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>

            <!-- View Pickup Modal -->
            <div class="modal fade" id="viewPickupModal" tabindex="-1" data-backdrop="static" role="dialog"
                aria-labelledby="viewPickupModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="viewPickupModalLabel">
                                <i class="fa fa-eye"></i> Pickup Details
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Pickup ID:</strong> <span id="viewPickupId">-</span></p>
                                    <p><strong>Customer:</strong> <span id="viewCustomer">-</span></p>
                                    <p><strong>Phone:</strong> <span id="viewPhone">-</span></p>
                                    <p><strong>Status:</strong> <span id="viewStatus">-</span></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Request Date:</strong> <span id="viewRequestDate">-</span></p>
                                    <p><strong>Pickup Date:</strong> <span id="viewPickupDate">-</span></p>
                                    <p><strong>Driver:</strong> <span id="viewDriver">-</span></p>
                                    <p><strong>Vehicle:</strong> <span id="viewVehicle">-</span></p>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-12">
                                    <p><strong>Address:</strong> <span id="viewAddress">-</span></p>
                                    <p><strong>Notes:</strong> <span id="viewNotes">-</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Allocate Driver Modal -->
            <div class="modal fade" id="allocateModal" tabindex="-1" data-backdrop="static" role="dialog"
                aria-labelledby="allocateModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="allocateModalLabel">
                                <i class="fa fa-truck"></i> Allocate Driver
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="allocateForm">
                                <input type="hidden" id="allocatePickupId" name="pickupId">
                                <div class="form-group">
                                    <label for="driverSelect">Select Driver</label>
                                    <select class="form-control form-control-sm" id="driverSelect" name="driverId">
                                        <option value="">-- Select Driver --</option>
                                        <option value="1">John Doe - Vehicle: KAA 123X</option>
                                        <option value="2">Jane Smith - Vehicle: KBB 456Y</option>
                                        <option value="3">Mike Johnson - Vehicle: KCC 789Z</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="pickupDateTime">Scheduled Pickup Date & Time</label>
                                    <input type="datetime-local" class="form-control form-control-sm" id="pickupDateTime"
                                        name="pickupDateTime">
                                </div>
                                <div class="form-group">
                                    <label for="allocationNotes">Notes</label>
                                    <textarea class="form-control form-control-sm" id="allocationNotes" name="notes" rows="3"></textarea>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="saveAllocation">Allocate</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cancel Pickup Modal -->
            <div class="modal fade" id="cancelModal" tabindex="-1" data-backdrop="static" role="dialog"
                aria-labelledby="cancelModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-danger">
                            <h5 class="modal-title" id="cancelModalLabel">
                                <i class="fa fa-times-circle"></i> Cancel Pickup
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="cancelForm">
                                <input type="hidden" id="cancelPickupId" name="pickupId">
                                <div class="alert alert-warning">
                                    <i class="fa fa-exclamation-triangle"></i>
                                    Are you sure you want to cancel this pickup?
                                </div>
                                <div class="form-group">
                                    <label for="cancelReason">Cancellation Reason</label>
                                    <select class="form-control form-control-sm" id="cancelReason" name="reason">
                                        <option value="">-- Select Reason --</option>
                                        <option value="customer_request">Customer Request</option>
                                        <option value="wrong_address">Wrong Address</option>
                                        <option value="no_driver">No Driver Available</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="cancelNotes">Additional Notes</label>
                                    <textarea class="form-control form-control-sm" id="cancelNotes" name="notes" rows="3"></textarea>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-danger" id="confirmCancel">Confirm Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
            <!--  Pickup Modal -->
            <div class="modal fade" id="newPickupModal" tabindex="-1" data-backdrop="static" role="dialog"
                aria-labelledby="newPickupModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content modern-form-modal">
                        <div class="modal-header modern-modal-header">
                            <div>
                                <h5 class="modal-title" id="newPickupModalLabel">
                                    <i class="fa fa-cube"></i> Create New Pickup Request
                                </h5>
                                <p class="modal-subtitle">Fill in the shipper details and package information to create a
                                    new pickup request</p>
                            </div>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body modern-modal-body">
                            <form id="newPickupForm">
                                <!-- Section 1: Account & Payment - MODIFIED -->
                                <div class="form-section">
                                    <h6 class="section-title">
                                        <span class="section-number">1</span>
                                        Account & Payment Information
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="shippersAccountNumber">Shipper's Account No. <span
                                                        class="required">*</span></label>
                                                <div class="input-group">
                                                    <input type="text" class="form-control modern-input"
                                                        name="shippersAccountNumber" id="shippersAccountNumber"
                                                        placeholder="Search by code or name..." autocomplete="off">
                                                    <div id="shipperSuggestions" class="shipper-suggestions"></div>
                                                </div>
                                                <small class="text-muted d-block mt-2">Start typing to search for a
                                                    shipper</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="shippersVATNo">V.A.T No.</label>
                                                <input type="text" class="form-control modern-input"
                                                    name="shippersVATNo" id="shippersVATNo"
                                                    placeholder="Enter VAT number (optional)">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="paymentTerms">Payment Terms <span
                                                        class="required">*</span></label>
                                                <select name="paymentTerms" class="form-control modern-input"
                                                    id="paymentTerms">
                                                    <option value="" disabled selected>Select payment terms</option>
                                                    <option value="P/P">Freight Prepaid</option>
                                                    <option value="F/D">Freight Domicile</option>
                                                    <option value="P/C">Freight Collect</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="shipFromCountryOrTerritory">Country or Territory <span
                                                        class="required">*</span></label>
                                                <select name="shipFromCountryOrTerritory"
                                                    class="form-control modern-input" id="shipFromCountryOrTerritory">
                                                    <option value="" disabled selected>Select country</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Section 2: Company Information -->
                                <div class="form-section">
                                    <h6 class="section-title">
                                        <span class="section-number">2</span>
                                        Company Information
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="shipFromName">Company Name <span
                                                        class="required">*</span></label>
                                                <input type="text" class="form-control modern-input"
                                                    name="shipFromName" id="shipFromName" placeholder="Full company name"
                                                    autofocus>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="shipFromAttentionName">Attention Name</label>
                                                <input type="text" class="form-control modern-input"
                                                    name="shipFromAttentionName" id="shipFromAttentionName"
                                                    placeholder="Contact person name">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Section 3: Address Information -->
                                <div class="form-section">
                                    <h6 class="section-title">
                                        <span class="section-number">3</span>
                                        Address Information
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="shipFromAddressLineOne">Street Address <span
                                                        class="required">*</span></label>
                                                <input type="text" class="form-control modern-input"
                                                    name="shipFromAddressLineOne" id="shipFromAddressLineOne"
                                                    placeholder="Street address including number">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="shipFromAddressLineTwo">Additional Address Line</label>
                                                <input type="text" class="form-control modern-input"
                                                    name="shipFromAddressLineTwo" id="shipFromAddressLineTwo"
                                                    placeholder="Suite, floor, building name (optional)">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="shipFromCity">City <span class="required">*</span></label>
                                                <input type="text" class="form-control modern-input"
                                                    name="shipFromCity" id="shipFromCity" placeholder="City name">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="shipFromProvinceState">Province / State</label>
                                                <input type="text" class="form-control modern-input"
                                                    name="shipFromProvinceState" id="shipFromProvinceState"
                                                    placeholder="Province or state">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="shipFromPostalZipCode">Postal/Zip Code</label>
                                                <input type="text" class="form-control modern-input"
                                                    name="shipFromPostalZipCode" id="shipFromPostalZipCode"
                                                    placeholder="Postal code">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Section 4: Contact Information -->
                                <div class="form-section">
                                    <h6 class="section-title">
                                        <span class="section-number">4</span>
                                        Contact Information
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="shipFromEmail">Email Address</label>
                                                <input type="email" class="form-control modern-input"
                                                    name="shipFromEmail" id="shipFromEmail"
                                                    placeholder="example@company.com">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="shipFromPhoneNumber">Phone Number <span
                                                        class="required">*</span></label>
                                                <div class="input-group">
                                                    <select class="form-control modern-input phone-code"
                                                        name="shipFromPhoneNumberCode" id="shipFromPhoneNumberCode"
                                                        style="max-width: 100px;">
                                                        <option value="+254" selected>+254</option>
                                                        <option value="+256">+256</option>
                                                        <option value="+255">+255</option>
                                                    </select>
                                                    <input type="tel" class="form-control modern-input"
                                                        name="shipFromPhoneNumber" id="shipFromPhoneNumber"
                                                        placeholder="Phone number">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Section 5: Package Details -->
                                <div class="form-section">
                                    <h6 class="section-title">
                                        <span class="section-number">5</span>
                                        Package Details
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="packageType">Package Type <span
                                                        class="required">*</span></label>
                                                <select name="packageType" class="form-control modern-input"
                                                    id="packageType">
                                                    <option value="" disabled selected>Select package type</option>
                                                    <option value="document">Document</option>
                                                    <option value="parcel">Parcel</option>
                                                    <option value="box">Box</option>
                                                    <option value="envelope">Envelope</option>
                                                    <option value="pallet">Pallet</option>
                                                    <option value="crate">Crate</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="packageQuantity">Quantity <span
                                                        class="required">*</span></label>
                                                <input type="number" class="form-control modern-input"
                                                    name="packageQuantity" id="packageQuantity"
                                                    placeholder="Number of packages" min="1" value="1">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="packageWeight">Weight (kg) <span
                                                        class="required">*</span></label>
                                                <input type="number" class="form-control modern-input"
                                                    name="packageWeight" id="packageWeight" placeholder="Total weight"
                                                    min="0.1" step="0.1">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Dimensions (cm)</label>
                                                <div style="display: flex; gap: 10px;">
                                                    <div style="flex: 1;">
                                                        <input type="number" class="form-control modern-input"
                                                            name="packageLength" id="packageLength" placeholder="Length"
                                                            min="0.1" step="0.1">
                                                        <small class="text-muted d-block mt-1">Length</small>
                                                    </div>
                                                    <div style="flex: 1;">
                                                        <input type="number" class="form-control modern-input"
                                                            name="packageWidth" id="packageWidth" placeholder="Width"
                                                            min="0.1" step="0.1">
                                                        <small class="text-muted d-block mt-1">Width</small>
                                                    </div>
                                                    <div style="flex: 1;">
                                                        <input type="number" class="form-control modern-input"
                                                            name="packageHeight" id="packageHeight" placeholder="Height"
                                                            min="0.1" step="0.1">
                                                        <small class="text-muted d-block mt-1">Height</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer modern-modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                <i class="fa fa-times"></i> Cancel
                            </button>
                            <button type="button" class="btn btn-primary" id="submitPickupForm">
                                <i class="fa fa-check"></i> Create Pickup Request
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            let currentFilter = 'all';

            // Initialize DataTable
            let pickupsTable = $('#pickupsTable').DataTable({
                stateSave: true,
                processing: true,
                responsive: true,
                autoWidth: false,
                ajax: {
                    url: '/getPickups/' + currentFilter,
                    type: 'GET',
                    dataSrc: function(json) {
                        return json.data || json;
                    }
                },
                columns: [{
                        data: 'id'
                    },
                    {
                        data: 'customer_name'
                    },
                    {
                        data: 'address'
                    },
                    {
                        data: 'request_date'
                    },
                    {
                        data: 'pickup_date'
                    },
                    {
                        data: 'status',
                        render: function(data) {
                            let badge = 'secondary';
                            if (data === 'Allocated') badge = 'primary';
                            if (data === 'Picked') badge = 'info';
                            if (data === 'Delivered') badge = 'success';
                            if (data === 'Cancelled') badge = 'danger';
                            return '<span class="badge badge-' + badge + '">' + data + '</span>';
                        }
                    },
                    {
                        data: 'driver_name'
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        render: function(data, type, row) {
                            let buttons =
                                '<button class="btn btn-sm btn-view action-btn viewPickup" title="View"><i class="fa fa-eye"></i></button>';

                            if (row.status === 'Request' || row.status === 'Allocated') {
                                buttons +=
                                    '<button class="btn btn-sm btn-allocate action-btn allocatePickup" title="Allocate"><i class="fa fa-truck"></i></button>';
                            }

                            if (row.status !== 'Delivered' && row.status !== 'Cancelled') {
                                buttons +=
                                    '<button class="btn btn-sm btn-cancel action-btn cancelPickup" title="Cancel"><i class="fa fa-times"></i></button>';
                            }

                            return buttons;
                        }
                    }
                ],
                initComplete: function() {
                    $("#pickupsTable_filter").append(
                        `<div class="d-inline-block ml-2">
                            <button type="button" class="btn btn-primary btn-sm" id="newPickupButton">
                                <i class="fa fa-plus"></i> New Pickup Request
                            </button>
                        </div>`
                    );
                },
                drawCallback: function() {
                    $('#pickupsTable').addClass('table table-bordered table-hover table-sm w-100');
                    $('#pickupsTable thead th').css({
                        'background-color': '#0d47a1',
                        'color': '#fff',
                        'font-weight': '600',
                        'padding': '12px',
                        'text-transform': 'uppercase',
                        'font-size': '0.9rem'
                    });
                },
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                language: {
                    processing: '<div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>'
                }
            });

            // Card click handlers
            $('#requestsCard').click(function() {
                currentFilter = 'requests';
                pickupsTable.ajax.url('/getPickups/' + currentFilter).load();
            });

            $('#allocatedCard').click(function() {
                currentFilter = 'allocated';
                pickupsTable.ajax.url('/getPickups/' + currentFilter).load();
            });

            $('#pickedCard').click(function() {
                currentFilter = 'picked';
                pickupsTable.ajax.url('/getPickups/' + currentFilter).load();
            });

            $('#deliveredCard').click(function() {
                currentFilter = 'delivered';
                pickupsTable.ajax.url('/getPickups/' + currentFilter).load();
            });

            $('#totalCard').click(function() {
                currentFilter = 'all';
                pickupsTable.ajax.url('/getPickups/' + currentFilter).load();
            });

            // View pickup handler
            $('#pickupsTable tbody').on('click', '.viewPickup', function() {
                let data = pickupsTable.row($(this).closest('tr')).data();

                $('#viewPickupId').text(data.id);
                $('#viewCustomer').text(data.customer_name);
                $('#viewPhone').text(data.phone || 'N/A');
                $('#viewStatus').text(data.status);
                $('#viewRequestDate').text(data.request_date);
                $('#viewPickupDate').text(data.pickup_date || 'Not scheduled');
                $('#viewDriver').text(data.driver_name || 'Not assigned');
                $('#viewVehicle').text(data.vehicle || 'N/A');
                $('#viewAddress').text(data.address);
                $('#viewNotes').text(data.notes || 'No notes');

                $('#viewPickupModal').modal('show');
            });

            // Allocate pickup handler
            $('#pickupsTable tbody').on('click', '.allocatePickup', function() {
                let data = pickupsTable.row($(this).closest('tr')).data();
                $('#allocatePickupId').val(data.id);
                $('#allocateModal').modal('show');
            });

            // Cancel pickup handler
            $('#pickupsTable tbody').on('click', '.cancelPickup', function() {
                let data = pickupsTable.row($(this).closest('tr')).data();
                $('#cancelPickupId').val(data.id);
                $('#cancelModal').modal('show');
            });

            // Save allocation
            $('#saveAllocation').click(function() {
                let formData = $('#allocateForm').serializeArray();

                // TODO: Send AJAX request to allocate driver
                console.log('Allocating driver:', formData);

                swal({
                    title: 'Success',
                    text: 'Driver allocated successfully!',
                    icon: 'success',
                    button: 'Ok',
                });

                $('#allocateModal').modal('hide');
                pickupsTable.ajax.reload(null, false);
            });

            // Confirm cancellation
            $('#confirmCancel').click(function() {
                let formData = $('#cancelForm').serializeArray();

                // TODO: Send AJAX request to cancel pickup
                console.log('Cancelling pickup:', formData);

                swal({
                    title: 'Cancelled',
                    text: 'Pickup has been cancelled.',
                    icon: 'warning',
                    button: 'Ok',
                });

                $('#cancelModal').modal('hide');
                pickupsTable.ajax.reload(null, false);
            });

            // New pickup button
            $(document).on('click', '#newPickupButton', function() {
                $('#newPickupModal').modal('show');
            });

            // Submit new pickup form
            $('#submitPickupForm').click(function() {
                let formData = {
                    shippersAccountNumber: $('#shippersAccountNumber').val(),
                    shippersVATNo: $('#shippersVATNo').val(),
                    paymentTerms: $('#paymentTerms').val(),
                    shipFromCountryOrTerritory: $('#shipFromCountryOrTerritory').val(),
                    shipFromName: $('#shipFromName').val(),
                    shipFromAttentionName: $('#shipFromAttentionName').val(),
                    shipFromAddressLineOne: $('#shipFromAddressLineOne').val(),
                    shipFromAddressLineTwo: $('#shipFromAddressLineTwo').val(),
                    shipFromCity: $('#shipFromCity').val(),
                    shipFromProvinceState: $('#shipFromProvinceState').val(),
                    shipFromPostalZipCode: $('#shipFromPostalZipCode').val(),
                    shipFromEmail: $('#shipFromEmail').val(),
                    shipFromPhoneNumberCode: $('#shipFromPhoneNumberCode').val(),
                    shipFromPhoneNumber: $('#shipFromPhoneNumber').val(),
                    packageType: $('#packageType').val(),
                    packageQuantity: $('#packageQuantity').val(),
                    packageWeight: $('#packageWeight').val(),
                    packageLength: $('#packageLength').val(),
                    packageWidth: $('#packageWidth').val(),
                    packageHeight: $('#packageHeight').val()
                };

                if (!formData.shippersAccountNumber || !formData.paymentTerms || !formData
                    .shipFromCountryOrTerritory ||
                    !formData.shipFromName || !formData.shipFromAddressLineOne || !formData.shipFromCity ||
                    !formData.shipFromPhoneNumber || !formData.packageType || !formData.packageQuantity ||
                    !formData.packageWeight) {
                    swal({
                        title: 'Validation Error',
                        text: 'Please fill in all required fields.',
                        icon: 'warning',
                        button: 'Ok'
                    });
                    return;
                }

                console.log('Creating new pickup:', formData);

                swal({
                    title: 'Success',
                    text: 'Pickup request created successfully!',
                    icon: 'success',
                    button: 'Ok'
                });

                $('#newPickupModal').modal('hide');
                $('#newPickupForm')[0].reset();
                pickupsTable.ajax.reload(null, false);
            });

            // Reset forms when modals are hidden
            $('#allocateModal').on('hidden.bs.modal', function() {
                $('#allocateForm')[0].reset();
            });

            $('#cancelModal').on('hidden.bs.modal', function() {
                $('#cancelForm')[0].reset();
            });

            $('#newPickupModal').on('hidden.bs.modal', function() {
                $('#newPickupForm')[0].reset();
            });
        });
    </script>
    <script>
        let shipperSearchTimeout;
        let currentShipperId = null;

        // Shipper search with autocomplete
        $('#shippersAccountNumber').on('input', function() {
            let searchTerm = $(this).val().trim();

            clearTimeout(shipperSearchTimeout);

            if (searchTerm.length < 1) {
                $('#shipperSuggestions').html('').hide();
                return;
            }

            shipperSearchTimeout = setTimeout(function() {
                $.ajax({
                    url: '/api/shippers',
                    type: 'GET',
                    data: {
                        search: searchTerm
                    },
                    success: function(response) {
                        if (response.success && response.data.length > 0) {
                            let suggestions = '<div class="suggestions-list">';
                            response.data.forEach(function(shipper) {
                                suggestions += `<div class="suggestion-item" data-id="${shipper.id}" data-code="${shipper.code}">
                            <strong>${shipper.code}</strong> - ${shipper.name}
                        </div>`;
                            });
                            suggestions += '</div>';
                            $('#shipperSuggestions').html(suggestions).show();
                        } else {
                            $('#shipperSuggestions').html(
                                '<div class="text-muted p-2">No shippers found</div>')
                            .show();
                        }
                    }
                });
            }, 300);
        });

        // Handle suggestion click
        $(document).on('click', '.suggestion-item', function() {
            let shipperCode = $(this).data('code');
            currentShipperId = $(this).data('id');

            $('#shippersAccountNumber').val(shipperCode);
            $('#shipperSuggestions').html('').hide();

            // Fetch full shipper details
            $.ajax({
                url: '/api/shippers/' + shipperCode,
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        let shipper = response.data;

                        // Populate form fields
                        $('#shipFromName').val(shipper.shipFromName);
                        $('#shipFromAttentionName').val(shipper.shipFromAttentionName);
                        $('#shipFromAddressLineOne').val(shipper.shipFromAddressLineOne);
                        $('#shipFromAddressLineTwo').val(shipper.shipFromAddressLineTwo);
                        $('#shipFromCity').val(shipper.shipFromCity);
                        $('#shipFromProvinceState').val(shipper.shipFromProvinceState);
                        $('#shipFromPostalZipCode').val(shipper.shipFromPostalZipCode);
                        $('#shipFromEmail').val(shipper.shipFromEmail);
                        $('#shipFromPhoneNumber').val(shipper.shipFromPhoneNumber);
                        $('#shipFromCountryOrTerritory').val(shipper.shipFromCountryOrTerritory);

                        // Show success message
                        showNotification('Shipper details loaded successfully', 'success');
                    }
                },
                error: function(error) {
                    showNotification('Error loading shipper details', 'error');
                }
            });
        });

        // Close suggestions on click outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('#shippersAccountNumber, #shipperSuggestions').length) {
                $('#shipperSuggestions').html('').hide();
            }
        });

        // Helper function for notifications
        function showNotification(message, type) {
            swal({
                title: type === 'success' ? 'Success' : 'Error',
                text: message,
                icon: type,
                button: 'Ok'
            });
        }
    </script>
@endsection
