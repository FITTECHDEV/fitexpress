@extends('layouts.app')

@section('content')
<ul class="nav nav-tabs" id="myTab" role="tablist">
    <li class="nav-item" role="presentation">
        <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home"
            aria-selected="true">Profile</a>
    </li>
</ul>
<div class="tab-content" id="myTabContent">
    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
        <table class="table table-sm">
            <tr>
                <thead>
                    <th>Ful Name</th>
                    <th>Email</th>
                    <th>Account Type</th>
                    <th>Login ID</th>
                    <th>API TOKEN</th>
                    <th>Status</th>
                    <th>Options</th>
                </thead>
            </tr>
            @foreach ($userProfiles as $userProfile)
            <tr style="background-color: rgb({{ $userProfile->userProfile->Status == 'Active' ? '' : '240, 236, 223' }})">
                <td>{{ $userProfile->full_name }}</td>
                <td>{{ $userProfile->Email }}</td>
                <td>{{ $userProfile->userProfile->AccountType ?? '' }}</td>
                <td>{{ Crypt::decryptString($userProfile->UPSLoginID)  ?? 'is-invalid'}}</td>
                <td>{{ Crypt::decryptString($userProfile->UPSAPIID) ?? 'is-invalid' }}</td>
                {{-- <td>{{ Crypt::decryptString($userProfile->UPSPassCode)  ?? 'is-invalid'}}</td> --}}
                <td>{{  $userProfile->userProfile->Status ?? '' }}</td>
                <td>
                    <a href="#" id="{{ $userProfile->userProfile->UserID }}" onclick="editProfile(this.id);"><i class="mdi mdi-grease-pencil"></i></a> &nbsp;
                    <a href="#" id="{{ $userProfile->userProfile->UserID }}"><i class="fa fa-ban" aria-hidden="true"></i></a>
                </td>
            </tr>
            @endforeach
        </table>


  <!-- The Edit Modal -->
  <div class="modal fade" id="editModal" tabindex="-1" data-backdrop="static" data-keyboard="false" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
              <label for="fullName">Full Name:  <span id="fullName"></span></label> <br>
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
                <input type="text" name="UPSAPIID" id="UPSAPIID" class="form-control form-control-sm">
                </div>
            </div>

            <div class="form-group row">
                <label for="UPSPassCode"  class="contorl-label col-md-4">UPS Login Password</label>
                <div class="col-md-8">
                    <input type="text" name="UPSPassCode" id="UPSPassCode" class="form-control form-control-sm">
                </div>
            </div>
            <ul id="errors" class="alert alert-danger d-none"> </ul>
            <input type="hidden" name="UserID"  id="UserID">

        </div>

        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-warning" data-dismiss="modal" id="closeButton">Close</button>
          <button type="button" class="btn btn-success" id="updateButton" onclick="updateProfile()">Update</button>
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
    $(()=>{

    });
    /*Show update modal*/
    function editProfile(id) {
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

                    $('#UserID').val(response.user_profile.UserID);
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
        let id = $('#UserID').val();
        $.ajax({
            url: 'settings/'+id,
            type: 'POST',
            datatype: 'json',
            "data": data,
            success: function(response){
                /**/$('.overlay').hide();
                if (response.ok) {
                    /* show alert*/
                    swal({
                        title: "Success",
                        text: "Profile Updated !",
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
