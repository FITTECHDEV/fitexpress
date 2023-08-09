@extends('layouts.app')

@section('title', 'Settings Dashboard')


@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4 col-xl-4">
            <a href="/settings/users" class="stretched-link" style="text-decoration: none">
                <div class="card bg-c-blue order-card">
                    <div class="card-block">
                        <h6 class="m-b-20">USER SETTINGS</h6>
                        <h2 class="text-right"><i class="fa fa-users f-left"></i><span>{{ $fitex_users->count() }}</span></h2>
                        {{-- <p class="m-b-0">Completed Orders<span class="f-right"></span></p> --}}
                        <table class="table">
                            <tr>
                                <th>Active</th>
                                <th>InActive</th>
                                <th>Total</th>
                            </tr>
                            <tr>
                                <td>{{ $fitex_users->where('Status', 1)->count() }}</td>
                                <td>{{ $fitex_users->where('Status', 0)->count() }}</td>
                                <td>{{ $fitex_users->count() }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </a>
        </div>


        <div class="col-md-4 col-xl-4">
            <a href="/rates" class="stretched-link" style="text-decoration: none">
            <div class="card bg-c-green order-card">
                <div class="card-block">
                    <h6 class="m-b-20">RATES SETTINGS</h6>
                    <h2 class="text-right"><i class="fa fa-calculator f-left"></i><span>0</span></h2>
                    <table class="table">
                        <tr>
                            <th>Rate</th>
                            <td>Expires</td>
                        </tr>
                        <tr>
                            <td>FED</td>
                            <td>2 Days</td>
                        </tr>
                    </table>
                    {{-- <p class="m-b-0">Completed Orders<span class="f-right">351</span></p> --}}
                </div>
            </div>
            </a>
        </div>

        {{-- <div class="col-md-4 col-xl-3">
            <div class="card bg-c-yellow order-card">
                <div class="card-block">
                    <h6 class="m-b-20">Orders Received</h6>
                    <h2 class="text-right"><i class="fa fa-refresh f-left"></i><span>486</span></h2>
                    <p class="m-b-0">Completed Orders<span class="f-right">351</span></p>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-xl-3">
            <div class="card bg-c-pink order-card">
                <div class="card-block">
                    <h6 class="m-b-20">Orders Received</h6>
                    <h2 class="text-right"><i class="fa fa-credit-card f-left"></i><span>486</span></h2>
                    <p class="m-b-0">Completed Orders<span class="f-right">351</span></p>
                </div>
            </div>
        </div> --}}
    </div>
</div>
@endsection

@section('styles')
<style>
    /* body{
        margin-top:20px;
        background:#FAFAFA;
    } */
    .order-card {
        color: #fff;
    }

    .bg-c-blue {
        background: linear-gradient(45deg, #4099ff, #73b4ff);
    }

    .bg-c-green {
        background: linear-gradient(45deg, #2ed8b6, #59e0c5);
    }

    .bg-c-yellow {
        background: linear-gradient(45deg, #FFB64D, #ffcb80);
    }

    .bg-c-pink {
        background: linear-gradient(45deg, #FF5370, #ff869a);
    }


    .card {
        border-radius: 5px;
        -webkit-box-shadow: 0 1px 2.94px 0.06px rgba(4, 26, 55, 0.16);
        box-shadow: 0 1px 2.94px 0.06px rgba(4, 26, 55, 0.16);
        border: none;
        margin-bottom: 30px;
        -webkit-transition: all 0.3s ease-in-out;
        transition: all 0.3s ease-in-out;
    }

    .card .card-block {
        padding: 25px;
    }

    .order-card i {
        font-size: 26px;
    }

    .f-left {
        float: left;
    }

    .f-right {
        float: right;
    }
</style>
@endsection

@section('scripts')
<script>

</script>
@endsection
