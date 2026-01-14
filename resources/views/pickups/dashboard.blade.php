@extends('layouts.app')
@section('title', 'Pickup Management')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/pickups/pickups.css') }}">
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-start">

            <div class="col-md-4 col-lg-3 col-xl-auto p-1 m-0 flex-fill">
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

            <div class="col-md-4 col-lg-3 col-xl-auto p-1 m-0 flex-fill">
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
            <div class="col-md-4 col-lg-3 col-xl-auto p-1 m-0 flex-fill">
                <div class="card bg-arrived order-card mb-1" id="arrivedCard">
                    <div class="card-block">
                        <h6 class="m-b-20">Arrived</h6>
                        <h2 class="text-right">
                            <i class="fa fa-map-marker f-left"></i>
                            <span>{{ $stats->arrived ?? 0 }}</span>
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-lg-3 col-xl-auto p-1 m-0 flex-fill">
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

            <div class="col-md-4 col-lg-3 col-xl-auto p-1 m-0 flex-fill">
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

            <div class="col-md-4 col-lg-3 col-xl-auto p-1 m-0 flex-fill">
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

            <div class="col-md-4 col-lg-3 col-xl-auto p-1 m-0 flex-fill">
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

            <div class="col-md-4 col-lg-3 col-xl-auto p-1 m-0 flex-fill">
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
                <div class="modal-dialog modal-lg" role="document" style="min-width: 650px; max-width: 900px;">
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
                            <!-- Compact Top Section: Request Info and Status -->
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <small class="text-muted d-block">Request No</small>
                                    <strong><span id="viewPickupNo">-</span></strong>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted d-block">Request Date</small>
                                    <strong><span id="viewRequestDate">-</span></strong>
                                </div>
                                <div class="col-md-4 text-center">
                                    <span id="viewStatusBadge" class="badge badge-lg"
                                        style="font-size: 0.95rem; padding: 8px 16px; border-radius: 6px;">
                                        <i class="fa fa-circle mr-1" style="font-size: 0.7rem;"></i>
                                        <span id="viewStatus">-</span>
                                    </span>
                                </div>
                            </div>

                            <!-- Milestone Tracking Section - Now First -->
                            <div class="mb-3">
                                <h6 class="font-weight-bold text-uppercase mb-3"
                                    style="color: #0d47a1; border-bottom: 2px solid #0d47a1; padding-bottom: 6px; font-size: 0.9rem;">
                                    <i class="fa fa-map-signs mr-2"></i>Milestone Tracking
                                </h6>

                                <!-- Milestone 1: Allocated -->
                                <div class="row mb-2 align-items-center">
                                    <div class="col-1 text-center">
                                        <div
                                            style="width: 16px; height: 16px; border-radius: 50%; background-color: #28a745; display: inline-block;">
                                        </div>
                                    </div>
                                    <div class="col-5">
                                        <strong style="font-size: 0.95rem;">Allocated</strong>
                                    </div>
                                    <div class="col-6 text-right">
                                        <span id="viewAllocatedDate" class="text-muted"
                                            style="font-size: 0.9rem;">-</span>
                                    </div>
                                </div>

                                <!-- Milestone 2: Arrived -->
                                <div class="row mb-2 align-items-center">
                                    <div class="col-1 text-center">
                                        <div
                                            style="width: 16px; height: 16px; border-radius: 50%; background-color: #6610f2; display: inline-block;">
                                        </div>
                                    </div>
                                    <div class="col-5">
                                        <strong style="font-size: 0.95rem;">Arrived at Location</strong>
                                    </div>
                                    <div class="col-6 text-right">
                                        <span id="viewArrivedDate" class="text-muted" style="font-size: 0.9rem;">-</span>
                                    </div>
                                </div>

                                <!-- Milestone 3: Picked -->
                                <div class="row mb-2 align-items-center">
                                    <div class="col-1 text-center">
                                        <div
                                            style="width: 16px; height: 16px; border-radius: 50%; background-color: #17a2b8; display: inline-block;">
                                        </div>
                                    </div>
                                    <div class="col-5">
                                        <strong style="font-size: 0.95rem;">Picked from Customer</strong>
                                    </div>
                                    <div class="col-6 text-right">
                                        <span id="viewPickedDate" class="text-muted" style="font-size: 0.9rem;">-</span>
                                    </div>
                                </div>

                                <!-- Milestone 4: Received -->
                                <div class="row align-items-center">
                                    <div class="col-1 text-center">
                                        <div
                                            style="width: 16px; height: 16px; border-radius: 50%; background-color: #007bff; display: inline-block;">
                                        </div>
                                    </div>
                                    <div class="col-5">
                                        <strong style="font-size: 0.95rem;">Received at Hub</strong>
                                    </div>
                                    <div class="col-6 text-right">
                                        <span id="viewReceivedDate" class="text-muted"
                                            style="font-size: 0.9rem;">-</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Collapsible Request Details Section - Now Second and Collapsible -->
                            <div class="mb-2">
                                <div class="card">
                                    <div class="card-header"
                                        style="background-color: #f8f9fa; cursor: pointer; padding: 10px 15px;"
                                        data-toggle="collapse" data-target="#requestDetailsCollapse"
                                        aria-expanded="false">
                                        <h6 class="mb-0 font-weight-bold" style="color: #0d47a1; font-size: 0.9rem;">
                                            <i class="fa fa-info-circle mr-2"></i>Request Details
                                            <i class="fa fa-chevron-down float-right"></i>
                                        </h6>
                                    </div>
                                    <div id="requestDetailsCollapse" class="collapse">
                                        <div class="card-body" style="padding: 15px;">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <small class="text-muted d-block mb-1">Customer</small>
                                                    <p class="mb-2"><span id="viewCustomer">-</span></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <small class="text-muted d-block mb-1">Phone</small>
                                                    <p class="mb-2"><span id="viewPhone">-</span></p>
                                                </div>
                                            </div>
                                            <small class="text-muted d-block mb-1">Pickup Date</small>
                                            <p class="mb-0"><span id="viewPickupDate">-</span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Collapsible Allocation Details Section -->
                            <div class="mb-2">
                                <div class="card">
                                    <div class="card-header"
                                        style="background-color: #f8f9fa; cursor: pointer; padding: 10px 15px;"
                                        data-toggle="collapse" data-target="#allocationDetailsCollapse"
                                        aria-expanded="false">
                                        <h6 class="mb-0 font-weight-bold" style="color: #0d47a1; font-size: 0.9rem;">
                                            <i class="fa fa-truck mr-2"></i>Allocation Details
                                            <i class="fa fa-chevron-down float-right"></i>
                                        </h6>
                                    </div>
                                    <div id="allocationDetailsCollapse" class="collapse">
                                        <div class="card-body" style="padding: 15px;">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <small class="text-muted d-block mb-1">Driver Name</small>
                                                    <p class="mb-2"><span id="viewDriver">-</span></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <small class="text-muted d-block mb-1">Contact No</small>
                                                    <p class="mb-2"><span id="viewDriverPhone">-</span></p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <small class="text-muted d-block mb-1">Vehicle No</small>
                                                    <p class="mb-2"><span id="viewVehicle">-</span></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <small class="text-muted d-block mb-1">Type</small>
                                                    <p class="mb-0"><span id="viewVehicleType">-</span></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Collapsible Additional Information Section -->
                            <div class="mb-2">
                                <div class="card">
                                    <div class="card-header"
                                        style="background-color: #f8f9fa; cursor: pointer; padding: 10px 15px;"
                                        data-toggle="collapse" data-target="#additionalInfoCollapse"
                                        aria-expanded="false">
                                        <h6 class="mb-0 font-weight-bold" style="color: #0d47a1; font-size: 0.9rem;">
                                            <i class="fa fa-comment mr-2"></i>Additional Information
                                            <i class="fa fa-chevron-down float-right"></i>
                                        </h6>
                                    </div>
                                    <div id="additionalInfoCollapse" class="collapse">
                                        <div class="card-body" style="padding: 15px;">
                                            <small class="text-muted d-block mb-1">Pickup Remark</small>
                                            <p class="mb-2"><span id="viewNotes">-</span></p>

                                            <small class="text-muted d-block mb-1">Picked Remark</small>
                                            <p class="mb-0"><span id="viewPickedRemark">-</span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Cancellation Info - Only shown if cancelled -->
                            <div id="cancelInfoSection" style="display: none;">
                                <div class="alert alert-danger" style="padding: 10px 15px;">
                                    <h6 class="mb-2" style="font-size: 0.9rem;"><i class="fa fa-ban"></i> Cancellation
                                        Information</h6>
                                    <p class="mb-1" style="font-size: 0.85rem;"><strong>Cancelled By:</strong> <span
                                            id="viewCancelledBy">-</span></p>
                                    <p class="mb-1" style="font-size: 0.85rem;"><strong>Cancelled On:</strong> <span
                                            id="viewCancelledOn">-</span></p>
                                    <p class="mb-0" style="font-size: 0.85rem;"><strong>Reason:</strong> <span
                                            id="viewCancelReason">-</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer" style="padding: 10px 15px;">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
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
                                                    id="allocatePickupNo">-</span>
                                            </p>
                                            <p class="mb-2"><strong>Pickup Date:</strong> <span
                                                    id="allocatePickupDate">-</span></p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-2"><strong>Customer:</strong> <span
                                                    id="allocateCustomer">-</span>
                                            </p>
                                            <p class="mb-0"><strong>Address:</strong> <span
                                                    id="allocateAddress">-</span>
                                            </p>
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
                                                <input type="text" class="form-control form-control-sm" id="vehicleNo"
                                                    name="vehicleNo" placeholder="e.g. KAA 123X" required>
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
                            <button type="button" class="close modern-close" data-dismiss="modal" aria-label="Close">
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
                                                        placeholder="Enter account number" required autocomplete="off">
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
                                                            id="shipFromPhoneNumberCode" name="shipFromPhoneNumberCode">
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
            <!-- Modal 1: Arrival Confirmation -->
            <div class="modal fade" id="arrivalModal" tabindex="-1" data-backdrop="static" role="dialog"
                aria-labelledby="arrivalModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-warning text-white">
                            <h5 class="modal-title" id="arrivalModalLabel">
                                <i class="fa fa-map-marker"></i> Confirm Arrival at Pickup Location
                            </h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="arrivalForm">
                                <input type="hidden" id="arrivalPickupId" name="pickupId">

                                <!-- Pickup Info Card -->
                                <div class="alert alert-info mb-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="mb-1"><strong>Pickup No:</strong> <span
                                                    id="arrivalPickupNo">-</span></p>
                                            <p class="mb-1"><strong>Customer:</strong> <span
                                                    id="arrivalCustomer">-</span></p>
                                            <p class="mb-1"><strong>Driver:</strong> <span id="arrivalDriver">-</span>
                                            </p>
                                            <p class="mb-0"><strong>Driver Phone:</strong> <span
                                                    id="arrivalDriverPhone">-</span></p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-1"><strong>Address:</strong> <span id="arrivalAddress">-</span>
                                            </p>
                                            <p class="mb-0"><strong>Pickup Date:</strong> <span
                                                    id="arrivalPickupDate">-</span></p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Arrival Confirmation -->
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="mb-3"><i class="fa fa-clock"></i> Arrival Information</h6>

                                        <div class="alert alert-warning">
                                            <i class="fa fa-info-circle"></i> Please confirm that you have arrived at the
                                            pickup location.
                                        </div>

                                        <div class="form-group">
                                            <label for="arrivalTime">Arrival Time <span
                                                    class="text-danger">*</span></label>
                                            <input type="datetime-local" class="form-control" id="arrivalTime"
                                                name="arrivalTime" required readonly>
                                            <small class="form-text text-muted">Auto-filled with current time (EAT +3
                                                hours)</small>
                                        </div>

                                        {{-- <div class="form-group mb-0">
                                <label for="arrivalNotes">Notes (Optional)</label>
                                <textarea class="form-control" id="arrivalNotes" name="arrivalNotes"
                                    rows="3" placeholder="Any additional information about your arrival..."></textarea>
                            </div> --}}
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                <i class="fa fa-times"></i> Cancel
                            </button>
                            <button type="button" class="btn btn-warning" id="submitArrival">
                                <i class="fa fa-check"></i> Confirm Arrival
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal 2: Pickup Confirmation -->
            <div class="modal fade" id="pickupConfirmModal" tabindex="-1" data-backdrop="static" role="dialog"
                aria-labelledby="pickupConfirmModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title" id="pickupConfirmModalLabel">
                                <i class="fa fa-box"></i> Confirm Package Pickup
                            </h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="pickupConfirmForm">
                                <input type="hidden" id="pickupConfirmPickupId" name="pickupId">

                                <!-- Pickup Info Card -->
                                <div class="alert alert-info mb-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="mb-1"><strong>Pickup No:</strong> <span
                                                    id="pickupConfirmPickupNo">-</span></p>
                                            <p class="mb-1"><strong>Customer:</strong> <span
                                                    id="pickupConfirmCustomer">-</span></p>
                                            <p class="mb-1"><strong>Driver:</strong> <span
                                                    id="pickupConfirmDriver">-</span></p>
                                            <p class="mb-0"><strong>Driver Phone:</strong> <span
                                                    id="pickupConfirmDriverPhone">-</span></p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-1"><strong>Address:</strong> <span
                                                    id="pickupConfirmAddress">-</span></p>
                                            <p class="mb-0"><strong>Pickup Date:</strong> <span
                                                    id="pickupConfirmPickupDate">-</span></p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Pickup Confirmation -->
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="mb-3"><i class="fa fa-check-circle"></i> Package Pickup Details</h6>

                                        <div class="alert alert-info">
                                            <i class="fa fa-info-circle"></i> Please confirm that you have collected the
                                            package from the customer.
                                        </div>

                                        <div class="form-group">
                                            <label for="pickupConfirmTime">Pickup Time <span
                                                    class="text-danger">*</span></label>
                                            <input type="datetime-local" class="form-control" id="pickupConfirmTime"
                                                name="pickupTime" required readonly>
                                            <small class="form-text text-muted">Auto-filled with current time (EAT +3
                                                hours)</small>
                                        </div>

                                        <div class="form-group mb-0">
                                            <label for="pickupConfirmRemark">Pickup Remarks <span
                                                    class="text-danger">*</span></label>
                                            <textarea class="form-control" id="pickupConfirmRemark" name="pickupRemark" rows="4" maxlength="200" required
                                                placeholder="Package condition, number of items, special notes..."></textarea>
                                            <small class="form-text text-muted">
                                                <span id="pickupRemarkCount">0</span>/200 characters
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                <i class="fa fa-times"></i> Cancel
                            </button>
                            <button type="button" class="btn btn-info" id="submitPickupConfirm">
                                <i class="fa fa-check"></i> Confirm Pickup
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal 3: Hub Reception Confirmation -->
            <div class="modal fade" id="hubReceptionModal" tabindex="-1" data-backdrop="static" role="dialog"
                aria-labelledby="hubReceptionModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title" id="hubReceptionModalLabel">
                                <i class="fa fa-building"></i> Confirm Hub Reception
                            </h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="hubReceptionForm">
                                <input type="hidden" id="hubReceptionPickupId" name="pickupId">

                                <!-- Pickup Info Card -->
                                <div class="alert alert-info mb-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="mb-1"><strong>Pickup No:</strong> <span
                                                    id="hubReceptionPickupNo">-</span></p>
                                            <p class="mb-1"><strong>Customer:</strong> <span
                                                    id="hubReceptionCustomer">-</span></p>
                                            <p class="mb-1"><strong>Driver:</strong> <span
                                                    id="hubReceptionDriver">-</span></p>
                                            <p class="mb-0"><strong>Driver Phone:</strong> <span
                                                    id="hubReceptionDriverPhone">-</span></p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-1"><strong>Address:</strong> <span
                                                    id="hubReceptionAddress">-</span></p>
                                            <p class="mb-0"><strong>Pickup Date:</strong> <span
                                                    id="hubReceptionPickupDate">-</span></p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Hub Reception Confirmation -->
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="mb-3"><i class="fa fa-warehouse"></i> Hub Reception Details</h6>

                                        <div class="alert alert-success">
                                            <i class="fa fa-info-circle"></i> Please confirm that the package has been
                                            received at the hub.
                                        </div>

                                        <div class="form-group">
                                            <label for="hubReceivedTime">Received Time <span
                                                    class="text-danger">*</span></label>
                                            <input type="datetime-local" class="form-control" id="hubReceivedTime"
                                                name="receivedTime" required readonly>
                                            <small class="form-text text-muted">Auto-filled with current time (EAT +3
                                                hours)</small>
                                        </div>

                                        {{-- <div class="form-group mb-0">
                                <label for="hubReceptionNotes">Notes (Optional)</label>
                                <textarea class="form-control" id="hubReceptionNotes" name="hubNotes"
                                    rows="3" placeholder="Any additional information about the package condition..."></textarea>
                            </div> --}}
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                <i class="fa fa-times"></i> Cancel
                            </button>
                            <button type="button" class="btn btn-success" id="submitHubReception">
                                <i class="fa fa-check"></i> Confirm Reception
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
            // ➕ NEW: Arrived Card Click Handler
            $('#arrivedCard').click(function() {
                currentFilter = 'arrived';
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

                            // Driver info
                            $('#viewDriver').text(pickup.driver_name || 'Not Allocated');
                            $('#viewDriverPhone').text(pickup.driver_phone || 'N/A');
                            $('#viewVehicle').text(pickup.vehicle || 'N/A');
                            $('#viewVehicleType').text(pickup.vehicle_type || 'N/A');

                            // Milestone dates
                            $('#viewAllocatedDate').text(pickup.allocated_date ||
                                'Not yet allocated');
                            $('#viewArrivedDate').text(pickup.arrived_date ||
                                'Not yet arrived');
                            $('#viewPickedDate').text(pickup.picked_date || 'Not yet picked');
                            $('#viewReceivedDate').text(pickup.received_date ||
                                'Not yet received');

                            // Additional Information
                            $('#viewNotes').text(pickup.notes || 'N/A');
                            $('#viewPickedRemark').text(pickup.picked_remark || 'N/A');

                            // Status badge styling
                            const statusBadge = $('#viewStatusBadge');
                            const status = pickup.status;

                            statusBadge.removeClass().addClass('badge badge-lg');

                            switch (status) {
                                case 'Request':
                                    statusBadge.css({
                                        'backgroundColor': '#007bff',
                                        'color': '#fff'
                                    });
                                    break;
                                case 'Pending Pickup':
                                    statusBadge.css({
                                        'backgroundColor': '#ffc107',
                                        'color': '#111'
                                    });
                                    break;
                                case 'Allocated':
                                    statusBadge.css({
                                        'backgroundColor': '#28a745',
                                        'color': '#fff'
                                    });
                                    break;
                                case 'Arrived':
                                    statusBadge.css({
                                        'backgroundColor': '#6610f2',
                                        'color': '#fff'
                                    });
                                    break;
                                case 'Picked':
                                    statusBadge.css({
                                        'backgroundColor': '#17a2b8',
                                        'color': '#fff'
                                    });
                                    break;
                                case 'Delivered':
                                case 'Received At Hub':
                                    statusBadge.css({
                                        'backgroundColor': '#28a745',
                                        'color': '#fff'
                                    });
                                    break;
                                case 'Cancelled':
                                    statusBadge.css({
                                        'backgroundColor': '#6c757d',
                                        'color': '#fff'
                                    });
                                    break;
                                case 'Overdue':
                                    statusBadge.css({
                                        'backgroundColor': '#fd7e14',
                                        'color': '#fff'
                                    });
                                    break;
                                default:
                                    statusBadge.css({
                                        'backgroundColor': '#6c757d',
                                        'color': '#fff'
                                    });
                            }

                            // Cancellation info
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

            // ✅ ADD THIS NEW CODE - Milestone tracking with separate modals
            $(document).on('click', '.milestonePickup', function() {
                let pickupId = $(this).data('pickup-id');
                let pickupNo = $(this).data('pickup-no');
                let currentStatus = $(this).data('status');

                // Fetch pickup details
                $.ajax({
                    url: '/pickups/' + pickupId,
                    type: 'GET',
                    success: function(response) {
                        if (response.success) {
                            let pickup = response.data;

                            // Get current datetime with +3 hours
                            let now = new Date();
                            now.setHours(now.getHours() + 3);
                            let datetimeLocal = now.toISOString().slice(0, 16);

                            // Open appropriate modal based on status
                            if (currentStatus === 'Allocated') {
                                // Open Arrival Modal
                                $('#arrivalPickupId').val(pickupId);
                                $('#arrivalPickupNo').text(pickup.pickup_request_no || 'N/A');
                                $('#arrivalCustomer').text(pickup.customer_name);
                                $('#arrivalDriver').text(pickup.driver_name || 'Not Assigned');
                                $('#arrivalDriverPhone').text(pickup.driver_phone || 'N/A');
                                $('#arrivalAddress').text(pickup.address);
                                $('#arrivalPickupDate').text(pickup.pickup_date);
                                $('#arrivalTime').val(datetimeLocal);
                                $('#arrivalModal').modal('show');

                            } else if (currentStatus === 'Arrived') {
                                // Open Pickup Confirmation Modal
                                $('#pickupConfirmPickupId').val(pickupId);
                                $('#pickupConfirmPickupNo').text(pickup.pickup_request_no ||
                                    'N/A');
                                $('#pickupConfirmCustomer').text(pickup.customer_name);
                                $('#pickupConfirmDriver').text(pickup.driver_name ||
                                    'Not Assigned');
                                $('#pickupConfirmDriverPhone').text(pickup.driver_phone ||
                                    'N/A');
                                $('#pickupConfirmAddress').text(pickup.address);
                                $('#pickupConfirmPickupDate').text(pickup.pickup_date);
                                $('#pickupConfirmTime').val(datetimeLocal);
                                $('#pickupConfirmModal').modal('show');

                            } else if (currentStatus === 'Picked') {
                                // Open Hub Reception Modal
                                $('#hubReceptionPickupId').val(pickupId);
                                $('#hubReceptionPickupNo').text(pickup.pickup_request_no ||
                                    'N/A');
                                $('#hubReceptionCustomer').text(pickup.customer_name);
                                $('#hubReceptionDriver').text(pickup.driver_name ||
                                    'Not Assigned');
                                $('#hubReceptionDriverPhone').text(pickup.driver_phone ||
                                    'N/A');
                                $('#hubReceptionAddress').text(pickup.address);
                                $('#hubReceptionPickupDate').text(pickup.pickup_date);
                                $('#hubReceivedTime').val(datetimeLocal);
                                $('#hubReceptionModal').modal('show');
                            }
                        }
                    },
                    error: function(xhr) {
                        showNotification('Error loading pickup details: ' + (xhr.responseJSON
                            ?.message || 'Unknown error'), 'error');
                    }
                });
            });

            // Character counter for pickup remark
            $('#pickupConfirmRemark').on('input', function() {
                let count = $(this).val().length;
                $('#pickupRemarkCount').text(count);
            });

            // Submit Arrival Confirmation
            $('#submitArrival').click(function() {
                let formData = {
                    pickupId: $('#arrivalPickupId').val(),
                    arrivalTime: $('#arrivalTime').val(),
                    arrivalNotes: $('#arrivalNotes').val()
                };

                if (!formData.arrivalTime) {
                    showNotification('Please provide arrival time', 'warning');
                    return;
                }

                $('#submitArrival').prop('disabled', true).html(
                    '<i class="fa fa-spinner fa-spin"></i> Confirming...');

                $.ajax({
                    url: '/pickups/milestone',
                    type: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            swal({
                                title: 'Success',
                                text: response.message,
                                icon: 'success',
                                button: false,
                                timer: 2000
                            }).then(function() {
                                $('#arrivalModal').modal('hide');
                                window.location.reload();
                            });
                        } else {
                            showNotification(response.message, 'error');
                            $('#submitArrival').prop('disabled', false).html(
                                '<i class="fa fa-check"></i> Confirm Arrival');
                        }
                    },
                    error: function(xhr) {
                        showNotification('Error confirming arrival: ' + (xhr.responseJSON
                            ?.message || 'Unknown error'), 'error');
                        $('#submitArrival').prop('disabled', false).html(
                            '<i class="fa fa-check"></i> Confirm Arrival');
                    }
                });
            });

            // Submit Pickup Confirmation
            $('#submitPickupConfirm').click(function() {
                let formData = {
                    pickupId: $('#pickupConfirmPickupId').val(),
                    pickupTime: $('#pickupConfirmTime').val(),
                    pickupRemark: $('#pickupConfirmRemark').val().trim()
                };

                if (!formData.pickupTime) {
                    showNotification('Please provide pickup time', 'warning');
                    return;
                }

                if (!formData.pickupRemark || formData.pickupRemark.length < 10) {
                    showNotification('Please provide detailed pickup remarks (at least 10 characters)',
                        'warning');
                    return;
                }

                $('#submitPickupConfirm').prop('disabled', true).html(
                    '<i class="fa fa-spinner fa-spin"></i> Confirming...');

                $.ajax({
                    url: '/pickups/milestone',
                    type: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            swal({
                                title: 'Success',
                                text: response.message,
                                icon: 'success',
                                button: false,
                                timer: 2000
                            }).then(function() {
                                $('#pickupConfirmModal').modal('hide');
                                window.location.reload();
                            });
                        } else {
                            showNotification(response.message, 'error');
                            $('#submitPickupConfirm').prop('disabled', false).html(
                                '<i class="fa fa-check"></i> Confirm Pickup');
                        }
                    },
                    error: function(xhr) {
                        showNotification('Error confirming pickup: ' + (xhr.responseJSON
                            ?.message || 'Unknown error'), 'error');
                        $('#submitPickupConfirm').prop('disabled', false).html(
                            '<i class="fa fa-check"></i> Confirm Pickup');
                    }
                });
            });

            // Submit Hub Reception
            $('#submitHubReception').click(function() {
                let formData = {
                    pickupId: $('#hubReceptionPickupId').val(),
                    receivedTime: $('#hubReceivedTime').val(),
                    hubNotes: $('#hubReceptionNotes').val()
                };

                if (!formData.receivedTime) {
                    showNotification('Please provide received time', 'warning');
                    return;
                }

                $('#submitHubReception').prop('disabled', true).html(
                    '<i class="fa fa-spinner fa-spin"></i> Confirming...');

                $.ajax({
                    url: '/pickups/milestone',
                    type: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            swal({
                                title: 'Success',
                                text: response.message,
                                icon: 'success',
                                button: false,
                                timer: 2000
                            }).then(function() {
                                $('#hubReceptionModal').modal('hide');
                                window.location.reload();
                            });
                        } else {
                            showNotification(response.message, 'error');
                            $('#submitHubReception').prop('disabled', false).html(
                                '<i class="fa fa-check"></i> Confirm Reception');
                        }
                    },
                    error: function(xhr) {
                        showNotification('Error confirming reception: ' + (xhr.responseJSON
                            ?.message || 'Unknown error'), 'error');
                        $('#submitHubReception').prop('disabled', false).html(
                            '<i class="fa fa-check"></i> Confirm Reception');
                    }
                });
            });

            // Reset modals when closed
            $('#arrivalModal').on('hidden.bs.modal', function() {
                $('#arrivalForm')[0].reset();
                $('#submitArrival').prop('disabled', false).html(
                    '<i class="fa fa-check"></i> Confirm Arrival');
            });

            $('#pickupConfirmModal').on('hidden.bs.modal', function() {
                $('#pickupConfirmForm')[0].reset();
                $('#pickupRemarkCount').text('0');
                $('#submitPickupConfirm').prop('disabled', false).html(
                    '<i class="fa fa-check"></i> Confirm Pickup');
            });

            $('#hubReceptionModal').on('hidden.bs.modal', function() {
                $('#hubReceptionForm')[0].reset();
                $('#submitHubReception').prop('disabled', false).html(
                    '<i class="fa fa-check"></i> Confirm Reception');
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
