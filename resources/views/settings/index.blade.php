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
                <div class="modal fade" id="addUserModal" tabindex="-1" data-backdrop="static" data-keyboard="false" role="dialog">
                    <div class="modal-dialog ">
                        <div class="modal-content">
                            <!-- Modal Header -->
                            <div class="modal-header">
                                <h4 class="modal-title">Add Fit Express User</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <form id="addUserForm">
                                <!-- Modal body -->
                                <div class="modal-body">
                                    <div class="form-group row">
                                        <label for="UserID" class="control-label col-md-4">User Name</label>
                                        <div class="col-md-8">
                                            <select name="UserID" id="UserID" class="form-control form-control-sm">
                                                <option value="" disabled selected>Select Name</option>
                                                @foreach ($users as $user)
                                                    <option value="{{ $user->ID}}">{{ $user->full_name }} <span class="text-muted">({{ $user->EmployeeCode }})</span> </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="Upsaccountno" class="control-label col-md-4">UPS Account No</label>
                                        <div class="col-md-8">
                                            <input type="text" name="Upsaccountno" id="Upsaccountno"
                                                class="form-control form-control-sm" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="Upsloginid" class="control-label col-md-4">Login ID</label>
                                        <div class="col-md-8">
                                            <input type="text" name="Upsloginid" id="Upsloginid"
                                                class="form-control form-control-sm" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="Upsapiid" class="control-label col-md-4">API Token ID</label>
                                        <div class="col-md-8">
                                            <input type="text" name="Upsapiid" id="Upsapiid"
                                                class="form-control form-control-sm" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="Upsshippingaccountno" class="control-label col-md-4">UPS Shipping Acc</label>
                                        <div class="col-md-8">
                                            <input type="text" name="Upsshippingaccountno" id="Upsshippingaccountno"
                                                class="form-control form-control-sm" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="Upsloginpassword" class="contorl-label col-md-4">UPS Login Password</label>
                                        <div class="col-md-8">
                                            <input type="password" name="Upsloginpassword" id="Upsloginpassword"
                                                class="form-control form-control-sm" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="Confirm_Upsloginpassword" class="contorl-label col-md-4">Confirm Password</label>
                                        <div class="col-md-8">
                                            <input type="password" name="Confirm_Upsloginpassword" id="Confirm_Upsloginpassword"
                                                class="form-control form-control-sm" required>
                                        </div>
                                    </div>
                                    <!-- <div class="custom-control custom-switch row">
                                        <label class="custom-control-label col-md-4" for="isAdmin">Is Admin</label>
                                        <div class="col-md-8">
                                         <input type="checkbox" class="custom-control-input" id="isAdmin" name="isAdmin">
                                        <div>
                                    </div> -->
                                    <ul id="addUserFormErrors" class="alert alert-danger d-none"></ul>
                                </div>
                                <!-- Modal footer -->
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-warning btn-sm" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-success btn-sm" >Submit</button>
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
                        <th>Login ID</th>
                        <th>API TOKEN</th>
                        <th>Status</th>
                        <th>Options</th>
                    </thead>
                @foreach ($userProfiles as $userProfile)
                <tr
                    style="background-color: rgb({{ $userProfile->userProfile->Status == 'Active' ? '' : '240, 236, 223' }});">
                    <td>{{ $userProfile->full_name }}</td>
                    <td>{{ $userProfile->Email }}</td>
                    <td>{{ $userProfile->userProfile->AccountType ?? '' }}</td>
                    <td>{{ Crypt::decryptString($userProfile->UPSLoginID) ?? 'is-invalid'}}</td>
                    <td>{{ Crypt::decryptString($userProfile->UPSAPIID) ?? 'is-invalid' }}</td>
                    {{-- <td>{{ Crypt::decryptString($userProfile->UPSPassCode) ?? 'is-invalid'}}</td> --}}
                    <td>{{ $userProfile->userProfile->Status ?? '' }}</td>
                    <td>
                        <a href="#" id="{{ $userProfile->userProfile->UserID }}" onclick="editProfile(this.id);"><i
                                class="mdi mdi-grease-pencil"></i></a> &nbsp;
                        <a href="#" id="{{ $userProfile->userProfile->UserID }}"><i class="fa fa-ban"
                                aria-hidden="true"></i></a>
                    </td>
                </tr>
                @endforeach
            </table>
        </div>
        <!-- The Edit Modal -->
        <div class="modal fade" id="editModal" tabindex="-1" data-backdrop="static" data-keyboard="false" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h4 class="modal-title">Edit Profile</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <form id="editForm">
                        <!-- Modal body -->
                        <div class="modal-body">
                            @csrf
                            @method('put')
                            {{-- not changeable here --}}
                            <label for="fullName">Full Name: <span id="fullName"></span></label> <br>
                            <label for="userEmail">Email: <span id="userEmail"></span></label> <br>
                            <label for="accountType">Account Type: <span id="userAccountType"></span></label>
                            {{-- changeable --}}
                            <div class="form-group row">
                                <label for="UPSLoginID" class="control-label col-md-4">Login ID</label>
                                <div class="col-md-8">
                                    <input type="text" name="UPSLoginID" id="UPSLoginID" class="form-control form-control-sm">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="UPSAPIID" class="control-label col-md-4">API Token ID</label>
                                <div class="col-md-8">
                                    <input type="text" name="UPSAPIID" id="UPSAPIID"
                                        class="form-control form-control-sm">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="UPSPassCode" class="contorl-label col-md-4">UPS Login Password</label>
                                <div class="col-md-8">
                                    <input type="text" name="UPSPassCode" id="UPSPassCode" class="form-control form-control-sm">
                                </div>
                            </div>
                            <ul id="errors" class="alert alert-danger d-none"> </ul>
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
    $(function(){
        $('#profilesTable').DataTable({
            initComplete: function () {
                    $("#profilesTable_length").css('width', 'auto');
                    if (true) {
                        $("#profilesTable_filter").append(
                            ' <button class="btn btn-primary btn-sm float-right" data-toggle="modal" data-target="#addUserModal"><i class="fa fa-plus"></i> User</button>'
                        );
                    }


                }
        });
    $('form#addUserForm').on('submit', function(e){
            e.preventDefault();
            $('#addUserModal').modal('hide');
            let user_data = $('form#addUserForm').serializeArray();
            /*Send data for creation*/
            $.ajax({
                url: '/settings',
                type: 'POST',
                datatype: 'json',
                "data": user_data,
                success: function(response){

                    $('.overlay').hide();

                    if (response.satus) {
                    /* $('form#addUserForm').reset();*/
                        swal({
                            title: "Success",
                            text: "User Created !",
                            icon: "success",
                            buttons: 'Okay',
                        });

                        window.location.reload();

                    }

                },
                error: function(error){
                    $('#addUserModal').modal('show');
                    console.log(error);
                    let errors = error.responseJSON;
                    $('#addUserFormErrors').removeClass('d-none').empty();
                    $('#addUserFormErrors').append('<li>'+errors.message ?? '' +'</li>');/**/
                }
            });

        });
    });

    /*Show update modal*/
    function editProfile(id) {
        console.log(id);
        /* get the profile data ajax*/
        let data = id;
        $.ajax({
            url: '/settings/'+data+'/edit',
            type: 'GET',
            datatype: 'json',
            success: function(response){
                console.log(response);
                if (response.toString().length > 0) {
                    /*Show the modal*/
                    $('#editModal').modal('show');
                    $('#fullName').text(response.full_name);
                    $('#userEmail').text(response.Email);

                    $('#userAccountType').text(response.user_profile.AccountType);

                    $('#UpdateUserID').val(response.user_profile.Id);
                    $('#UPSLoginID').val(response.user_profile.UPSLoginID);
                    $('#UPSAPIID').val(response.user_profile.UPSAPIID);
                    /*$('#UPSPassCode').val(response.user_profile.UPSPassCode);*/
                }else{
                    $('#editModal').modal('hide');
                }
            },
            error: function(error){
                console.log(error);
            }
        });
    }

    /*sendupdate data to server*/
    function updateProfile(){
        /*Get form data -- serialize*/
        let data = $('#editForm').serializeArray();
        let id = $('#UpdateUserID').val();
        $.ajax({
            url: 'settings/'+id,
            type: 'POST',
            datatype: 'json',
            "data": data,
            success: function(response){
                console.log(response);
                /**/$('.overlay').hide();
                if (response.success) {
                    /* show alert*/
                    swal({
                        title: "Success",
                        text: response.message,
                        icon: "success",
                        buttons: 'Okay',
                    });
                    /*hide modal*/
                    $('#editModal').modal('hide');
                    /*reset edit modal
                    $('#editForm').reset();*/
                    window.location.reload();
                }
            },
            error: function(error){
                let errors = error.responseJSON;
                /*show the modal*/
                $('#editModal').modal('show');

                $('#errors').removeClass('d-none').empty();
                $('#errors').append('<li>'+errors.message+'</li>');
                /*$.each(errors, function(index, value){
                    $('#errors').append('<li>'+value[index]+'</li>');
                });*/
            }
        });
    }

</script>
@endsection
