@extends('layouts.app')
@section('title', 'Settings')


@section('content')
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home"
                aria-selected="true">Profile</a>
        </li>
    </ul>
    <div class="tab-content pt-1 mt-0" id="myTabContent">
        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
            <div class="row">
                <div class="col-md-12">
                    {{-- <button class="btn btn-primary btn-sm float-right" data-toggle="modal" data-target="#addUserModal">
                    <i class="fa fa-plus"></i> User
                </button> --}}

                    <!-- The Create Modal -->
                    <div class="modal fade" id="addUserModal" tabindex="-1" data-backdrop="static" data-keyboard="false"
                        role="dialog">
                        <div class="modal-dialog ">
                            <div class="modal-content">
                                <!-- Modal Header -->
                                <div class="modal-header">
                                    <h4 class="modal-title">Add Fit Express User</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <form id="addUserForm">
                                    <!-- Modal body -->
                                    <div class="modal-body pt-0">
                                        <div class="form-group row">
                                            <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                                <label for="UserID" class="control-label">User Name</label>
                                                <select name="UserID" id="UserID" class="form-control form-control-sm">
                                                    <option value="" disabled selected>Select Name</option>
                                                    @foreach ($users as $user)
                                                        <option value="{{ $user->ID }}">{{ $user->full_name }} <span
                                                                class="text-muted">({{ $user->EmployeeCode }})</span>
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                                <label for="Upsaccountno" class="control-label">Account No</label>
                                                <input type="text" name="Upsaccountno" id="Upsaccountno"
                                                    class="form-control form-control-sm" required>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                                <label for="Upsloginid" class="control-label ">Login ID</label>
                                                <input type="text" name="Upsloginid" id="Upsloginid"
                                                    class="form-control form-control-sm" required>
                                            </div>
                                            <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                                <label for="Upsapiid" class="control-label">API Token ID</label>
                                                <input type="text" name="Upsapiid" id="Upsapiid"
                                                    class="form-control form-control-sm" required>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                                <label for="Upsshippingaccountno" class="control-label"> Shipping
                                                    Account No</label>
                                                <input type="text" name="Upsshippingaccountno" id="Upsshippingaccountno"
                                                    class="form-control form-control-sm" required>
                                            </div>
                                            <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                                <label for="accountType" class="control-label">Account Type</label>
                                                <select name="accountType" id="accountType"
                                                    class="form-control form-control-sm p-1">
                                                    <option value="CUSTOMER">Customer</option>
                                                    <!-- Agent AccountCustomer, Admin-->
                                                    <option value="FITADMIN">FITUser</option>
                                                    <option value="ADMIN">Admin</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                                <label for="Upsloginpassword" class="contorl-label ">Login
                                                    Password</label>
                                                <input type="password" name="Upsloginpassword" id="Upsloginpassword"
                                                    class="form-control form-control-sm" required>
                                            </div>
                                            <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                                <label for="Confirm_Upsloginpassword" class="contorl-label ">Confirm
                                                    Password</label>
                                                <input type="password" name="Confirm_Upsloginpassword"
                                                    id="Confirm_Upsloginpassword" class="form-control form-control-sm"
                                                    required>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                                <div class="custom-control custom-switch">
                                                    <input type="checkbox" class="custom-control-input" id="isAdmin"
                                                        name="isAdmin">
                                                    <label class="custom-control-label" for="isAdmin">Is Admin</label>
                                                </div>
                                            </div>
                                            <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                                <div class="custom-control custom-switch">
                                                    <input type="checkbox" class="custom-control-input" id="isManager"
                                                        name="isManager">
                                                    <label class="custom-control-label" for="isManager">Is Manager</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                                <div class="custom-control custom-switch">
                                                    <input type="checkbox" class="custom-control-input"
                                                        id="cancelShipment" name="cancelShipment">
                                                    <label class="custom-control-label" for="cancelShipment">Cancel
                                                        Shipment</label>
                                                </div>
                                            </div>
                                            <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                                <div class="custom-control custom-switch">
                                                    <input type="checkbox" class="custom-control-input"
                                                        id="createShiment" name="createShiment">
                                                    <label class="custom-control-label" for="createShiment">Create
                                                        Shipment</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row text-center">
                                            <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                                <div class="custom-control custom-switch">
                                                    <input type="checkbox" class="custom-control-input"
                                                        id="createLocalWaybillno" name="createLocalWaybillno">
                                                    <label class="custom-control-label" for="createLocalWaybillno">Create
                                                        local Waybill No</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="addUserFormErrors" class="alert alert-danger d-none"></div>
                                    </div>
                                    <!-- Modal footer -->
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-warning btn-sm"
                                            data-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-success btn-sm">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="display nowrap table table-bordered table-hover table-sm " id="profilesTable">
                    <thead>
                        <th>Ful Name</th>
                        <th>Email</th>
                        <th>Account Type</th>
                        {{-- <th>Login ID</th>
                    <th>API TOKEN</th> --}}
                        <th>Status</th>
                        <th>Options</th>
                    </thead>
                    @foreach ($userProfiles as $userProfile)
                        <tr
                            style="background-color: rgb({{ $userProfile->userProfile->Status == 'Active' ? '' : '240, 236, 223' }});">
                            <td>{{ $userProfile->full_name }}</td>
                            <td>{{ $userProfile->Email }}</td>
                            <td>{{ $userProfile->userProfile->AccountType ?? '' }}</td>
                            {{-- <td>{{ Crypt::decryptString($userProfile->UPSLoginID) ?? 'is-invalid' }}</td> --}}
                            {{-- <td>{{ Crypt::decryptString($userProfile->UPSAPIID) ?? 'is-invalid' }}</td> --}}
                            {{-- <td>{{ Crypt::decryptString($userProfile->UPSPassCode) ?? 'is-invalid'}}</td> --}}
                            <td>{{ $userProfile->userProfile->Status ? 'Active' : 'InActive' }}</td>
                            <td>
                                <a href="#" id="{{ $userProfile->userProfile->UserID }}"
                                    onclick="editProfile(this.id);"><i class="mdi mdi-grease-pencil"></i></a> &nbsp;
                                <a href="#" id="{{ $userProfile->userProfile->UserID }}"><i class="fa fa-ban"
                                        aria-hidden="true"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
            <!-- The Edit Modal -->
            <div class="modal fade" id="editModal" tabindex="-1" data-backdrop="static" data-keyboard="false"
                role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <!-- Modal Header -->
                        <div class="modal-header p-1">
                            {{-- <h4 class="modal-title">Edit Profile</h4> --}}
                            <div class="text-center">
                                <p class="fs-30" for="fullName" id="fullName"></p>
                            </div>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <form id="editForm">
                            <!-- Modal body -->
                            <div class="modal-body">
                                @csrf
                                @method('put')
                                <div class="">
                                    <div class="form-group row">
                                        <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                            <label for="editUserID" class="control-label">User Name</label>
                                            <select name="editUserID" id="editUserID"
                                                class="form-control form-control-sm" disabled>
                                                <option value="" disabled selected>Select Name</option>
                                                @foreach ($users as $user)
                                                    <option value="{{ $user->ID }}">{{ $user->full_name }} <span
                                                            class="text-muted">({{ $user->EmployeeCode }})</span>
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                            <label for="editUpsaccountno" class="control-label"> Account No</label>
                                            <input type="text" name="editUpsaccountno" id="editUpsaccountno"
                                                class="form-control form-control-sm" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                            <label for="editUpsshippingaccountno" class="control-label"> Shipping Account
                                                No</label>
                                            <input type="text" name="editUpsshippingaccountno"
                                                id="editUpsshippingaccountno" class="form-control form-control-sm"
                                                required>
                                        </div>
                                        <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                            <label for="editaccountType" class="control-label">Account Type</label>
                                            <select name="editaccountType" id="editaccountType"
                                                class="form-control form-control-sm p-1">
                                                <option value="CUSTOMER">Customer</option>
                                                <!-- Agent AccountCustomer, Admin-->
                                                <option value="FITUSER">FITUser</option>
                                                <option value="ADMIN">Admin</option>
                                            </select>
                                        </div>
                                    </div>


                                    <div class="form-group row">
                                        <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                            <label for="editUpsloginid" class="control-label ">Login ID</label>
                                            <input type="text" name="editUpsloginid" id="editUpsloginid"
                                                class="form-control form-control-sm" required>
                                        </div>
                                        <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                            <label for="editUpsapiid" class="control-label">API Token ID</label>
                                            <input type="text" name="editUpsapiid" id="editUpsapiid"
                                                class="form-control form-control-sm" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                            <label for="editUpsloginpassword" class="contorl-label "> Login
                                                Password</label>
                                            <input type="password" name="editUpsloginpassword" id="editUpsloginpassword"
                                                class="form-control form-control-sm" required>
                                        </div>
                                        <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                            <label for="editConfirm_Upsloginpassword" class="contorl-label ">Confirm
                                                Password</label>
                                            <input type="password" name="editConfirm_Upsloginpassword"
                                                id="editConfirm_Upsloginpassword" class="form-control form-control-sm"
                                                required>
                                        </div>
                                    </div>
                                    <div class="reports"></div>
                                    <div class="row">
                                        <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" class="custom-control-input" id="editisAdmin"
                                                    name="editisAdmin">
                                                <label class="custom-control-label" for="editisAdmin">Is Admin</label>
                                            </div>
                                        </div>
                                        <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" class="custom-control-input" id="editisManager"
                                                    name="editisManager">
                                                <label class="custom-control-label" for="editisManager">Is Manager</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" class="custom-control-input"
                                                    id="editcancelShipment" name="editcancelShipment">
                                                <label class="custom-control-label" for="editcancelShipment">Cancel
                                                    Shipment</label>
                                            </div>
                                        </div>
                                        <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" class="custom-control-input"
                                                    id="editcreateShiment" name="editcreateShiment">
                                                <label class="custom-control-label" for="editcreateShiment">Create
                                                    Shipment</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row text-center">
                                        <div class="col-* col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" class="custom-control-input"
                                                    id="editLocalWaybillno" name="editLocalWaybillno">
                                                <label class="custom-control-label" for="editLocalWaybillno">Create local
                                                    Waybill No</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="updateUserFormErrors" class="alert alert-danger d-none"></div>
                                </div>
                                <input type="hidden" name="UpdateUserID" id="UpdateUserID" class="">
                            </div>

                            <!-- Modal footer -->
                            <div class="modal-footer">
                                <button type="button" class="btn btn-warning" data-dismiss="modal"
                                    id="closeButton">Close</button>
                                <button type="button" class="btn btn-success" id="updateButton"
                                    onclick="updateProfile()">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        $(function() {
            $('#profilesTable').DataTable({
                stateSave: true,
                initComplete: function() {
                    $("#profilesTable_length").css('width', 'auto');
                    if (true) {
                        $("#profilesTable_filter").append(
                            ' <button class="btn btn-primary btn-sm float-right" data-toggle="modal" data-target="#addUserModal"><i class="fa fa-plus"></i> User</button>'
                        );
                    }
                }
            });
            $('form#addUserForm').on('submit', function(e) {
                e.preventDefault();
                $('#addUserModal').modal('hide');
                let user_data = $('form#addUserForm').serializeArray();
                /*Send data for creation*/
                $.ajax({
                    url: '/settings',
                    type: 'POST',
                    datatype: 'json',
                    "data": user_data,
                    success: function(response) {
                        $('.overlay').hide();
                        swal({
                            title: response.title.toUpperCase(),
                            text: response.message,
                            icon: response.icon,
                            buttons: 'Okay',
                        }).then((willDo) => {

                            $('#editForm')[0].reset();
                            window.location.reload();
                        });
                    },
                    error: function(error) {
                        $('#addUserModal').modal('show');
                        let errors = error.responseJSON;
                        $('#addUserFormErrors').removeClass('d-none').empty();
                        $('#addUserFormErrors').append('<strong>' + errors.message ?? '' +
                            '</strong>');
                        if (errors.errors) {
                            $('#addUserFormErrors').append('<ul id="errors"></ul>');
                            let errObj = JSON.parse((JSON.stringify(errors.errors)));
                            let objVals = (Object.values(errObj));
                            $.each(objVals, function(index, val) {
                                $.each(val, (ind, cont) => {
                                    $('#errors').append('<li>' + cont ?? '' +
                                        '</li>');
                                });
                            });
                        }
                    }
                });

            });

            $('#editaccountType').on('change', function() {
                let selected_value = $(this).val();
                let print = $('.reports');
                print.addClass('alert alert-warning');
                switch (selected_value) {
                    case 'CUSTOMER':
                        print.html('<span class=""> Give: Create Shipment</span>')
                        break;
                    case 'ADMIN':
                        print.html('<span class=""> Give: All Permissions</span>')
                        break;
                    case 'FITUSER':
                        print.html('<span class=""> Give: [Create Shipment, Create Local Shipment]</span>')
                        break;
                    default:
                        print.removeClass('alert alert-warning');
                        print.html('');
                        break;
                }
            });

        });

        /*Show update modal*/
        function editProfile(id) {
            /* get the profile data ajax*/
            $.ajax({
                url: '/settings/' + id + '/edit',
                type: 'GET',
                datatype: 'json',
                success: function(response) {
                    console.log(response);
                    /*console.log(response);
                        console.log((response.CreateLocalWaybillNo == 1));*/
                    if (response.toString().length > 0) {
                        /*Show the modal*/
                        $('#editModal').modal('show');

                        $('#editUserID').val(response.UserID);

                        $('#fullName').text(response.Username);
                        $('#UpdateUserID').val(response.UserID);
                        $('#editUpsshippingaccountno').val(response.ShippingAccount);
                        $('#editUpsaccountno').val(response.ClientCode);

                        $('#editaccountType').val(response.AccountType);
                        $('#editUpsloginid').val(response.UPSLoginID);
                        $('#editUpsapiid').val(response.UPSAPIID);

                        $('#editcancelShipment').prop('checked', (response.CancelShipment == 1) ? true : false);
                        $('#editLocalWaybillno').prop('checked', ((response.CreateLocalWaybillNo == 1) ? true :
                            false));

                        $('#editcreateShiment').prop('checked', (response.CreateShipment == 1) ? true : false);
                        $('#editisAdmin').prop('checked', (response.IsAdmin == 1) ? true : false);
                        $('#editisManager').prop('checked', (response.IsManager == 1) ? true : false);

                    } else {
                        $('#editModal').modal('hide');
                    }
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }

        /*sendupdate data to server*/
        function updateProfile() {
            $('#editModal').modal('hide');

            /*Get form data -- serialize*/
            let data = $('#editForm').serializeArray();
            console.log(data);
            let id = $('#UpdateUserID').val();
            $.ajax({
                url: 'settings/' + id,
                type: 'POST',
                datatype: 'json',
                "data": data,
                success: function(response) {
                    console.log(response);
                    /**/
                    $('.overlay').hide();
                    /* show alert*/
                    swal({
                        title: response.title,
                        text: response.message,
                        icon: response.icon,
                        buttons: 'Okay',
                    }).then((willDo) => {
                        /*reset edit modal form*/
                        $('#editForm')[0].reset();
                        window.location.reload();
                    });

                },
                error: function(error) {
                    let errors = error.responseJSON;
                    /*show the modal*/
                    $('#editModal').modal('show');
                    $('#updateUserFormErrors').removeClass('d-none').empty();
                    $('#updateUserFormErrors').append('<strong>' + errors.message ?? '' +
                        '</strong>');
                    if (errors.errors) {
                        $('#updateUserFormErrors').append('<ul id="editErrors"></ul>');
                        let errObj = JSON.parse((JSON.stringify(errors.errors)));
                        let objVals = (Object.values(errObj));
                        $.each(objVals, function(index, val) {
                            $.each(val, (ind, cont) => {
                                $('#editErrors').append('<li>' + cont ?? '' +
                                    '</li>');
                            });
                        });
                    } /**/
                }
            });
        }
    </script>
@endsection
