@extends('layouts.app')

@section('content')
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-3">

                    <!-- Profile Image -->
                    <div class="card card-primary card-outline">
                        <div class="card-body box-profile">
                            <div class="text-center">
                                <img class="profile-user-img img-fluid img-circle"
                                     src="{{ asset('images/ups/LOGO_S.gif')}}"
                                     alt="User profile picture">
                            </div>
                            <h3 class="profile-username text-center">{{ $user->full_name ?? ""}}</h3>
                            <p class="text-muted text-center">{{ $user->userProfile->AccountType ?? "" }}</p>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
{{--                {{dd($upsProfile[0])}}--}}
                <!-- /.col -->
                <div class="col-md-9">
                    <div class="card">
                        <div class="card-header p-2">
                            <ul class="nav nav-pills">
                                <li class="nav-item"><a class="nav-link active" href="#profile" data-toggle="tab">Profile</a>
                                </li>
                                <li class="nav-item"><a class="nav-link" href="#addresses"
                                                        data-toggle="tab">Addresses</a></li>
                            </ul>
                        </div><!-- /.card-header -->
                        <div class="card-body">
                            <div class="tab-content">
                                <div class="active tab-pane" id="profile">
                                    <table class="table">
                                        <tr>
                                            <th>
                                                Full Name
                                            </th>
                                            <td>
                                                {{ $user->full_name  ?? ""}}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>
                                                Email
                                            </th>
                                            <td>
                                                {{ $user->Email }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Account</th>
                                            <td>{{ $user->userProfile->ClientCode }}</td>
                                        </tr>
                                        <tr>
                                            <th>Account Type</th>
                                            <td>{{ $user->userProfile->AccountType }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <!-- /.tab-pane -->
                                <div class="tab-pane" id="addresses">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label class="font-weight-500">Address Line One</label>
                                            <div class="well">
                                                {{$upsProfile[0]['Address_Line1']}}
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="font-weight-500">Address Line Two</label>
                                            <div class="well">
                                                {{$upsProfile[0]['Address_Line2']}}
                                            </div></div>
                                    </div>

                                </div>
                                <!-- /.tab-pane -->
                            </div>
                            <!-- /.tab-content -->
                        </div><!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </section>
@endsection
