@extends('layouts.app')
@section('title', 'Rates Settings')


@section('styles')
    <style>
        /* Defining custom styles for the FSC dashboard */
        .container-fluid {
            padding: 20px;
            background-color: #f5f7fa;
            margin-top: 20px;
        }

        /* Styling for the card components */
        .order-card {
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
            cursor: pointer;
        }

        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
        }

        .card-block {
            padding: 20px;
            color: #fff;
        }

        .card-block h6 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        .card-block h2 {
            font-size: 1.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }

        .card-block h2 i {
            font-size: 2rem;
            margin-right: 10px;
        }

        /* Specific background colors for cards with more vibrant gradients */
        .bg-c-blue {
            background: linear-gradient(135deg, #1e88e5 0%, #4fc3f7 100%);
        }

        .bg-c-green {
            background: linear-gradient(135deg, #00c853 0%, #4caf50 100%);
        }

        .bg-warning {
            background: linear-gradient(135deg, #ff8f00 0%, #ffca28 100%);
        }

        .bg-inactive-revenue {
            background: linear-gradient(135deg, #0288d1 0%, #81d4fa 100%);
        }

        .bg-inactive-cost {
            background: linear-gradient(135deg, #26a69a 0%, #80cbc4 100%);
        }

        /* Table styling */
        .table-responsive {
            margin-top: 20px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            /* Added box shadow */
        }

        .table {
            background-color: #fff;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table th {
            background-color: #0d47a1;
            /* More vibrant dark blue */
            color: #fff;
            font-weight: 600;
            padding: 12px;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        .table td {
            padding: 10px;
            vertical-align: middle;
            font-size: 0.85rem;
            border-bottom: 1px solid #e0e0e0;
        }

        .table-hover tbody tr:hover {
            background-color: #e8f0fe;
            /* Vibrant hover color */
        }

        /* Modal styling */
        .modal-content {
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .modal-header {
            background-color: #0d47a1;
            /* Vibrant dark blue */
            color: #fff;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }

        .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .modal-body {
            padding: 20px;
        }

        .form-control-sm {
            font-size: 0.85rem;
            border-radius: 5px;
            border: 1px solid #ced4da;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-control-sm:focus {
            border-color: #1e88e5;
            /* Vibrant blue */
            box-shadow: 0 0 5px rgba(30, 136, 229, 0.5);
        }

        .form-control-sm.is-invalid {
            border-color: #d81b60;
            /* Vibrant red for invalid */
        }

        .form-group label {
            font-size: 0.9rem;
            font-weight: 500;
            color: #212121;
        }

        .btn-sm {
            font-size: 0.85rem;
            padding: 6px 12px;
            border-radius: 5px;
        }

        .btn-primary {
            background-color: #1e88e5;
            /* Vibrant blue */
            border-color: #1e88e5;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #1565c0;
            /* Darker vibrant blue */
            border-color: #1565c0;
        }

        .btn-secondary {
            background-color: #546e7a;
            border-color: #546e7a;
        }

        .btn-secondary:hover {
            background-color: #455a64;
            border-color: #455a64;
        }

        /* DataTables specific styling */
        #ratesTable_filter input {
            border-radius: 5px;
            border: 1px solid #ced4da;
            padding: 6px 12px;
            font-size: 0.85rem;
        }

        #ratesTable_wrapper {
            margin-top: 20px;
        }

        #newRateButton {
            margin-left: 10px;
            background-color: #1e88e5;
            /* Vibrant blue */
            border-color: #1e88e5;
        }

        #newRateButton:hover {
            background-color: #1565c0;
            /* Darker vibrant blue */
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .order-card {
                margin-bottom: 15px;
            }

            .card-block h2 {
                font-size: 1.5rem;
            }

            .modal-dialog {
                max-width: 95%;
            }
        }

        @media (max-width: 576px) {
            .container-fluid {
                padding: 10px;
            }

            .card-block h6 {
                font-size: 0.9rem;
            }

            .card-block h2 {
                font-size: 1.3rem;
            }

            .table th,
            .table td {
                font-size: 0.8rem;
                padding: 8px;
            }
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
                                        <input type="date" name="From" id="From"
                                            class="form-control form-control-sm">
                                    </div>
                                    <div class="form-group col-12 col-md-6 col-lg-6">
                                        <label for="To" class="col-dm">To</label>
                                        <input type="date" name="To" id="To"
                                            class="form-control form-control-sm">
                                    </div>
                                </div>
                                <input type="text" class="d-none" name="FSCRowId" id="FSCRowId">
                                <input type="text" class="d-none" name="serviceProviderID" id="serviceProviderID">
                            </form>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="saveChanges">Save changes</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('#From').attr('readonly', true);
            $('#To').attr('readonly', true);

            let filter = 'Revenue';

            let ratesTable = $('#ratesTable').DataTable({
                stateSave: true,
                processing: true,
                responsive: true,
                autoWidth: false,
                destroy: false,
                retrieve: false,
                ajax: {
                    url: '/getFSCRates/' + filter + '/' + 1,
                    type: 'get',
                    dataSrc: function(json) {
                        return json.data || json;
                    }
                },
                columns: [{
                        data: 'RevenueOrCost'
                    },
                    {
                        data: 'FromDate'
                    },
                    {
                        data: 'ToDate'
                    },
                    {
                        data: 'ContractNo'
                    },
                    {
                        data: 'ContractType'
                    },
                    {
                        data: 'ServiceClass'
                    },
                    {
                        data: 'ServiceProvider'
                    },
                    {
                        data: 'OriginLocation'
                    },
                    {
                        data: 'FSCRate'
                    },
                    {
                        data: 'Currency'
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        render: function(data, type, row) {
                            return "<button class='btn btn-sm btn-info viewRate'><i class='fa fa-eye'></i> View</button>";
                        }
                    }
                ],
                createdRow: function(row, data, dataIndex) {},
                initComplete: function(settings, json) {
                    $("#ratesTable_filter").append(
                        `<div class="d-inline-block ml-2">
                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#ratesModal" id="newRateButton">
                                <i class="icon-plus"></i> New Rate
                            </button>
                        </div>`
                    );
                },
                drawCallback: function(settings) {
                    $('#ratesTable').addClass('table table-bordered table-hover table-sm w-100');
                    $('#ratesTable thead th').css({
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

            let modalStateNew = true;

            $('#ratesModal').on('hidden.bs.modal', function(e) {
                modalStateNew = true;
                disableEnableInput(false);
                $('#saveChanges').show();
            });

            $('#ratesModal').on('show.bs.modal', function(e) {
                resetModalInputs();
                if (modalStateNew) {
                    fetchModalData().then(function(response) {
                        let data = response.data;
                        setModalData(data);
                    }).catch(function(err) {
                        console.error(err);
                    });
                }
            });

            $('#ratesTable tbody').on('click', '.viewRate', function(e) {
                e.preventDefault();
                let data = ratesTable.row($(this).closest('tr')).data();
                let ratesID = data['ID'];
                modalStateNew = false;
                $('#ratesModal').modal('show');
                disableEnableInput(true);
                fetchRateData(ratesID);
                $('#saveChanges').hide();
            });

            function validFrom() {
                let feedback = true;

                const fields = [
                    'ServiceAndProcess', 'ContractType',
                    'Origin', 'From', 'To', 'ServiceProvider', 'Currency', 'FSCRate'
                ];

                fields.forEach(field => {
                    if ($('#' + field).val() == '') {
                        $('#' + field).addClass('is-invalid');
                        feedback = false;
                    } else {
                        $('#' + field).removeClass('is-invalid');
                    }
                });

                return feedback;
            }

            $('#saveChanges').on('click', function(e) {
                let formData = $('#fscForm').serializeArray();
                let ProcedureType = modalStateNew ? 'Add' : 'Update';

                if (ProcedureType === 'Add') {
                    if (!validFrom()) {
                        e.stopPropagation();
                        e.preventDefault();
                        return;
                    }
                }

                formData.push({
                    name: 'ProcedureType',
                    value: ProcedureType
                });

                let sp = formData.findIndex(fd => fd.name == 'ServiceAndProcess');
                if (sp !== -1) {
                    formData[sp].value = $('#ServiceAndProcess option:selected').text();
                }

                if (ProcedureType === 'Update') {
                    let spTo = formData.findIndex(fd => fd.name == 'To');
                    if (spTo !== -1) {
                        formData[spTo].value = $('#To').val();
                    }
                }

                $.ajax({
                    url: '/rates/store',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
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
                            resetModalInputs();
                            $('#ratesModal').modal('hide');
                            ratesTable.ajax.reload(null, false);
                        }
                    },
                    error: function(err) {
                        console.error(err);
                        swal({
                            title: 'Error',
                            text: 'An error occurred while saving. Please try again.',
                            icon: 'error',
                            button: 'Ok',
                        });
                    }
                });
            });

            $('#ServiceAndProcess').on('change', function() {
                $('#From').attr('readonly', true);
                $('#To').attr('readonly', true);

                let proc = $('#ServiceAndProcess option:selected').val();
                fetchModalData(proc).then(function(data) {
                    $("#ServiceProvider").find("option:not(:first)").remove();
                    data.serviceProviders.forEach(element => {
                        $('#ServiceProvider').append('<option id=' + element.Id +
                            ' value=' + element.Code + '>' + element.Name + '</option>');
                    });
                }).catch(function(err) {
                    console.log(err)
                });
                getMinMaxDate();
            });

            $('#ContractType, #ServiceProvider, #ServiceClass, #Origin').on('change', function() {
                getMinMaxDate();
            });

            function getMinMaxDate() {
                let sp_id = $('#ServiceProvider option:selected').attr('id');
                $('#serviceProviderID').val(sp_id);

                let code = $('#ServiceProvider option:selected').val();
                let costorrevenue = $('#ContractType option:selected').val();
                let jobType = $('#ServiceAndProcess option:selected').val();
                let serviceAndProcess = $('#ServiceAndProcess option:selected').text();
                let ServiceClass = $('#ServiceClass option:selected').val();
                let OriginCountry = $('#Origin option:selected').val();

                let data = {
                    'costorrevenue': costorrevenue,
                    'jobType': jobType,
                    'code': code,
                    'serviceAndProcess': serviceAndProcess,
                    'ServiceClass': ServiceClass || null,
                    'OriginCountry': OriginCountry
                };

                console.log("getMinMaxDate() payload:", data);

                if (
                    data.costorrevenue && data.costorrevenue.trim() !== '' &&
                    data.jobType && data.jobType.trim() !== '' &&
                    data.code && data.code.trim() !== '' &&
                    data.serviceAndProcess && data.serviceAndProcess.trim() !== '' &&
                    data.OriginCountry && data.OriginCountry.trim() !== ''
                ) {
                    $.ajax({
                        url: 'get-min-date',
                        type: 'POST',
                        data: data,
                        success: function(response) {
                            console.log("getMinMaxDate() response:", response);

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
                        error: function(err) {
                            console.error('AJAX error:', err);
                            swal({
                                title: 'Error',
                                text: 'Failed to fetch dates. Please try again.',
                                icon: 'error',
                                button: 'Ok',
                            });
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
                $('#ServiceProvider').prop("disabled", variant);
                $('#Currency').prop("disabled", variant);
                $('#FSCRate').prop("disabled", variant);
            }

            function fetchRateData(rateID) {
                $.ajax({
                    url: '/rate/' + rateID,
                    type: 'POST',
                    success: function(response) {
                        console.log(response);
                        $('#ServiceAndProcess').append('<option selected>' + response.rate.ContractNo +
                            '</option>');
                        $('#ContractType').append('<option selected>' + response.rate.ContractType +
                            '</option>');
                        $('#ServiceClass').append('<option selected>' + response.rate.ServiceClass +
                            '</option>');
                        $('#Origin').append('<option selected>' + response.rate.OriginLocation +
                            '</option>');
                        $('#ServiceProvider').append('<option selected value=' + response.rate
                            ?.ServiceProviderCode + '>' +
                            response.rate.ServiceProvider + '</option>');
                        $('#FSCRate').val(response.rate.FSCRate);

                        response.currencies.forEach(currency => {
                            $('#Currency').append('<option value=' + currency.CurrencyCode +
                                '>' +
                                currency.CurrencyCode + '</option>');
                        });

                        $('#Currency').val(response.rate.Currency);
                        $('#From').val(response.rate.FromDate);
                        $('#To').val(response.rate.ToDate);
                        $('#FSCRowId').val(response.rate.ID);
                        $('#serviceProviderID').val(response.rate?.ServiceProviderID);
                    },
                    error: function(err) {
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
                data.serviceProcesses.forEach(element => {
                    $('#ServiceAndProcess').append('<option id=' + element.ID + ' value=' + element
                        .ProcessCode + '>' +
                        element.SeriveProcessName + '</option>');
                });

                data.contractTypes.forEach(element => {
                    $('#ContractType').append('<option id=' + element + ' value=' + element + '>' +
                        element + '</option>');
                });

                data.serviceClasses.forEach(element => {
                    $('#ServiceClass').append('<option id=' + element.Id + ' value=' + element.Code + '>' +
                        element.Code + '</option>');
                });

                data.countries.forEach(element => {
                    $('#Origin').append('<option id=' + element.CountryID + ' value=' + element.CountCode +
                        '>' +
                        element.CountryName + '</option>');
                });

                data.serviceProviders.forEach(element => {
                    $('#ServiceProvider').append('<option id=' + element.Id + ' value=' + element.Code +
                        '>' +
                        element.Name + '</option>');
                });

                data.currencies.forEach(element => {
                    $('#Currency').append('<option id=' + element.CurrencyID + ' value=' + element
                        .CurrencyCode + '>' +
                        element.CurrencyCode + '</option>');
                });
            }

            function resetModalInputs() {
                const fields = [
                    'ServiceAndProcess', 'ContractType', 'ServiceClass', 'Origin',
                    'ServiceProvider', 'Currency', 'FSCRate', 'From', 'To', 'FSCRowId', 'serviceProviderID'
                ];

                fields.forEach(field => {
                    if (field === 'FSCRate' || field === 'From' || field === 'To' || field === 'FSCRowId' || field === 'serviceProviderID') {
                        $('#' + field).val('').removeClass('is-invalid');
                    } else {
                        $('#' + field).empty().append('<option></option>').removeClass('is-invalid');
                    }
                });
            }

            $('#activeFSCRevenue').click(function() {
                filter = 'Revenue';
                ratesTable.ajax.url('/getFSCRates/' + filter + '/' + 1).load();
            });

            $('#activeFSCCost').click(function() {
                filter = 'Cost';
                ratesTable.ajax.url('/getFSCRates/' + filter + '/' + 1).load();
            });

            $('#inActiveFSCRevenue').click(function() {
                filter = 'Revenue';
                ratesTable.ajax.url('/getFSCRates/' + filter + '/' + 0).load();
            });

            $('#inActiveFSCCost').click(function() {
                filter = 'Cost';
                ratesTable.ajax.url('/getFSCRates/' + filter + '/' + 0).load();
            });

            $('#all').click(function() {
                filter = 'All';
                ratesTable.ajax.url('/getFSCRates/' + filter + '/' + 1).load();
            });
        });
    </script>
@endsection
