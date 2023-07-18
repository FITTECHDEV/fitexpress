@extends('layouts.app')
@section('title', 'Rates Settings')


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

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-3 col-xl-3  p-1 m-0">
            <div class="card bg-c-blue order-card mb-1" id="activeFSCRevenue">
                <div class="card-block">
                    <h6 class="m-b-20">Active Revenue FSC</h6>
                    <h2 class="text-right"><i class="fa fa-credit-card f-left"></i><span>0</span></h2>
                    {{-- <p class="m-b-0">Completed Orders<span class="f-right"></span></p> --}}
                </div>
            </div>
        </div>


        <div class="col-md-3 col-xl-2 p-1 m-0">
            <div class="card bg-c-green order-card mb-1" id="activeFSCCost">
                <div class="card-block">
                    <h6 class="m-b-20">Active Cost FSC</h6>
                    <h2 class="text-right"><i class="fa fa-money f-left"></i><span>0</span></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-xl-2 p-1 m-0">
            <div class="card order-card mb-1" style="background-color: #A2CAF8" id="inActiveFSCRevenue">
                <div class="card-block text-danger">
                    <h6 class="m-b-20">In Active FSC Revenue</h6>
                    <h2 class="text-right"><i class="fa fa-credit-card f-left"></i><span>0</span></h2>

                </div>
            </div>
        </div>

        <div class="col-md-3 col-xl-2 p-1 m-0">
            <div class="card order-card mb-1" style="background-color: #90F7E2" id="inActiveFSCCost">
                <div class="card-block text-danger">
                    <h6 class="m-b-20">In Active FSC Cost</h6>
                    <h2 class="text-right"><i class="fa fa-money f-left"></i><span>0</span></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-xl-3 p-1 m-0">
            <div class="card bg-warning order-card mb-1" id="all">
                <div class="card-block">
                    <h6 class="m-b-20">All FSC Rates</h6>
                    <h2 class="text-right">
                        <i class="fa fa-fresh f-left"></i><span>0</span>
                    </h2>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="">
                <table class="table table-bordered table-hover table-sm" id="ratesTable">
                <thead>
                    <th>Type</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Service</th>
                    <th>Process</th>
                    <th>Service Class</th>
                    <th>Service Provider</th>
                    <th>Origin</th>
                    <th>Rate</th>
                    <th>Action</th>
                </thead>
            </table>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
$(()=>{

    let filter = 'Revenue';

   let ratesTable = $('#ratesTable').DataTable({
        stateSave: true,
        processing: true,
        ajax: {
            url: '/settings/getFSCRates/'+filter+'/'+1,
            type: 'get',
        },
        columns:[
            {data : 'RevenueOrCost'},
            {data : 'ContractNo'},
            {data : 'ContractType'},
            {data : 'JobType'},
            {data : 'FromDate'},
            {data : 'ToDate'},
            {data : 'ServiceClass'},
            {data : 'FSCRate'},
            {data : 'ServiceProvider'},
        ]
    });

    $('#activeFSCRevenue').click(function(){
        filter = 'Revenue';
        ratesTable.ajax.url('/settings/getFSCRates/'+filter+'/'+1).load();
    });

    $('#activeFSCCost').click(function(){
        filter = 'Cost';
        ratesTable.ajax.url('/settings/getFSCRates/'+filter+'/'+1).load();
    });


    $('#inActiveFSCRevenue').click(function(){
        filter = 'Revenue';
        ratesTable.ajax.url('/settings/getFSCRates/'+filter+'/'+0).load();
    });

    $('#inActiveFSCCost').click(function(){
        filter = 'Cost';
        ratesTable.ajax.url('/settings/getFSCRates/'+filter+'/'+0).load();
    });



    $('#all').click(function(){
        filter = 'All';
        ratesTable.ajax.url('/settings/getFSCRates/'+filter+'/'+1).load();
    });


});
</script>
@endsection
