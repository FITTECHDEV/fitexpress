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
                <table class="table table-bordered table-hover table-sm w-100" id="ratesTable">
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

        <div class="modal fade" id="ratesModal" tabindex="-1" data-backdrop="static" role="dialog" aria-labelledby="ratesModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ratesModalLabel">FSC RATE MODAL</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="fscForm">
                        <div class="row">
                            <div class="form-group col-12 col-md-6 col-lg-6">
                                <label for="ServiceAndProcess" class="col-dm">Service & Process</label>
                                <select name="ServiceAndProcess" id="ServiceAndProcess" class="form-control form-control-sm">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="form-group col-12 col-md-6 col-lg-6">
                                <label for="ContractType" class="col-dm">Contract Type</label>
                                <select name="ContractType" id="ContractType" class="form-control form-control-sm">
                                    <option value=""></option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-12 col-md-6 col-lg-6">
                                <label for="ServiceClass" class="col-dm">Service Class</label>
                                <select name="ServiceClass" id="ServiceClass" class="form-control form-control-sm">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="form-group col-12 col-md-6 col-lg-6">
                                <label for="Origin" class="col-dm">Origin</label>
                                <select name="Origin" id="Origin" class="form-control form-control-sm">
                                    <option value=""></option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-12 col-md-6 col-lg-6">
                                <label for="ServiceProvider" class="col-dm">ServiceProvider</label>
                                <select name="ServiceProvider" id="ServiceProvider" class="form-control form-control-sm">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="form-group col-12 col-md-6 col-lg-6">
                                <label for="RateInPercentage" class="col-dm">Rate In Percentage</label>
                                <input type="text" name="RateInPercentage" id="RateInPercentage" class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-12 col-md-6 col-lg-6">
                                <label for="From" class="col-dm">From</label>
                                <input type="date" name="From" id="From" class="form-control form-control-sm">
                            </div>
                            <div class="form-group col-12 col-md-6 col-lg-6">
                                <label for="To" class="col-dm">To</label>
                                <select name="To" id="To" class="form-control form-control-sm">
                                    <option value=""></option>
                                </select>
                            </div>
                        </div>

                    </form>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Save changes</button>
                </div>
            </div>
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
            {
                data:null,
                "defaultContent":"<button class='btn btn-sm btn-info'>View/Edit</button>",
                targets: -1
            }
        ],
        initComplete: function(){
            $("#ratesTable_filter").append(
                `<div class="float-right ml-2 ml-0">
                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#ratesModal" id="newRateButton">
                        <i class="icon-plus"></i> New Rate
                    </button>
                </div>`
            );
        }
    });

    $('#ratesModal').on('hidden.bs.modal', function (e) {
        disableEnableInput(false);
    })

    ratesTable.on('click', 'button', function (e) {

        let data = ratesTable.row(e.target.closest('tr')).data();
        let ratesID =  data['ID'];

        //show modal
        $('#ratesModal').modal('show');
        // disable modal form inputs
        disableEnableInput(true);
        // fetch data
        fetchRateData(ratesID);

    });

    function disableEnableInput(variant) {
        $('#ServiceAndProcess').prop("disabled", variant);
        $('#ContractType').prop("disabled", variant);
        $('#ServiceClass').prop("disabled", variant);
        $('#Origin').prop("disabled", variant);
        $('#From').prop("disabled", variant);
        // $('#To').prop("disabled", variant);
        $('#ServiceProvider').prop("disabled", variant);
        $('#RateInPercentage').prop("disabled", variant);
    }

    function fetchRateData(ratesID){
        $.ajax({
            url: '/rate/'+ratesID,
            type: 'POST',
            success: function(response){
                console.log(response);
            },
            error: function(err){
                console.error(err);
            }
        })
    }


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
