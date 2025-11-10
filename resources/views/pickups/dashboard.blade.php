@extends('layouts.app')
@section('title', 'Pickup Management')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/pickups/pickups.css') }}">
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-start">

            <div class="col-md-3 col-xl-2 p-1 m-0">
                <div class="card bg-requests order-card mb-1" id="pendingPickupCard">
                    <div class="card-block">
                        <h6 class="m-b-20">Pending Pickup</h6>
                        <h2 class="text-right">
                            <i class="fa fa-clock-o f-left"></i>
                            <span>{{ $stats->pending_pickup ?? 0 }}</span>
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
                        <h6 class="m-b-20">RECEIVED AT HUB</h6>
                        <h2 class="text-right">
                            <i class="fa fa-check-square f-left"></i>
                            <span>{{ $stats->delivered ?? 0 }}</span>
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-xl-2 p-1 m-0">
                <div class="card bg-cancelled order-card mb-1" id="cancelledCard">
                    <div class="card-block">
                        <h6 class="m-b-20">Cancelled</h6>
                        <h2 class="text-right">
                            <i class="fa fa-ban f-left"></i>
                            <span>{{ $stats->cancelled ?? 0 }}</span>
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-xl-2 p-1 m-0">
                <div class="card bg-overdue order-card mb-1" id="overdueCard">
                    <div class="card-block">
                        <h6 class="m-b-20">Overdue</h6>
                        <h2 class="text-right">
                            <i class="fa fa-exclamation-triangle f-left"></i>
                            <span>{{ $stats->overdue ?? 0 }}</span>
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

            <div class="container-fluid">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-sm w-100" id="pickupsTable">
                        <thead>
                            <tr>
                                <th>Pickup No</th>
                                <th>Customer</th>
                                <th>Address</th>
                                <th>Request Date</th>
                                <th>Pickup Date</th>
                                <th>Status</th>
                                <th>Driver</th>
                                <th>Driver Phone</th> <!-- ✅ ADD THIS -->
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
                                        <p><strong>Pickup No:</strong> <span id="viewPickupNo">-</span></p>
                                        <p><strong>Customer:</strong> <span id="viewCustomer">-</span></p>
                                        <p><strong>Phone:</strong> <span id="viewPhone">-</span></p>
                                        <p><strong>Status:</strong> <span id="viewStatus">-</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Request Date:</strong> <span id="viewRequestDate">-</span></p>
                                        <p><strong>Pickup Date:</strong> <span id="viewPickupDate">-</span></p>
                                        <p><strong>Driver:</strong> <span id="viewDriver">-</span></p>
                                        <p><strong>Driver Phone:</strong> <span id="viewDriverPhone">-</span></p>
                                        <p><strong>Vehicle:</strong> <span id="viewVehicle">-</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12">
                                        <p><strong>Address:</strong> <span id="viewAddress">-</span></p>
                                        <p><strong>Notes:</strong> <span id="viewNotes">-</span></p>
                                    </div>
                                </div>

                                <!-- Cancellation Info - Only shown if cancelled -->
                                <div class="row mt-3" id="cancelInfoSection" style="display: none;">
                                    <div class="col-12">
                                        <div class="alert alert-danger">
                                            <h6 class="mb-2"><i class="fa fa-ban"></i> Cancellation Information</h6>
                                            <p class="mb-1"><strong>Cancelled By:</strong> <span
                                                    id="viewCancelledBy">-</span></p>
                                            <p class="mb-1"><strong>Cancelled On:</strong> <span
                                                    id="viewCancelledOn">-</span></p>
                                            <p class="mb-0"><strong>Reason:</strong> <span
                                                    id="viewCancelReason">-</span></p>
                                        </div>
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
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="allocateModalLabel">
                                    <i class="fa fa-truck"></i> Allocate Driver to Pickup
                                </h5>
                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form id="allocateForm">
                                    <input type="hidden" id="allocatePickupId" name="pickupId">

                                    <!-- Pickup Info Card -->
                                    <div class="alert alert-info mb-4">
                                        <h6 class="mb-3"><i class="fa fa-info-circle"></i> Pickup Details</h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p class="mb-2"><strong>Pickup No:</strong> <span
                                                        id="allocatePickupNo">-</span></p>
                                                <p class="mb-2"><strong>Pickup Date:</strong> <span
                                                        id="allocatePickupDate">-</span></p>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-2"><strong>Customer:</strong> <span
                                                        id="allocateCustomer">-</span></p>
                                                <p class="mb-0"><strong>Address:</strong> <span
                                                        id="allocateAddress">-</span></p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Driver Allocation Form -->
                                    <div class="form-section">
                                        <h6 class="mb-3"><i class="fa fa-user"></i> Driver Information</h6>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="driverName">Driver Name <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" class="form-control form-control-sm"
                                                        id="driverName" name="driverName" placeholder="Enter driver name"
                                                        required>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="driverPhone">Driver Phone Number <span
                                                            class="text-danger">*</span></label>
                                                    <input type="tel" class="form-control form-control-sm"
                                                        id="driverPhone" name="driverPhone" placeholder="e.g. 0712345678"
                                                        required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="vehicleNo">Vehicle Number <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" class="form-control form-control-sm"
                                                        id="vehicleNo" name="vehicleNo" placeholder="e.g. KAA 123X"
                                                        required>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="vehicleType">Vehicle Type <span
                                                            class="text-danger">*</span></label>
                                                    <select class="form-control form-control-sm" id="vehicleType"
                                                        name="vehicleType" required>
                                                        <option value="">-- Select Vehicle Type --</option>
                                                        <option value="Pickup">Pickup</option>
                                                        <option value="Van">Van</option>
                                                        <option value="Truck">Truck</option>
                                                        <option value="Motorcycle">Motorcycle</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="allocateNotes">Notes (Optional)</label>
                                            <textarea class="form-control form-control-sm" id="allocateNotes" rows="3"
                                                placeholder="Add any special instructions or notes..."></textarea>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                    <i class="fa fa-times"></i> Cancel
                                </button>
                                <button type="button" class="btn btn-primary" id="submitAllocate">
                                    <i class="fa fa-check"></i> Allocate Driver
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cancel Pickup Modal -->
                <div class="modal fade" id="cancelModal" tabindex="-1" data-backdrop="static" role="dialog"
                    aria-labelledby="cancelModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="cancelModalLabel">
                                    <i class="fa fa-times"></i> Cancel Pickup
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form id="cancelForm">
                                    <input type="hidden" id="cancelPickupId" name="pickupId">
                                    <div class="form-group">
                                        <label for="cancelReason">Reason for Cancellation</label>
                                        <textarea class="form-control form-control-sm" id="cancelReason" rows="3" required
                                            placeholder="Please provide a reason..."></textarea>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-danger" id="submitCancel">Cancel Pickup</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- New Pickup Request Modal -->
                <div class="modal fade" id="newPickupModal" tabindex="-1" data-backdrop="static" role="dialog"
                    aria-labelledby="newPickupModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl" role="document">
                        <div class="modal-content modern-modal">
                            <div class="modal-header modern-modal-header">
                                <h5 class="modal-title" id="newPickupModalLabel">
                                    <i class="fa fa-plus-circle"></i> Create New Pickup Request
                                </h5>
                                <button type="button" class="close modern-close" data-dismiss="modal"
                                    aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body modern-modal-body">
                                <form id="newPickupForm">
                                    <div class="form-section">
                                        <div class="section-header">
                                            <i class="fa fa-user-circle"></i> Shipper Information
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group modern-form-group">
                                                    <label for="shippersAccountNumber" class="modern-label">
                                                        Shipper's Account Number <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="input-wrapper">
                                                        <input type="text" class="form-control modern-input"
                                                            id="shippersAccountNumber" name="shippersAccountNumber"
                                                            placeholder="Enter account number" required
                                                            autocomplete="off">
                                                        <span class="input-focus-border"></span>
                                                        <div id="shipperSuggestions" class="shipper-suggestions"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group modern-form-group">
                                                    <label for="shipFromName" class="modern-label">
                                                        Name <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="input-wrapper">
                                                        <input type="text" class="form-control modern-input"
                                                            id="shipFromName" name="shipFromName"
                                                            placeholder="Company or person name" required>
                                                        <span class="input-focus-border"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group modern-form-group">
                                                    <label for="shipFromAttentionName" class="modern-label">
                                                        Attention Name
                                                    </label>
                                                    <div class="input-wrapper">
                                                        <input type="text" class="form-control modern-input"
                                                            id="shipFromAttentionName" name="shipFromAttentionName"
                                                            placeholder="Contact person">
                                                        <span class="input-focus-border"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group modern-form-group">
                                                    <label for="shipFromEmail" class="modern-label">
                                                        Email
                                                    </label>
                                                    <div class="input-wrapper">
                                                        <input type="email" class="form-control modern-input"
                                                            id="shipFromEmail" name="shipFromEmail"
                                                            placeholder="email@example.com">
                                                        <span class="input-focus-border"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group modern-form-group">
                                                    <label for="shipFromAddressLineOne" class="modern-label">
                                                        Address Line 1 <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="input-wrapper">
                                                        <input type="text" class="form-control modern-input"
                                                            id="shipFromAddressLineOne" name="shipFromAddressLineOne"
                                                            placeholder="Street address" required>
                                                        <span class="input-focus-border"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group modern-form-group">
                                                    <label for="shipFromAddressLineTwo" class="modern-label">
                                                        Address Line 2
                                                    </label>
                                                    <div class="input-wrapper">
                                                        <input type="text" class="form-control modern-input"
                                                            id="shipFromAddressLineTwo" name="shipFromAddressLineTwo"
                                                            placeholder="Apt, suite, floor (optional)">
                                                        <span class="input-focus-border"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group modern-form-group">
                                                    <label for="shipFromCity" class="modern-label">
                                                        City <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="input-wrapper">
                                                        <input type="text" class="form-control modern-input"
                                                            id="shipFromCity" name="shipFromCity" placeholder="City"
                                                            required>
                                                        <span class="input-focus-border"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group modern-form-group">
                                                    <label for="shipFromProvinceState" class="modern-label">
                                                        Province/State
                                                    </label>
                                                    <div class="input-wrapper">
                                                        <input type="text" class="form-control modern-input"
                                                            id="shipFromProvinceState" name="shipFromProvinceState"
                                                            placeholder="State or province">
                                                        <span class="input-focus-border"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group modern-form-group">
                                                    <label for="shipFromPostalZipCode" class="modern-label">
                                                        Postal/Zip Code
                                                    </label>
                                                    <div class="input-wrapper">
                                                        <input type="text" class="form-control modern-input"
                                                            id="shipFromPostalZipCode" name="shipFromPostalZipCode"
                                                            placeholder="Postal code">
                                                        <span class="input-focus-border"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group modern-form-group">
                                                    <label for="shipFromPhoneNumber" class="modern-label">
                                                        Phone Number <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <select class="form-control modern-input country-code-select"
                                                                id="shipFromPhoneNumberCode"
                                                                name="shipFromPhoneNumberCode">
                                                                <option value="+254" data-country="KE" selected>+254
                                                                    (KE)
                                                                </option>
                                                                <option value="+256" data-country="TZ">+256 (TZ)
                                                                </option>

                                                            </select>
                                                        </div>
                                                        <div class="input-wrapper flex-grow-1">
                                                            <input type="tel" class="form-control modern-input"
                                                                id="shipFromPhoneNumber" name="shipFromPhoneNumber"
                                                                placeholder="712345678" required>
                                                            <span class="input-focus-border"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-section">
                                        <div class="section-header">
                                            <i class="fa fa-box"></i> Package Details
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group modern-form-group">
                                                    <label for="packageType" class="modern-label">
                                                        Package Type <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="input-wrapper">
                                                        <select class="form-control modern-input" id="packageType"
                                                            name="packageType" required>
                                                            <option value="">-- Select Package Type --</option>
                                                            <option value="Letter">✉️ Letter (Envelope)</option>
                                                            <option value="Document">📄 Document &lt; 5kg (Papers)</option>
                                                            <optgroup label="📦 Cargo (Heavy Items)">
                                                                <option value="Cargo_100kg">🚚 Light Cargo &lt; 100kg
                                                                </option>
                                                                <option value="Cargo_200kg">🚛 Medium Cargo &lt; 200kg
                                                                </option>
                                                                <option value="Cargo_500kg">🏗️ Heavy Cargo &lt; 500kg
                                                                </option>
                                                                <option value="Cargo_Above500kg">🚢 Extra Heavy &gt; 500kg
                                                                </option>
                                                            </optgroup>
                                                        </select>
                                                        <span class="input-focus-border"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group modern-form-group">
                                                    <label for="packageQuantity" class="modern-label">
                                                        Quantity <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="input-wrapper">
                                                        <input type="number" class="form-control modern-input"
                                                            id="packageQuantity" name="packageQuantity" min="1"
                                                            value="1" required>
                                                        <span class="input-focus-border"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-section">
                                        <div class="section-header">
                                            <i class="fa fa-calendar"></i> Pickup Schedule
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group modern-form-group">
                                                    <label for="pickupDate" class="modern-label">
                                                        Pickup Date <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="input-wrapper">
                                                        <input type="date" class="form-control modern-input date-input"
                                                            id="pickupDate" name="pickupDate" required>
                                                        <span class="input-focus-border"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group modern-form-group">
                                                    <label for="pickupTime" class="modern-label">
                                                        Pickup Time <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="input-wrapper">
                                                        <input type="time" class="form-control modern-input time-input"
                                                            id="pickupTime" name="pickupTime" required>
                                                        <span class="input-focus-border"></span>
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
                <div class="modal fade" id="milestoneModal" tabindex="-1" data-backdrop="static" role="dialog"
                    aria-labelledby="milestoneModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-info text-white">
                                <h5 class="modal-title" id="milestoneModalLabel">
                                    <i class="fa fa-map-marker"></i> Update Pickup Status
                                </h5>
                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form id="milestoneForm">
                                    <input type="hidden" id="milestonePickupId" name="pickupId">

                                    <!-- Pickup Info Card -->
                                    <div class="alert alert-info mb-3">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p class="mb-1"><strong>Pickup No:</strong> <span
                                                        id="milestonePickupNo">-</span></p>
                                                <p class="mb-0"><strong>Customer:</strong> <span
                                                        id="milestoneCustomer">-</span></p>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-1"><strong>Address:</strong> <span
                                                        id="milestoneAddress">-</span></p>
                                                <p class="mb-0"><strong>Current Status:</strong>
                                                    <span id="milestoneCurrentStatus" class="badge badge-primary">-</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Milestone 1: Arrival Confirmation -->
                                    <div class="card mb-3 milestone-card" id="arrivalMilestone">
                                        <div class="card-header milestone-header bg-light">
                                            <div class="d-flex align-items-center">
                                                <span class="milestone-number badge badge-secondary mr-2">1</span>
                                                <h6 class="mb-0 milestone-title">Confirm Arrival at Pickup Location</h6>
                                            </div>
                                        </div>
                                        <div class="card-body milestone-body">
                                            <div class="custom-control custom-switch mb-3">
                                                <input type="checkbox" class="custom-control-input" id="confirmArrival">
                                                <label class="custom-control-label" for="confirmArrival">
                                                    <strong>I have arrived at the pickup location</strong>
                                                </label>
                                            </div>
                                            <div id="arrivalDetails" style="display: none;">
                                                <div class="form-group mb-0">
                                                    <label for="arrivalTime">Arrival Time <span
                                                            class="text-danger">*</span></label>
                                                    <input type="datetime-local" class="form-control form-control-sm"
                                                        id="arrivalTime" name="arrivalTime" required>
                                                    <small class="form-text text-muted">When did you arrive at the
                                                        location?</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Milestone 2: Pickup Confirmation -->
                                    <div class="card mb-3 milestone-card" id="pickupMilestone">
                                        <div class="card-header milestone-header bg-light">
                                            <div class="d-flex align-items-center">
                                                <span class="milestone-number badge badge-secondary mr-2">2</span>
                                                <h6 class="mb-0 milestone-title">Confirm Package Pickup</h6>
                                            </div>
                                        </div>
                                        <div class="card-body milestone-body">
                                            <div class="custom-control custom-switch mb-3">
                                                <input type="checkbox" class="custom-control-input" id="confirmPickup"
                                                    disabled>
                                                <label class="custom-control-label" for="confirmPickup">
                                                    <strong>I have picked up the package</strong>
                                                </label>
                                            </div>
                                            <div id="pickupDetails" style="display: none;">
                                                <div class="form-group">
                                                    <label for="pickupTime">Pickup Time <span
                                                            class="text-danger">*</span></label>
                                                    <input type="datetime-local" class="form-control form-control-sm"
                                                        id="milestonePickupTime" name="pickupTime" required>
                                                    <small class="form-text text-muted">When did you collect the
                                                        package?</small>
                                                </div>
                                                <div class="form-group mb-0">
                                                    <label for="pickupRemark">Pickup Remarks <span
                                                            class="text-danger">*</span></label>
                                                    <textarea class="form-control form-control-sm" id="pickupRemark" name="pickupRemark" rows="3" maxlength="200"
                                                        required placeholder="Package condition, number of items, special notes..."></textarea>
                                                    <small class="form-text text-muted">
                                                        <span id="remarkCount">0</span>/200 characters
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Milestone 3: Hub Reception Confirmation -->
                                    <div class="card mb-3 milestone-card" id="hubMilestone">
                                        <div class="card-header milestone-header bg-light">
                                            <div class="d-flex align-items-center">
                                                <span class="milestone-number badge badge-secondary mr-2">3</span>
                                                <h6 class="mb-0 milestone-title">Confirm Package Received at Hub</h6>
                                            </div>
                                        </div>
                                        <div class="card-body milestone-body">
                                            <div class="custom-control custom-switch mb-3">
                                                <input type="checkbox" class="custom-control-input" id="confirmHub"
                                                    disabled>
                                                <label class="custom-control-label" for="confirmHub">
                                                    <strong>Package has been received at the hub</strong>
                                                </label>
                                            </div>
                                            <div id="hubDetails" style="display: none;">
                                                <div class="form-group mb-0">
                                                    <label for="receivedTime">Received Time <span
                                                            class="text-danger">*</span></label>
                                                    <input type="datetime-local" class="form-control form-control-sm"
                                                        id="receivedTime" name="receivedTime" required>
                                                    <small class="form-text text-muted">When was the package received at
                                                        the hub?</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Progress Indicator -->
                                    <div class="progress-tracker">
                                        <div class="progress" style="height: 25px;">
                                            <div class="progress-bar bg-info progress-bar-striped progress-bar-animated"
                                                role="progressbar" id="milestoneProgress" style="width: 0%">
                                                <strong>0%</strong>
                                            </div>
                                        </div>
                                    </div>

                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                    <i class="fa fa-times"></i> Close
                                </button>
                                <button type="button" class="btn btn-info" id="submitMilestone" disabled>
                                    <i class="fa fa-check"></i> Update Status
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    @endsection


    <script>
        // Set user role flag for frontend
        window.isAdminUser = {{ $isAdmin ?? 'false' }};
        window.isCustomerUser = {{ !($isAdmin ?? false) ? 'true' : 'false' }};
    </script>

    @section('scripts')
        <script>
            $(document).ready(function() {
                let currentFilter = 'all';
                let shipperSearchTimeout;
                let selectedShipperData = {}; // Store complete shipper data

                // Initialize DataTable
                let pickupsTable = $('#pickupsTable').DataTable({
                    stateSave: true,
                    processing: true,
                    responsive: true,
                    autoWidth: false,
                    order: [], // ← THIS IS THE KEY: Do NOT sort on load — keep server order
                    ajax: {
                        url: '/pickups/get/' + currentFilter,
                        type: 'GET',
                        dataSrc: function(json) {
                            return json.data || json;
                        },
                        error: function(xhr) {
                            showNotification('Error loading pickups: ' + (xhr.responseJSON?.message ||
                                'Unknown error'), 'error');
                        }
                    },

                    columns: [{
                            data: 'pickup_no',
                            render: function(data, type, row) {
                                return `<span data-pickup-id="${row.id}">${data || 'N/A'}</span>`;
                            }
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
                                let displayText = data;

                                // Map status to badge colors
                                if (data === 'Request') badge = 'secondary';
                                if (data === 'Pending Pickup') badge = 'warning';
                                if (data === 'Allocated') badge = 'primary';
                                if (data === 'Arrived') badge = 'warning'; // Orange/yellow for arrived
                                if (data === 'Picked') badge = 'info';
                                if (data === 'Received At Hub' || data === 'Delivered') {
                                    badge = 'success';
                                    displayText = 'Received At Hub'; // Normalize display text
                                }
                                if (data === 'Cancelled') badge = 'danger';

                                return '<span class="badge badge-' + badge + '">' + displayText +
                                    '</span>';
                            }
                        },
                        {
                            data: 'driver_name'
                        },
                        {
                            data: 'driver_phone', // ✅ ADD THIS NEW COLUMN
                            render: function(data) {
                                return data || '-';
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            searchable: false,
                            className: 'text-center',
                            render: function(data, type, row) {
                                let buttons =
                                    `<button class="btn btn-sm btn-view action-btn viewPickup" title="View" data-pickup-id="${row.id}">
                <i class="fa fa-eye"></i>
             </button>`;

                                // In the DataTable columns definition for actions
                                if (window.isAdminUser) {
                                    if (row.status === 'Allocated' || row.status === 'Arrived' || row
                                        .status === 'Picked') {
                                        // Show milestone button for allocated/arrived/picked pickups
                                        buttons +=
                                            `<button class="btn btn-sm btn-info action-btn milestonePickup" title="Update Status" data-pickup-id="${row.id}" data-pickup-no="${row.pickup_no}" data-status="${row.status}">
                <i class="fa fa-map-marker"></i>
            </button>`;
                                    } else if (row.status === 'Request' || row.status ===
                                        'Pending Pickup') {
                                        // Show allocate button for unallocated pickups
                                        buttons +=
                                            `<button class="btn btn-sm btn-allocate action-btn allocatePickup" title="Allocate" data-pickup-id="${row.id}">
                <i class="fa fa-truck"></i>
            </button>`;
                                    }
                                }

                                // Cancel button logic:
                                // - Admin: Can cancel if not Delivered or Cancelled
                                // - Customer: Can cancel only if not Delivered, Cancelled, or Allocated
                                let canCancel = false;

                                if (row.status !== 'Delivered' && row.status !== 'Cancelled') {
                                    if (window.isAdminUser) {
                                        // Admin can cancel anything (including Allocated)
                                        canCancel = true;
                                    } else {
                                        // Customer cannot cancel if Allocated
                                        if (row.status !== 'Allocated') {
                                            canCancel = true;
                                        }
                                    }
                                }

                                if (canCancel) {
                                    buttons +=
                                        `<button class="btn btn-sm btn-cancel action-btn cancelPickup" title="Cancel" data-pickup-id="${row.id}">
                    <i class="fa fa-times"></i>
                </button>`;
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
                    pickupsTable.ajax.url('/pickups/get/' + currentFilter).load();
                });

                $('#pendingPickupCard').click(function() {
                    currentFilter = 'pending_pickup';
                    pickupsTable.ajax.url('/pickups/get/' + currentFilter).load();
                });

                $('#allocatedCard').click(function() {
                    currentFilter = 'allocated';
                    pickupsTable.ajax.url('/pickups/get/' + currentFilter).load();
                });

                $('#pickedCard').click(function() {
                    currentFilter = 'picked';
                    pickupsTable.ajax.url('/pickups/get/' + currentFilter).load();
                });

                $('#deliveredCard').click(function() {
                    currentFilter = 'delivered';
                    pickupsTable.ajax.url('/pickups/get/' + currentFilter).load();
                });
                $('#cancelledCard').click(function() {
                    currentFilter = 'cancelled';
                    pickupsTable.ajax.url('/pickups/get/' + currentFilter).load();
                });

                // ADD THIS NEW HANDLER
                $('#overdueCard').click(function() {
                    currentFilter = 'overdue';
                    pickupsTable.ajax.url('/pickups/get/' + currentFilter).load();
                });

                $('#totalCard').click(function() {
                    currentFilter = 'all';
                    pickupsTable.ajax.url('/pickups/get/' + currentFilter).load();
                });



                // View pickup
                $(document).on('click', '.viewPickup', function() {
                    let pickupId = $(this).data('pickup-id');
                    if (!pickupId) return showNotification('Invalid pickup ID', 'error');

                    $.ajax({
                        url: '/pickups/' + pickupId,
                        type: 'GET',
                        success: function(response) {
                            if (response.success) {
                                let pickup = response.data;

                                // Basic pickup info
                                $('#viewPickupNo').text(pickup.pickup_request_no || 'N/A');
                                $('#viewCustomer').text(pickup.customer_name);
                                $('#viewPhone').text(pickup.phone);
                                $('#viewStatus').text(pickup.status);
                                $('#viewRequestDate').text(pickup.request_date);
                                $('#viewPickupDate').text(pickup.pickup_date);
                                $('#viewAddress').text(pickup.address);
                                $('#viewNotes').text(pickup.notes || 'N/A');

                                // Driver info
                                $('#viewDriver').text(pickup.driver_name || 'Not Allocated');
                                $('#viewDriverPhone').text(pickup.driver_phone || 'N/A');
                                $('#viewVehicle').text(pickup.vehicle || 'N/A');

                                // Cancellation info - only show if cancelled
                                if (pickup.status === 'Cancelled') {
                                    $('#viewCancelledBy').text(pickup.cancelled_by || 'N/A');
                                    $('#viewCancelledOn').text(pickup.cancelled_on || 'N/A');
                                    $('#viewCancelReason').text(pickup.cancel_reason ||
                                        'No reason provided');
                                    $('#cancelInfoSection').show();
                                } else {
                                    $('#cancelInfoSection').hide();
                                }

                                $('#viewPickupModal').modal('show');
                            } else {
                                showNotification(response.message, 'error');
                            }
                        },
                        error: function(xhr) {
                            showNotification('Error loading pickup details: ' + (xhr.responseJSON
                                ?.message || 'Unknown error'), 'error');
                        }
                    });
                });

                // Allocate driver
                // Allocate driver
                $(document).on('click', '.allocatePickup', function() {
                    let pickupId = $(this).data('pickup-id');
                    $('#allocatePickupId').val(pickupId);

                    // Fetch pickup details to populate the info card
                    $.ajax({
                        url: '/pickups/' + pickupId,
                        type: 'GET',
                        success: function(response) {
                            if (response.success) {
                                let pickup = response.data;

                                // Populate the info card
                                $('#allocatePickupNo').text(pickup.pickup_request_no || 'N/A');
                                $('#allocatePickupDate').text(pickup.pickup_date || 'N/A');
                                $('#allocateCustomer').text(pickup.customer_name || 'N/A');
                                $('#allocateAddress').text(pickup.address || 'N/A');

                                // Show the modal
                                $('#allocateModal').modal('show');
                            } else {
                                showNotification('Error loading pickup details', 'error');
                            }
                        },
                        error: function(xhr) {
                            showNotification('Error loading pickup details: ' + (xhr.responseJSON
                                ?.message || 'Unknown error'), 'error');
                        }
                    });
                });

                $('#submitAllocate').click(function() {
                    let formData = {
                        pickupId: $('#allocatePickupId').val(),
                        driverName: $('#driverName').val().trim(),
                        driverPhone: $('#driverPhone').val().trim(),
                        vehicleNo: $('#vehicleNo').val().trim(),
                        vehicleType: $('#vehicleType').val(),
                        notes: $('#allocateNotes').val().trim()
                    };

                    // Validation
                    if (!formData.driverName) {
                        showNotification('Please enter driver name', 'warning');
                        return;
                    }

                    if (!formData.driverPhone) {
                        showNotification('Please enter driver phone number', 'warning');
                        return;
                    }

                    if (!formData.vehicleNo) {
                        showNotification('Please enter vehicle number', 'warning');
                        return;
                    }

                    if (!formData.vehicleType) {
                        showNotification('Please select vehicle type', 'warning');
                        return;
                    }



                    // Disable submit button to prevent double submission
                    $('#submitAllocate').prop('disabled', true).html(
                        '<i class="fa fa-spinner fa-spin"></i> Allocating...'
                    );

                    $.ajax({
                        url: '/pickups/allocate',
                        type: 'POST',
                        data: formData,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                // Show success message with remarks if available
                                let message = response.message;
                                if (response.remarks && response.remarks.length > 0) {
                                    message = response.remarks.join('\n');
                                }

                                swal({
                                    title: 'Success',
                                    text: message,
                                    icon: 'success',
                                    button: false,
                                    timer: 1500
                                }).then(function() {
                                    $('#allocateModal').modal('hide');
                                    $('#allocateForm')[0].reset();
                                    // Reload the page to update stats
                                    window.location.reload();
                                });
                            } else {
                                // Show error message with details
                                let errorMessage = response.message;
                                if (response.errors && Array.isArray(response.errors)) {
                                    errorMessage = response.errors.join('\n');
                                }
                                showNotification(errorMessage, 'error');

                                // Re-enable button on error
                                $('#submitAllocate').prop('disabled', false).html('Allocate');
                            }
                        },
                        error: function(xhr) {
                            let errorMessage = 'An error occurred while allocating driver';

                            if (xhr.responseJSON) {
                                if (xhr.responseJSON.message) {
                                    errorMessage = xhr.responseJSON.message;
                                }

                                // Handle validation errors
                                if (xhr.responseJSON.errors) {
                                    let errors = xhr.responseJSON.errors;
                                    if (Array.isArray(errors)) {
                                        errorMessage = errors.join('\n');
                                    } else if (typeof errors === 'object') {
                                        let errorList = Object.values(errors).flat();
                                        errorMessage = errorList.join('\n');
                                    }
                                }
                            }

                            showNotification(errorMessage, 'error');

                            // Re-enable button on error
                            $('#submitAllocate').prop('disabled', false).html('Allocate');
                        }
                    });
                });



                // Cancel pickup
                $(document).on('click', '.cancelPickup', function() {
                    let pickupId = $(this).data('pickup-id');
                    $('#cancelPickupId').val(pickupId);
                    $('#cancelReason').val(''); // Clear previous reason
                    $('#cancelModal').modal('show');
                });
                // // Milestone tracking
                // $(document).on('click', '.milestonePickup', function() {
                //     let pickupId = $(this).data('pickup-id');
                //     let pickupNo = $(this).data('pickup-no');
                //     let currentStatus = $(this).data('status');

                //     $('#milestonePickupId').val(pickupId);
                //     $('#milestonePickupNo').text(pickupNo);
                //     $('#milestoneCurrentStatus').text(currentStatus);

                //     // Fetch pickup details
                //     $.ajax({
                //         url: '/pickups/' + pickupId,
                //         type: 'GET',
                //         success: function(response) {
                //             if (response.success) {
                //                 let pickup = response.data;
                //                 $('#milestoneCustomer').text(pickup.customer_name);
                //                 $('#milestoneAddress').text(pickup.address);

                //                 // Set current datetime as default
                //                 let now = new Date();
                //                 let datetimeLocal = now.toISOString().slice(0, 16);
                //                 $('#arrivalTime').val(datetimeLocal);
                //                 $('#pickupTime').val(datetimeLocal);

                //                 // If status is 'Picked', skip to pickup confirmation
                //                 if (currentStatus === 'Picked') {
                //                     $('#arrivalMilestone').hide();
                //                     $('#confirmPickup').prop('disabled', false);
                //                     $('#pickupMilestone .milestone-header').addClass('active');
                //                 }

                //                 $('#milestoneModal').modal('show');
                //             }
                //         }
                //     });
                // });

                // // Arrival confirmation toggle
                // $('#confirmArrival').change(function() {
                //     if ($(this).is(':checked')) {
                //         $('#arrivalDetails').slideDown();
                //         $('#confirmPickup').prop('disabled', false);
                //         $('#arrivalMilestone .milestone-card').addClass('completed');
                //         updateMilestoneProgress(50);
                //     } else {
                //         $('#arrivalDetails').slideUp();
                //         $('#confirmPickup').prop('checked', false).prop('disabled', true);
                //         $('#pickupDetails').slideUp();
                //         $('#arrivalMilestone .milestone-card').removeClass('completed');
                //         updateMilestoneProgress(0);
                //     }
                //     validateMilestoneForm();
                // });

                // // Pickup confirmation toggle
                // $('#confirmPickup').change(function() {
                //     if ($(this).is(':checked')) {
                //         $('#pickupDetails').slideDown();
                //         $('#pickupMilestone .milestone-card').addClass('completed');
                //         updateMilestoneProgress(100);
                //     } else {
                //         $('#pickupDetails').slideUp();
                //         $('#pickupMilestone .milestone-card').removeClass('completed');
                //         updateMilestoneProgress(50);
                //     }
                //     validateMilestoneForm();
                // });

                // // Update progress bar
                // function updateMilestoneProgress(percent) {
                //     $('#milestoneProgress').css('width', percent + '%').text(percent + '%');
                // }

                // // Validate milestone form
                // function validateMilestoneForm() {
                //     let isValid = false;

                //     if ($('#confirmPickup').is(':checked')) {
                //         let hasPickupTime = $('#pickupTime').val().trim() !== '';
                //         let hasRemark = $('#pickupRemark').val().trim() !== '';
                //         isValid = hasPickupTime && hasRemark;
                //     } else if ($('#confirmArrival').is(':checked')) {
                //         let hasArrivalTime = $('#arrivalTime').val().trim() !== '';
                //         isValid = hasArrivalTime;
                //     }

                //     $('#submitMilestone').prop('disabled', !isValid);
                // }

                // // Validate on input
                // $('#arrivalTime, #pickupTime, #pickupRemark').on('input change', validateMilestoneForm);



                // Milestone tracking
                // Milestone tracking
                // Milestone tracking
                // Milestone tracking
                $(document).on('click', '.milestonePickup', function() {
                    let pickupId = $(this).data('pickup-id');
                    let pickupNo = $(this).data('pickup-no');
                    let currentStatus = $(this).data('status');

                    $('#milestonePickupId').val(pickupId);
                    $('#milestonePickupNo').text(pickupNo);
                    $('#milestoneCurrentStatus').text(currentStatus)
                        .removeClass('badge-primary badge-info badge-success badge-warning')
                        .addClass(
                            currentStatus === 'Allocated' ? 'badge-primary' :
                            currentStatus === 'Arrived' ? 'badge-warning' :
                            currentStatus === 'Picked' ? 'badge-info' : 'badge-success'
                        );

                    // Fetch pickup details
                    $.ajax({
                        url: '/pickups/' + pickupId,
                        type: 'GET',
                        success: function(response) {
                            if (response.success) {
                                let pickup = response.data;
                                $('#milestoneCustomer').text(pickup.customer_name);
                                $('#milestoneAddress').text(pickup.address);

                                // Set current datetime as default
                                let now = new Date();
                                let datetimeLocal = now.toISOString().slice(0, 16);
                                $('#arrivalTime').val(datetimeLocal);
                                $('#milestonePickupTime').val(datetimeLocal);
                                $('#receivedTime').val(datetimeLocal);

                                // Reset ALL milestones to initial state
                                $('#arrivalMilestone, #pickupMilestone, #hubMilestone').show();
                                $('#confirmArrival, #confirmPickup, #confirmHub').prop('checked',
                                    false).prop('disabled', true);
                                $('#arrivalDetails, #pickupDetails, #hubDetails').hide();

                                // Remove all styling classes
                                $('#arrivalMilestone, #pickupMilestone, #hubMilestone').removeClass(
                                    'completed active');
                                $('#arrivalMilestone .milestone-number, #pickupMilestone .milestone-number, #hubMilestone .milestone-number')
                                    .removeClass('badge-success badge-warning').addClass(
                                        'badge-secondary');
                                $('#arrivalMilestone .card-header, #pickupMilestone .card-header, #hubMilestone .card-header')
                                    .removeClass('bg-info text-white bg-success text-white')
                                    .addClass('bg-light');

                                // Configure based on current status
                                if (currentStatus === 'Allocated') {
                                    // STATUS: Allocated - Only arrival can be updated
                                    console.log('Status: Allocated - Enabling arrival milestone');

                                    $('#confirmArrival').prop('disabled', false);
                                    $('#arrivalMilestone .card-header').removeClass('bg-light')
                                        .addClass('bg-info text-white');
                                    updateMilestoneProgress(0);

                                } else if (currentStatus === 'Arrived') {
                                    // STATUS: Arrived - Arrival is DONE, pickup is ACTIVE
                                    console.log(
                                        'Status: Arrived - Arrival complete, enabling pickup');

                                    // Mark arrival as COMPLETED (checked + disabled + green)
                                    $('#confirmArrival').prop('checked', true).prop('disabled',
                                        true);
                                    $('#arrivalMilestone').addClass('completed');
                                    $('#arrivalMilestone .milestone-number').removeClass(
                                        'badge-secondary').addClass('badge-success');
                                    $('#arrivalMilestone .card-header').removeClass('bg-light')
                                        .addClass('bg-success text-white');

                                    // Enable pickup milestone (this is the ACTIVE one)
                                    $('#confirmPickup').prop('disabled', false);
                                    $('#pickupMilestone .card-header').removeClass('bg-light')
                                        .addClass('bg-info text-white');

                                    updateMilestoneProgress(33);

                                } else if (currentStatus === 'Picked') {
                                    // STATUS: Picked - Arrival and Pickup DONE, Hub is ACTIVE
                                    console.log(
                                        'Status: Picked - Arrival and Pickup complete, enabling hub'
                                    );

                                    // Mark arrival as completed
                                    $('#confirmArrival').prop('checked', true).prop('disabled',
                                        true);
                                    $('#arrivalMilestone').addClass('completed');
                                    $('#arrivalMilestone .milestone-number').removeClass(
                                        'badge-secondary').addClass('badge-success');
                                    $('#arrivalMilestone .card-header').removeClass('bg-light')
                                        .addClass('bg-success text-white');

                                    // Mark pickup as completed
                                    $('#confirmPickup').prop('checked', true).prop('disabled',
                                        true);
                                    $('#pickupMilestone').addClass('completed');
                                    $('#pickupMilestone .milestone-number').removeClass(
                                        'badge-secondary').addClass('badge-success');
                                    $('#pickupMilestone .card-header').removeClass('bg-light')
                                        .addClass('bg-success text-white');

                                    // Enable hub milestone (this is the ACTIVE one)
                                    $('#confirmHub').prop('disabled', false);
                                    $('#hubMilestone .card-header').removeClass('bg-light')
                                        .addClass('bg-info text-white');

                                    updateMilestoneProgress(67);
                                }

                                // Show the modal
                                $('#milestoneModal').modal('show');

                                // ✅ IMPORTANT: Trigger validation after modal setup
                                // This ensures submit button is enabled/disabled correctly
                                setTimeout(function() {
                                    validateMilestoneForm();
                                }, 100);

                                // Log the state for debugging
                                console.log('Modal State:', {
                                    status: currentStatus,
                                    arrivalEnabled: !$('#confirmArrival').prop('disabled'),
                                    arrivalChecked: $('#confirmArrival').prop('checked'),
                                    pickupEnabled: !$('#confirmPickup').prop('disabled'),
                                    pickupChecked: $('#confirmPickup').prop('checked'),
                                    hubEnabled: !$('#confirmHub').prop('disabled'),
                                    hubChecked: $('#confirmHub').prop('checked')
                                });
                            }
                        },
                        error: function(xhr) {
                            showNotification('Error loading pickup details: ' + (xhr.responseJSON
                                ?.message ||
                                'Unknown error'), 'error');
                        }
                    });
                });



                // Arrival confirmation toggle
                $('#confirmArrival').change(function() {
                    console.log('Arrival checkbox changed:', $(this).is(':checked'), 'Disabled:', $(this).prop(
                        'disabled'));

                    // Only allow toggling if not disabled (meaning it's the current active milestone)
                    if ($(this).prop('disabled')) {
                        console.log('Arrival checkbox is disabled, preventing toggle');
                        return false;
                    }

                    if ($(this).is(':checked')) {
                        $('#arrivalDetails').slideDown(300, function() {
                            // ✅ Validate AFTER animation completes
                            validateMilestoneForm();
                        });
                        $('#arrivalMilestone').addClass('completed');
                        $('#arrivalMilestone .milestone-number').removeClass('badge-secondary').addClass(
                            'badge-success');
                        updateMilestoneProgress(33);
                    } else {
                        $('#arrivalDetails').slideUp();
                        $('#confirmPickup').prop('checked', false).prop('disabled', true);
                        $('#confirmHub').prop('checked', false).prop('disabled', true);
                        $('#pickupDetails, #hubDetails').slideUp();
                        $('#arrivalMilestone').removeClass('completed');
                        $('#arrivalMilestone .milestone-number').removeClass('badge-success').addClass(
                            'badge-secondary');
                        $('#pickupMilestone, #hubMilestone').removeClass('completed');
                        $('#pickupMilestone .milestone-number, #hubMilestone .milestone-number')
                            .removeClass('badge-success').addClass('badge-secondary');
                        updateMilestoneProgress(0);
                    }
                    // ✅ Also validate immediately for unchecking
                    validateMilestoneForm();
                });

                // Pickup confirmation toggle
                $('#confirmPickup').change(function() {
                    console.log('Pickup checkbox changed:', $(this).is(':checked'), 'Disabled:', $(this).prop(
                        'disabled'));

                    if ($(this).prop('disabled')) {
                        console.log('Pickup checkbox is disabled, preventing toggle');
                        return false;
                    }

                    if ($(this).is(':checked')) {
                        $('#pickupDetails').slideDown(300, function() {
                            // ✅ Validate AFTER animation completes AND fields are visible
                            validateMilestoneForm();
                        });
                        $('#pickupMilestone').addClass('completed');
                        $('#pickupMilestone .milestone-number').removeClass('badge-secondary').addClass(
                            'badge-success');
                        updateMilestoneProgress(67);

                        // ✅ Also validate immediately (will re-validate as user types)
                        setTimeout(function() {
                            validateMilestoneForm();
                        }, 350);
                    } else {
                        $('#pickupDetails').slideUp();
                        $('#confirmHub').prop('checked', false).prop('disabled', true);
                        $('#hubDetails').slideUp();
                        $('#pickupMilestone').removeClass('completed');
                        $('#pickupMilestone .milestone-number').removeClass('badge-success').addClass(
                            'badge-secondary');
                        $('#hubMilestone').removeClass('completed');
                        $('#hubMilestone .milestone-number').removeClass('badge-success').addClass(
                            'badge-secondary');
                        updateMilestoneProgress(33);
                    }
                    // ✅ Also validate immediately for unchecking
                    validateMilestoneForm();
                });

                // Hub confirmation toggle
                $('#confirmHub').change(function() {
                    console.log('Hub checkbox changed:', $(this).is(':checked'), 'Disabled:', $(this).prop(
                        'disabled'));

                    if ($(this).prop('disabled')) {
                        console.log('Hub checkbox is disabled, preventing toggle');
                        return false;
                    }

                    if ($(this).is(':checked')) {
                        $('#hubDetails').slideDown(300, function() {
                            // ✅ Validate AFTER animation completes
                            validateMilestoneForm();
                        });
                        $('#hubMilestone').addClass('completed');
                        $('#hubMilestone .milestone-number')
                            .removeClass('badge-secondary')
                            .addClass('badge-success');
                        updateMilestoneProgress(100);

                        // ✅ Also validate immediately
                        setTimeout(function() {
                            validateMilestoneForm();
                        }, 350);
                    } else {
                        $('#hubDetails').slideUp();
                        $('#hubMilestone').removeClass('completed');
                        $('#hubMilestone .milestone-number')
                            .removeClass('badge-success')
                            .addClass('badge-secondary');
                        updateMilestoneProgress(67);
                    }

                    // ✅ Also validate immediately for unchecking
                    validateMilestoneForm();
                });





                // Update progress bar
                function updateMilestoneProgress(percent) {
                    $('#milestoneProgress').css('width', percent + '%')
                        .html('<strong>' + percent + '%</strong>');
                }


                // Simplified validation - just check if checkbox is checked and fields have values
                // Simplified validation - just check if checkbox is checked (no field validation)
                function validateMilestoneForm() {
                    let isValid = false;
                    let activeStage = '';

                    console.log('=== VALIDATION START ===');

                    // Check hub - just needs to be checked
                    if ($('#confirmHub').is(':checked') && !$('#confirmHub').prop('disabled')) {
                        activeStage = 'hub';
                        isValid = true; // ✅ Just checking checkbox, not fields

                        console.log('Hub validation:', {
                            checked: true,
                            disabled: false,
                            isValid: isValid
                        });
                    }
                    // Check pickup - just needs to be checked
                    else if ($('#confirmPickup').is(':checked') && !$('#confirmPickup').prop('disabled')) {
                        activeStage = 'pickup';
                        isValid = true; // ✅ Just checking checkbox, not fields

                        console.log('Pickup validation:', {
                            checked: true,
                            disabled: false,
                            isValid: isValid
                        });
                    }
                    // Check arrival - just needs to be checked
                    else if ($('#confirmArrival').is(':checked') && !$('#confirmArrival').prop('disabled')) {
                        activeStage = 'arrival';
                        isValid = true; // ✅ Just checking checkbox, not fields

                        console.log('Arrival validation:', {
                            checked: true,
                            disabled: false,
                            isValid: isValid
                        });
                    } else {
                        console.log('No active milestone:', {
                            arrivalChecked: $('#confirmArrival').is(':checked'),
                            arrivalDisabled: $('#confirmArrival').prop('disabled'),
                            pickupChecked: $('#confirmPickup').is(':checked'),
                            pickupDisabled: $('#confirmPickup').prop('disabled'),
                            hubChecked: $('#confirmHub').is(':checked'),
                            hubDisabled: $('#confirmHub').prop('disabled')
                        });
                    }

                    console.log('Final validation result:', {
                        activeStage: activeStage,
                        isValid: isValid,
                        buttonWillBe: isValid ? 'ENABLED ✅' : 'DISABLED ❌'
                    });
                    console.log('=== VALIDATION END ===');

                    $('#submitMilestone').prop('disabled', !isValid);
                }

                // Validate on input
                $('#arrivalTime, #milestonePickupTime, #receivedTime, #pickupRemark').on('input change',
                    validateMilestoneForm);

                // Submit milestone update - UPDATED to only send current milestone data
                $('#submitMilestone').click(function() {
                    let formData = {
                        pickupId: $('#milestonePickupId').val()
                    };

                    // ✅ FIXED: Check if checkbox is checked AND enabled (not disabled)
                    // Don't check visibility because the slideDown animation might not be complete

                    // Check arrival
                    if ($('#confirmArrival').is(':checked') && !$('#confirmArrival').prop('disabled')) {
                        formData.arrivalTime = $('#arrivalTime').val();
                        console.log('Adding arrival time:', formData.arrivalTime);
                    }

                    // Check pickup
                    if ($('#confirmPickup').is(':checked') && !$('#confirmPickup').prop('disabled')) {
                        formData.pickupTime = $('#milestonePickupTime').val();
                        formData.pickupRemark = $('#pickupRemark').val();
                        console.log('Adding pickup time:', formData.pickupTime);
                        console.log('Adding pickup remark:', formData.pickupRemark);
                    }

                    // Check hub
                    if ($('#confirmHub').is(':checked') && !$('#confirmHub').prop('disabled')) {
                        formData.receivedTime = $('#receivedTime').val();
                        console.log('Adding received time:', formData.receivedTime);
                    }

                    // Log complete data being sent
                    console.log('=== SUBMITTING MILESTONE DATA ===');
                    console.log('Complete formData:', formData);
                    console.log('=================================');

                    // Disable submit button
                    $('#submitMilestone').prop('disabled', true).html(
                        '<i class="fa fa-spinner fa-spin"></i> Updating...'
                    );

                    $.ajax({
                        url: '/pickups/milestone',
                        type: 'POST',
                        data: formData,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                let message = response.message;
                                if (response.remarks && response.remarks.length > 0) {
                                    message = response.remarks.join('\n');
                                }

                                swal({
                                    title: 'Success',
                                    text: message,
                                    icon: 'success',
                                    button: false,
                                    timer: 2000
                                }).then(function() {
                                    $('#milestoneModal').modal('hide');
                                    window.location.reload();
                                });
                            } else {
                                let errorMessage = response.message;
                                if (response.errors && Array.isArray(response.errors)) {
                                    errorMessage = response.errors.join('\n');
                                }
                                showNotification(errorMessage, 'error');

                                $('#submitMilestone').prop('disabled', false).html(
                                    '<i class="fa fa-check"></i> Update Status'
                                );
                            }
                        },
                        error: function(xhr) {
                            let errorMessage = 'An error occurred while updating milestone';

                            if (xhr.responseJSON) {
                                if (xhr.responseJSON.message) {
                                    errorMessage = xhr.responseJSON.message;
                                }

                                if (xhr.responseJSON.errors) {
                                    let errors = xhr.responseJSON.errors;
                                    if (Array.isArray(errors)) {
                                        errorMessage = errors.join('\n');
                                    } else if (typeof errors === 'object') {
                                        let errorList = Object.values(errors).flat();
                                        errorMessage = errorList.join('\n');
                                    }
                                }
                            }

                            showNotification(errorMessage, 'error');

                            $('#submitMilestone').prop('disabled', false).html(
                                '<i class="fa fa-check"></i> Update Status'
                            );
                        }
                    });
                });



                // Reset modal when closed
                $('#milestoneModal').on('hidden.bs.modal', function() {
                    $('#milestoneForm')[0].reset();
                    $('#confirmArrival, #confirmPickup, #confirmHub').prop('checked', false).prop('disabled',
                        true);
                    $('#arrivalDetails, #pickupDetails, #hubDetails').hide();
                    $('#arrivalMilestone, #pickupMilestone, #hubMilestone').show();
                    $('#arrivalMilestone, #pickupMilestone, #hubMilestone').removeClass('completed active');
                    $('#arrivalMilestone .milestone-number, #pickupMilestone .milestone-number, #hubMilestone .milestone-number')
                        .removeClass('badge-success').addClass('badge-secondary');
                    $('#pickupMilestone .card-header, #hubMilestone .card-header, #arrivalMilestone .card-header')
                        .removeClass('bg-info text-white bg-success text-white').addClass('bg-light');
                    $('#remarkCount').text('0').css('color', '#17a2b8');
                    updateMilestoneProgress(0);
                    $('#submitMilestone').prop('disabled', true).html(
                        '<i class="fa fa-check"></i> Update Status');
                });


                $('#submitCancel').click(function() {
                    let formData = {
                        pickupId: $('#cancelPickupId').val(),
                        reason: $('#cancelReason').val()
                    };

                    if (!formData.reason || formData.reason.trim().length < 5) {
                        showNotification(
                            'Please provide a valid reason for cancellation (at least 5 characters)',
                            'warning');
                        return;
                    }

                    // Disable submit button to prevent double submission
                    $('#submitCancel').prop('disabled', true).html(
                        '<i class="fa fa-spinner fa-spin"></i> Cancelling...'
                    );

                    $.ajax({
                        url: '/pickups/cancel',
                        type: 'POST',
                        data: formData,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                // Show success message with remarks if available
                                let message = response.message;
                                if (response.remarks && response.remarks.length > 0) {
                                    message = response.remarks.join('\n');
                                }

                                swal({
                                    title: 'Success',
                                    text: message,
                                    icon: 'success',
                                    button: false,
                                    timer: 1500
                                }).then(function() {
                                    $('#cancelModal').modal('hide');
                                    $('#cancelForm')[0].reset();
                                    // Reload the page to update stats
                                    window.location.reload();
                                });
                            } else {
                                // Show error message with details
                                let errorMessage = response.message;
                                if (response.errors && Array.isArray(response.errors)) {
                                    errorMessage = response.errors.join('\n');
                                }
                                showNotification(errorMessage, 'error');

                                // Re-enable button on error
                                $('#submitCancel').prop('disabled', false).html('Cancel Pickup');
                            }
                        },
                        error: function(xhr) {
                            let errorMessage = 'An error occurred while cancelling the pickup';

                            if (xhr.responseJSON) {
                                if (xhr.responseJSON.message) {
                                    errorMessage = xhr.responseJSON.message;
                                }

                                // Handle validation errors
                                if (xhr.responseJSON.errors) {
                                    let errors = xhr.responseJSON.errors;
                                    if (Array.isArray(errors)) {
                                        errorMessage = errors.join('\n');
                                    } else if (typeof errors === 'object') {
                                        let errorList = Object.values(errors).flat();
                                        errorMessage = errorList.join('\n');
                                    }
                                }
                            }

                            showNotification(errorMessage, 'error');

                            // Re-enable button on error
                            $('#submitCancel').prop('disabled', false).html('Cancel Pickup');
                        }
                    });
                });

                // Open new pickup modal
                $(document).on('click', '#newPickupButton', function() {
                    $('#newPickupModal').modal('show');
                });

                // Shipper autocomplete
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
                                        suggestions += `<div class="suggestion-item" data-code="${shipper.code}">
                                        <strong>${shipper.code}</strong> - ${shipper.name}
                                    </div>`;
                                    });
                                    suggestions += '</div>';
                                    $('#shipperSuggestions').html(suggestions).show();
                                } else {
                                    $('#shipperSuggestions').html(
                                        '<div class="text-muted p-2">No shippers found</div>'
                                    ).show();
                                }
                            },
                            error: function(xhr) {
                                console.error('Error fetching shippers:', xhr);
                                $('#shipperSuggestions').html('').hide();
                            }
                        });
                    }, 300);
                });


                // Handle suggestion click - UPDATED to store complete shipper data and set phone code
                $(document).on('click', '.suggestion-item', function() {
                    let shipperCode = $(this).data('code');
                    $('#shippersAccountNumber').val(shipperCode);
                    $('#shipperSuggestions').html('').hide();

                    $.ajax({
                        url: '/api/shippers/' + shipperCode,
                        type: 'GET',
                        success: function(response) {
                            if (response.success) {
                                let shipper = response.data;

                                // Store complete shipper data including codes
                                selectedShipperData = {
                                    countryCode: shipper.countryCode || 'KE',
                                    provinceCode: shipper.provinceCode || shipper.stateCode ||
                                        ''
                                };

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

                                // Set phone code based on country code
                                let phoneCode = '+254'; // Default Kenya
                                let isEditable = true;

                                if (shipper.countryCode === 'KE') {
                                    phoneCode = '+254';
                                    isEditable = false; // Make non-editable for Kenya
                                } else if (shipper.countryCode === 'TZ') {
                                    phoneCode = '+256';
                                    isEditable = false; // Make non-editable for Tanzania
                                }

                                $('#shipFromPhoneNumberCode').val(phoneCode);

                                // Disable/enable the select based on country
                                $('#shipFromPhoneNumberCode').prop('disabled', !isEditable);

                                showNotification('Shipper details loaded successfully', 'success');
                            } else {
                                showNotification(response.message, 'error');
                            }
                        },
                        error: function(xhr) {
                            showNotification('Error loading shipper details: ' + (xhr.responseJSON
                                ?.message || 'Unknown error'), 'error');
                        }
                    });
                });

                // Close suggestions on click outside
                $(document).on('click', function(e) {
                    if (!$(e.target).closest('#shippersAccountNumber, #shipperSuggestions').length) {
                        $('#shipperSuggestions').html('').hide();
                    }
                });

                // Submit new pickup form - UPDATED to include provinceCode and better error handling
                $('#submitPickupForm').click(function() {
                    // Validate pickup datetime is not in the past
                    let pickupDate = $('#pickupDate').val();
                    let pickupTime = $('#pickupTime').val();

                    if (pickupDate && pickupTime) {
                        let selectedDateTime = new Date(pickupDate + 'T' + pickupTime);
                        let now = new Date();

                        if (selectedDateTime < now) {
                            showNotification(
                                'Pickup date and time cannot be in the past. Please select a future time.',
                                'warning');
                            return;
                        }
                    }

                    // Enable phone code select temporarily to get its value
                    let phoneCodeSelect = $('#shipFromPhoneNumberCode');
                    let wasDisabled = phoneCodeSelect.prop('disabled');
                    phoneCodeSelect.prop('disabled', false);

                    let formData = {
                        shippersAccountNumber: $('#shippersAccountNumber').val(),
                        shipFromName: $('#shipFromName').val(),
                        shipFromAttentionName: $('#shipFromAttentionName').val(),
                        shipFromAddressLineOne: $('#shipFromAddressLineOne').val(),
                        shipFromAddressLineTwo: $('#shipFromAddressLineTwo').val(),
                        shipFromCity: $('#shipFromCity').val(),
                        shipFromProvinceState: $('#shipFromProvinceState').val(),
                        shipFromPostalZipCode: $('#shipFromPostalZipCode').val(),
                        shipFromEmail: $('#shipFromEmail').val(),
                        shipFromPhoneNumberCode: phoneCodeSelect.val(),
                        shipFromPhoneNumber: $('#shipFromPhoneNumber').val(),
                        packageType: $('#packageType').val(),
                        packageQuantity: $('#packageQuantity').val(),
                        pickupDate: $('#pickupDate').val(),
                        pickupTime: $('#pickupTime').val(),
                        provinceCode: selectedShipperData.provinceCode || ''
                    };

                    // Restore disabled state
                    if (wasDisabled) {
                        phoneCodeSelect.prop('disabled', true);
                    }

                    // Client-side validation
                    if (!formData.shippersAccountNumber || !formData.shipFromName || !formData
                        .shipFromAddressLineOne ||
                        !formData.shipFromCity || !formData.shipFromPhoneNumber || !formData.packageType ||
                        !formData.packageQuantity || !formData.pickupDate || !formData.pickupTime) {
                        showNotification('Please fill in all required fields.', 'warning');
                        return;
                    }

                    // Disable submit button to prevent double submission
                    $('#submitPickupForm').prop('disabled', true).html(
                        '<i class="fa fa-spinner fa-spin"></i> Creating...');

                    $.ajax({
                        url: '/pickups/store',
                        type: 'POST',
                        data: formData,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                showNotification(response.message, 'success');
                                $('#newPickupModal').modal('hide');
                                $('#newPickupForm')[0].reset();
                                selectedShipperData = {}; // Reset stored shipper data

                                // Reload the entire page after a short delay to show the success message
                                setTimeout(function() {
                                    window.location.reload();
                                }, 1500); // 1.5 second delay to show the success notification
                            } else {
                                // Handle errors from stored procedure
                                let errorMessage = response.message;
                                if (response.errors && Array.isArray(response.errors)) {
                                    errorMessage += ':\n' + response.errors.join('\n');
                                }
                                showNotification(errorMessage, 'error');
                            }
                        },
                        error: function(xhr) {
                            let errorMessage = 'An error occurred while creating the pickup';

                            if (xhr.responseJSON) {
                                if (xhr.responseJSON.message) {
                                    errorMessage = xhr.responseJSON.message;
                                }

                                // Handle validation errors
                                if (xhr.responseJSON.errors) {
                                    let errors = xhr.responseJSON.errors;
                                    if (Array.isArray(errors)) {
                                        errorMessage += ':\n' + errors.join('\n');
                                    } else if (typeof errors === 'object') {
                                        let errorList = Object.values(errors).flat();
                                        errorMessage += ':\n' + errorList.join('\n');
                                    }
                                }
                            }

                            showNotification(errorMessage, 'error');
                        },
                        complete: function() {
                            // Re-enable submit button
                            $('#submitPickupForm').prop('disabled', false).html(
                                '<i class="fa fa-check"></i> Create Pickup Request');
                        }
                    });
                });

                $('#allocateModal').on('hidden.bs.modal', function() {
                    $('#allocateForm')[0].reset();

                    // Clear the info card
                    $('#allocatePickupNo').text('-');
                    $('#allocatePickupDate').text('-');
                    $('#allocateCustomer').text('-');
                    $('#allocateAddress').text('-');

                    // Re-enable button in case it was disabled
                    $('#submitAllocate').prop('disabled', false).html(
                        '<i class="fa fa-check"></i> Allocate Driver');
                });

                $('#cancelModal').on('hidden.bs.modal', function() {
                    $('#cancelForm')[0].reset();
                    // Re-enable button in case it was disabled
                    $('#submitCancel').prop('disabled', false).html('Cancel Pickup');
                });

                // Reset phone code selection when modal opens
                $('#newPickupModal').on('show.bs.modal', function() {
                    $('#shipFromPhoneNumberCode').prop('disabled', false).val('+254');

                    // Set minimum date to today
                    let today = new Date();
                    let year = today.getFullYear();
                    let month = String(today.getMonth() + 1).padStart(2, '0');
                    let day = String(today.getDate()).padStart(2, '0');
                    let minDate = `${year}-${month}-${day}`;
                    $('#pickupDate').attr('min', minDate);

                    // ADD THIS LINE
                    checkAndPrefillCustomerData();
                });

                // Validate pickup time when date or time changes
                $('#pickupDate, #pickupTime').on('change', function() {
                    let selectedDate = $('#pickupDate').val();
                    let selectedTime = $('#pickupTime').val();

                    if (!selectedDate || !selectedTime) return;

                    // Get current date and time
                    let now = new Date();
                    let selectedDateTime = new Date(selectedDate + 'T' + selectedTime);

                    // Check if selected datetime is in the past
                    if (selectedDateTime < now) {
                        showNotification(
                            'Cannot select a past date and time. Please choose a future pickup time.',
                            'warning');

                        // Reset to minimum valid time
                        let minDate = now.toISOString().split('T')[0];
                        let minTime = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes() +
                            5).padStart(2, '0');

                        if (selectedDate === minDate) {
                            $('#pickupTime').val(minTime);
                        } else if (selectedDate > minDate) {
                            // Date is in future, time can be any
                            $('#pickupTime').val(selectedTime);
                        } else {
                            // Date is in past
                            $('#pickupDate').val(minDate);
                            $('#pickupTime').val(minTime);
                        }
                    }
                });

                // Update the existing hidden modal handler
                $('#newPickupModal').on('hidden.bs.modal', function() {
                    $('#newPickupForm')[0].reset();
                    selectedShipperData = {};
                    $('#shipFromPhoneNumberCode').prop('disabled', false).val('+254');

                    // ADD THESE LINES
                    $('#shippersAccountNumber').prop('readonly', false);
                    $('#shippersAccountNumber').css('background-color', '');
                });

                // Helper function for notifications
                function showNotification(message, type) {
                    swal({
                        title: type === 'success' ? 'Success' : type === 'warning' ? 'Warning' : 'Error',
                        text: message,
                        icon: type,
                        button: 'Ok'
                    });
                }
                // Check if user has a client code and pre-fill the form
                function checkAndPrefillCustomerData() {
                    $.ajax({
                        url: '/pickups/get-user-client-code',
                        type: 'GET',
                        success: function(response) {
                            if (response.success && response.clientCode) {
                                // User has a client code, fetch their shipper details
                                $('#shippersAccountNumber').val(response.clientCode);

                                // Trigger the shipper details fetch
                                $.ajax({
                                    url: '/api/shippers/' + response.clientCode,
                                    type: 'GET',
                                    success: function(shipperResponse) {
                                        if (shipperResponse.success) {
                                            let shipper = shipperResponse.data;

                                            // Store complete shipper data including codes
                                            selectedShipperData = {
                                                countryCode: shipper.countryCode || 'KE',
                                                provinceCode: shipper.provinceCode ||
                                                    shipper.stateCode || ''
                                            };

                                            // Populate form fields
                                            $('#shipFromName').val(shipper.shipFromName);
                                            $('#shipFromAttentionName').val(shipper
                                                .shipFromAttentionName);
                                            $('#shipFromAddressLineOne').val(shipper
                                                .shipFromAddressLineOne);
                                            $('#shipFromAddressLineTwo').val(shipper
                                                .shipFromAddressLineTwo);
                                            $('#shipFromCity').val(shipper.shipFromCity);
                                            $('#shipFromProvinceState').val(shipper
                                                .shipFromProvinceState);
                                            $('#shipFromPostalZipCode').val(shipper
                                                .shipFromPostalZipCode);
                                            $('#shipFromEmail').val(shipper.shipFromEmail);
                                            $('#shipFromPhoneNumber').val(shipper
                                                .shipFromPhoneNumber);

                                            // Set phone code based on country code
                                            let phoneCode = '+254'; // Default Kenya
                                            let isEditable = true;

                                            if (shipper.countryCode === 'KE') {
                                                phoneCode = '+254';
                                                isEditable = false;
                                            } else if (shipper.countryCode === 'TZ') {
                                                phoneCode = '+256';
                                                isEditable = false;
                                            }

                                            $('#shipFromPhoneNumberCode').val(phoneCode);
                                            $('#shipFromPhoneNumberCode').prop('disabled', !
                                                isEditable);

                                            // Disable the account number field for customers
                                            $('#shippersAccountNumber').prop('readonly', true);
                                            $('#shippersAccountNumber').css('background-color',
                                                '#e9ecef');
                                        }
                                    },
                                    error: function(xhr) {
                                        console.error('Error loading shipper details:', xhr);
                                    }
                                });
                            }
                        },
                        error: function(xhr) {
                            console.error('Error checking user client code:', xhr);
                        }
                    });
                }
            });
        </script>
    @endsection
