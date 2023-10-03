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
                        <h2 class="text-right"><i
                                class="fa fa-credit-card f-left"></i><span>{{ $stats->RevenueActive }}</span></h2>
                        {{-- <p class="m-b-0">Completed Orders<span class="f-right"></span></p> --}}
                    </div>
                </div>
            </div>


            <div class="col-md-3 col-xl-2 p-1 m-0">
                <div class="card bg-c-green order-card mb-1" id="activeFSCCost">
                    <div class="card-block">
                        <h6 class="m-b-20">Active Cost FSC</h6>
                        <h2 class="text-right"><i class="fa fa-money f-left"></i><span>{{ $stats->CostActive }}</span>
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-xl-2 p-1 m-0">
                <div class="card order-card mb-1" style="background-color: #A2CAF8" id="inActiveFSCRevenue">
                    <div class="card-block text-danger">
                        <h6 class="m-b-20">In Active FSC Revenue</h6>
                        <h2 class="text-right"><i
                                class="fa fa-credit-card f-left"></i><span>{{ $stats->RevenueInActive }}</span></h2>

                    </div>
                </div>
            </div>

            <div class="col-md-3 col-xl-2 p-1 m-0">
                <div class="card order-card mb-1" style="background-color: #90F7E2" id="inActiveFSCCost">
                    <div class="card-block text-danger">
                        <h6 class="m-b-20">In Active FSC Cost</h6>
                        <h2 class="text-right"><i class="fa fa-money f-left"></i><span>{{ $stats->CostInActive }}</span>
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-xl-3 p-1 m-0">
                <div class="card bg-warning order-card mb-1" id="all">
                    <div class="card-block">
                        <h6 class="m-b-20">All FSC Rates</h6>
                        <h2 class="text-right">
                            <i class="fa fa-fresh f-left"></i><span>{{ $stats->Total }}</span>
                        </h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm w-100" id="ratesTable">
                    <thead>
                    <th>RevenueOrCost</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Service & process</th>
                    <th>Process</th>
                    <th>Service Class</th>
                    <th>Service Provider</th>
                    <th>Origin</th>
                    {{-- <th>Job Type</th> --}}
                    <th>Rate</th>
                    <th>Currency</th>
                    <th>Action</th>
                    </thead>
                </table>
            </div>

            <div class="modal fade" id="ratesModal" tabindex="-1" data-backdrop="static" role="dialog"
                 aria-labelledby="ratesModalLabel" aria-hidden="true">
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
                                        <select name="ServiceAndProcess" id="ServiceAndProcess"
                                                class="form-control form-control-sm">
                                            <option value=""></option>
                                            <option value="d">hi</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-12 col-md-6 col-lg-6">
                                        <label for="ContractType" class="col-dm">Contract Type</label>
                                        <select name="ContractType" id="ContractType"
                                                class="form-control form-control-sm">
                                            <option value=""></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-12 col-md-6 col-lg-6">
                                        <label for="ServiceClass" class="col-dm">Service Class</label>
                                        <select name="ServiceClass" id="ServiceClass"
                                                class="form-control form-control-sm">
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
                                        <select name="ServiceProvider" id="ServiceProvider"
                                                class="form-control form-control-sm">
                                            <option value=""></option>
                                        </select>
                                    </div>
                                    <div class="form-group col-12 col-md-6 col-lg-6">
                                        <div class="row">
                                            <div class="form-group col-12 col-md-6 col-lg-6">
                                                <label for="FSCRate" class="col-dm">Rate(%)</label>
                                                <input type="text" name="FSCRate" id="FSCRate"
                                                       class="form-control form-control-sm">
                                            </div>
                                            <div class="form-group col-12 col-md-6 col-lg-6">
                                                <label for="Currency" class="col-dm">Currency</label>
                                                <select name="Currency" id="Currency"
                                                        class="form-control form-control-sm">
                                                    <option value=""></option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-12 col-md-6 col-lg-6">
                                        <label for="From" class="col-dm">From</label>
                                        <label for="From" class="col-dm">From</label>
                                        <input type="date" name="From" id="From" class="form-control form-control-sm">
                                    </div>
                                    <div class="form-group col-12 col-md-6 col-lg-6">
                                        <label for="To" class="col-dm">To</label>
                                        <input type="date" name="To" id="To" class="form-control form-control-sm">
                                    </div>
                                </div>
                                <input type="text" class="d-none" name="FSCRowId" id="FSCRowId">
                                <input type="text" class="d-none" name="serviceProviderID" id="serviceProviderID">
                            </form>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="saveChanges">Save
                                changes
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endsection

        @section('scripts')
            <script>
                $(() => {
                    $('#From').attr('readonly', true);
                    $('#To').attr('readonly', true);

                    let filter = 'Revenue';

                    let ratesTable = $('#ratesTable').DataTable({
                        stateSave: true,
                        processing: true,
                        ajax: {
                            url: '/getFSCRates/' + filter + '/' + 1,
                            type: 'get',
                        },
                        columns: [
                            {data: 'RevenueOrCost'}, // Type
                            {data: 'FromDate'}, // From
                            {data: 'ToDate'}, // To
                            {data: 'ContractNo'}, // Service
                            {data: 'ContractType'}, // Process
                            {data: 'ServiceClass'}, // Service Class
                            {data: 'ServiceProvider'},// Service Provider
                            {data: 'OriginLocation'},// Origin
                            // {data: 'JobType'}, // Job Type
                            {data: 'FSCRate'}, // Rate
                            {data: 'Currency'}, // Rate
                            {
                                data: null,
                                "defaultContent": "<button class='btn btn-sm btn-info' id='viewRate'><i class='fa fa-eye'></i> View</button>",
                                targets: -1
                            }// Actions
                        ],
                        initComplete: function () {
                            $("#ratesTable_filter").append(
                                `<div class="float-right ml-2 ml-0">
                        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#ratesModal" id="newRateButton">
                            <i class="icon-plus"></i> New Rate
                        </button>
                    </div>`
                            );
                        }
                    });

                    let modalStateNew = true;

                    $('#ratesModal').on('hidden.bs.modal', function (e) {
                        modalStateNew = true;
                        disableEnableInput(false);
                        //show rates modal
                        $('#saveChanges').show();

                    });


                    $('#ratesModal').on('show.bs.modal', function (e) {
                        // reset input
                        resetModalInputs();
                        if (modalStateNew) {
                            fetchModalData().then(function (response) {
                                // console.log(response);
                                let data = response.data;
                                setModalData(data);
                            }).catch(function (err) {
                                console.error(err);
                            });
                        }
                    });

                    ratesTable.on('click', '#viewRate', function (e) {

                        let data = ratesTable.row(e.target.closest('tr')).data();
                        let ratesID = data['ID'];
                        modalStateNew = false;
                        //show modal
                        $('#ratesModal').modal('show');
                        // disable modal form inputs
                        disableEnableInput(true);
                        // fetch data
                        fetchRateData(ratesID);
                        // hide save change button
                        $('#saveChanges').hide();

                    });

                    function validFrom() {
                        feedback = false;
                        if ($('#ServiceAndProcess').val() == '') {
                            $('#ServiceAndProcess').addClass('is-invalid');
                            feedback = false;
                        } else {
                            $('#ServiceAndProcess').removeClass('is-invalid');
                            feedback = true;
                        }
                        if ($('#ServiceAndProcess').val() == '') {
                            $('#ServiceAndProcess').addClass('is-invalid');
                            feedback = false;
                        } else {
                            $('#ServiceAndProcess').removeClass('is-invalid');
                            feedback = true;
                        }
                        if ($('#ContractType').val() == '') {
                            $('#ContractType').addClass('is-invalid');
                            feedback = false;
                        } else {
                            $('#ContractType').removeClass('is-invalid');
                            feedback = true;
                        }
                        if ($('#ServiceClass').val() == '') {
                            $('#ServiceClass').addClass('is-invalid');
                            feedback = false;
                        } else {
                            $('#ServiceClass').removeClass('is-invalid');
                            feedback = true;
                        }
                        if ($('#Origin').val() == '') {
                            $('#Origin').addClass('is-invalid');
                            feedback = false;
                        } else {
                            $('#Origin').removeClass('is-invalid');
                            feedback = true;
                        }
                        if ($('#From').val() == '') {
                            $('#From').addClass('is-invalid');
                            feedback = false;
                        } else {
                            $('#From').removeClass('is-invalid');
                            feedback = true;
                        }
                        if ($('#To').val() == '') {
                            $('#To').addClass('is-invalid');
                            feedback = false;
                        } else {
                            $('#To').removeClass('is-invalid');
                            feedback = true;
                        }
                        if ($('#ServiceProvider').val() == '') {
                            $('#ServiceProvider').addClass('is-invalid');
                            feedback = false;
                        } else {
                            $('#ServiceProvider').removeClass('is-invalid');
                            feedback = true;
                        }
                        if ($('#Currency').val() == '') {
                            $('#Currency').addClass('is-invalid');
                            feedback = false;
                        } else {
                            $('#Currency').removeClass('is-invalid');
                            feedback = true;
                        }
                        if ($('#FSCRate').val() == '') {
                            $('#FSCRate').addClass('is-invalid');
                            feedback = false;
                        } else {
                            $('#FSCRate').removeClass('is-invalid');
                            feedback = true;
                        }

                        return feedback;
                    }

                    $('#saveChanges').on('click', function (e) {

                        let formData = $('#fscForm').serializeArray();

                        let ProcedureType = modalStateNew ? 'Add' : 'Update';
                        if (ProcedureType === 'Add') {
                            if (!validFrom()) {
                                e.stopPropagation();
                                e.preventDefault();
                                return;
                            }
                        }

                        formData.push({name: 'ProcedureType', value: ProcedureType});

                        // let FSCRowId = modalStateNew ? $('#FSCRowId').val() : "";
                        // // row id
                        // formData.push({name: 'FSCRowId', value: FSCRowId});

                        //  update service and process
                        // find service and process
                        let sp = formData.findIndex(fd => fd.name = 'ServiceAndProcess');
                        formData[sp].value = $('#ServiceAndProcess option:selected').text();

                        if (ProcedureType === 'Update') {
                            let sp = formData.findIndex(fd => fd.name = 'To');
                            formData[sp].value = $('#To').val();

                        }

                        // console.log(formData);

                        $.ajax({
                            url: `{{ route('rates.store') }}`,
                            type: 'POST',
                            data: formData,
                            success: function (response) {

                                if (response[0].Status == 'Failed') {
                                    swal({
                                        title: response[0].Status,
                                        text: response[0].Remark,
                                        icon: "warning",
                                        button: "Ok",
                                    });
                                } else {
                                    swal({
                                        title: response[0].Status,
                                        text: response[0].Remark,
                                        icon: "success",
                                        button: "Ok",
                                    });
                                    // reset input
                                    resetModalInputs();

                                    // hide input
                                    $('#ratesModal').modal('hide');

                                    //  reload table data to fetch new entry
                                    ratesTable.ajax.reload();

                                }
                            },
                            error: function (err) {
                                console.error(err);
                            }
                        });

                    });

                    $('#ServiceAndProcess').on('change', function () {

                        $('#From').attr('readonly', true);
                        $('#To').attr('readonly', true);

                        let proc = $('#ServiceAndProcess option:selected').val();
                        fetchModalData(proc).then(function (data) {
                            $("#ServiceProvider").find("option:not(:first)").remove();
                            data.serviceProviders.forEach(element => {
                                $('#ServiceProvider').append('<option id=' + element.Id + ' value=' + element.Code + '>' + element.Name + '</option>');
                            });
                        }).catch(function (err) {
                            console.log(err)
                        });
                        // get min max date
                        getMinMaxDate();
                    });

                    $('#ContractType').on('change', function () {
                        getMinMaxDate();
                    });

                    $('#ServiceProvider').on('change', function () {
                        getMinMaxDate();
                    });

                    $('#ServiceClass').on('change', function () {
                        getMinMaxDate();
                    });

                    function getMinMaxDate() {

                        // set the id
                        let sp_id = $('#ServiceProvider option:selected').attr('id');
                        $('#serviceProviderID').val(sp_id);

                        //  get the max date
                        let code = $('#ServiceProvider option:selected').val();
                        let costorrevenue = $('#ContractType option:selected').val();
                        let jobType = $('#ServiceAndProcess option:selected').val();
                        let serviceAndProcess = $('#ServiceAndProcess option:selected').text();
                        let ServiceClass = $('#ServiceClass option:selected').val();

                        // data preparation
                        let data = {
                            'costorrevenue': costorrevenue,
                            'jobType': jobType,
                            'code': code,
                            'serviceAndProcess': serviceAndProcess,
                            'ServiceClass': ServiceClass
                        };

                        // validate all not null
                        if (data.costorrevenue != null && data.costorrevenue.trim() !== '' &&
                            data.jobType != null && data.jobType.trim() !== '' &&
                            data.code != null && data.code.trim() !== '' &&
                            data.serviceAndProcess != null && data.serviceAndProcess.trim() !== '' &&
                            data.ServiceClass != null && data.ServiceClass.trim() !== '') {
                            $.ajax({
                                url: 'get-min-date',
                                type: 'POST',
                                data: data,
                                success: function (response) {
                                    if (response.status === "Sucess") {
                                        $('#From').val(response.fromDate);
                                        $('#To').val(response.toDate);

                                        if (response.fromDate == null || response.toDate == null) {
                                            $('#From').removeAttr('readonly');
                                            $('#To').removeAttr('readonly');
                                        } else {
                                            $('#From').attr('readonly', true);
                                            $('#To').attr('readonly', true);
                                        }
                                    } else {
                                        swal({
                                            title: response.status,
                                            text: response.remarks,
                                            icon: "warning",
                                            button: "Ok",
                                        });
                                    }
                                },
                                error: function (err) {
                                    console.error(err);
                                }
                            });
                        }


                    }

                    function disableEnableInput(variant) {
                        $('#ServiceAndProcess').prop("disabled", variant);
                        $('#ContractType').prop("disabled", variant);
                        $('#ServiceClass').prop("disabled", variant);
                        $('#Origin').prop("disabled", variant);
                        $('#From').prop("disabled", variant);
                        // $('#To').prop("disabled", variant);
                        $('#ServiceProvider').prop("disabled", variant);
                        $('#Currency').prop("disabled", variant);
                        $('#FSCRate').prop("disabled", variant);
                    }

                    function fetchRateData(rateID) {
                        $.ajax({
                            url: '/rate/' + rateID,
                            type: 'POST',
                            success: function (response) {
                                console.log(response);
                                // service and process
                                $('#ServiceAndProcess').append('<option selected>' + response.rate.ContractNo + '</option>')
                                // contract type sp
                                $('#ContractType').append('<option selected>' + response.rate.ContractType + '</option>')
                                // service class sp
                                $('#ServiceClass').append('<option selected>' + response.rate.ServiceClass + '</option>')
                                // origin sp
                                $('#Origin').append('<option selected>' + response.rate.OriginLocation + '</option>')
                                // service provider sp
                                $('#ServiceProvider').append('<option selected value=' + response.rate?.ServiceProviderCode + '>' + response.rate.ServiceProvider + '</option>')
                                // fscrate
                                $('#FSCRate').val(response.rate.FSCRate)

                                // console.log(response.currencies);
                                // populate currencies
                                response.currencies.forEach(currency => {
                                    $('#Currency').append('<option value=' + currency.CurrencyCode + '>' + currency.CurrencyCode + '</option>')
                                });
                                // currency sp
                                $('#Currency').val(response.rate.Currency)
                                // set min date
                                $('#From').val(response.rate.FromDate);
                                $('#To').val(response.rate.ToDate);
                                // row id
                                $('#FSCRowId').val(response.rate.ID);
                                // service provider id
                                $('#serviceProviderID').val(response.rate?.ServiceProviderID);

                            },
                            error: function (err) {
                                console.error(err);
                            }
                        });
                    }

                    function fetchModalData(filter = null) {
                        return $.ajax({
                            url: '/rate/get-model-data?filter=' + filter,
                            type: 'GET'
                        });
                    }

                    function setModalData(data) {
                        // service and process
                        data.serviceProcesses.forEach(element => {
                            $('#ServiceAndProcess').append('<option id=' + element.ID + ' value=' + element.ProcessCode + '>' + element.SeriveProcessName + '</option>');
                        });

                        // contract type sp
                        data.contractTypes.forEach(element => {
                            $('#ContractType').append('<option id=' + element + ' value=' + element + '>' + element + '</option>');
                        });
                        // service class sp
                        data.serviceClasses.forEach(element => {
                            $('#ServiceClass').append('<option id=' + element.Id + ' value=' + element.Code + '>' + element.Code + '</option>');
                        });
                        // origin sp
                        data.countries.forEach(element => {
                            $('#Origin').append('<option id=' + element.CountryID + ' value=' + element.CountCode + '>' + element.CountryName + '</option>');
                        });
                        // service provider sp
                        // data.serviceProviders.forEach(element => {
                        //     $('#ServiceProvider').append('<option id='+element.Id+' value='+element.Code+'>'+element.Name+'</option>');
                        // });
                        // rate
                        // will pick input
                        // currency
                        data.currencies.forEach(element => {
                            $('#Currency').append('<option id=' + element.CurrencyID + ' value=' + element.CurrencyCode + '>' + element.CurrencyCode + '</option>');
                        });
                        // set min date
                        // $('#From').attr('min', data.From);
                    }

                    function resetModalInputs() {
                        // service and process
                        $('#ServiceAndProcess').empty().append('<option></option>').removeClass('is-invalid');        // contract type sp
                        $('#ContractType').empty().append('<option></option>').removeClass('is-invalid');        // service class sp
                        $('#ServiceClass').empty().append('<option></option>').removeClass('is-invalid');        // origin sp
                        $('#Origin').empty().append('<option></option>').removeClass('is-invalid');        // service provider sp
                        $('#ServiceProvider').empty().append('<option></option>').removeClass('is-invalid');        // fscrate
                        $('#FSCRate').val('').removeClass('is-invalid');
                        // currency sp
                        $('#Currency').empty().append('<option></option>').removeClass('is-invalid');
                        // set min date
                        $('#From').val('').removeClass('is-invalid');
                        // row id
                        $('#FSCRowId').val('').removeClass('is-invalid');
                        // service provider id
                        $('#serviceProviderID').val('').removeClass('is-invalid');

                    }

                    $('#activeFSCRevenue').click(function () {
                        filter = 'Revenue';
                        ratesTable.ajax.url('/getFSCRates/' + filter + '/' + 1).load();
                    });

                    $('#activeFSCCost').click(function () {
                        filter = 'Cost';
                        ratesTable.ajax.url('/getFSCRates/' + filter + '/' + 1).load();
                    });


                    $('#inActiveFSCRevenue').click(function () {
                        filter = 'Revenue';
                        ratesTable.ajax.url('/getFSCRates/' + filter + '/' + 0).load();
                    });

                    $('#inActiveFSCCost').click(function () {
                        filter = 'Cost';
                        ratesTable.ajax.url('/getFSCRates/' + filter + '/' + 0).load();
                    });


                    $('#all').click(function () {
                        filter = 'All';
                        ratesTable.ajax.url('/getFSCRates/' + filter + '/' + 1).load();
                    });


                });
            </script>
@endsection
