@extends('layouts.app')

@section('title', 'SCM Dashboard')

@section('content')
<div class=" transparent">
    <div class="row justify-content-center mb-2">
        @foreach ($final_stats as $key => $item)
            <div class="col-md-3  transparent">
                <div class="">
                    <div class="">
                        <div class="card card-tale pb-0 bg-{{ $item['Color'] }}" id="{{ Str::lower($key) }}" style="cursor:pointer">
                            <div class="card-body p-0 text-center">
                                <p class="mb-1">{{ Str::upper(str_replace('_', ' ', $key)) }}</p>
                                <p>
                                    <span class="fs-30">{{ $item['StatusCount'] }}</span>
                                    <span class="badge badge-secondary">{{ $item['Percentage'] }}%</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        {{-- <div class="col-md-3  transparent">
            <div class="">
                <div class="">
                    <div class="card card-tale pb-0 bg-warning" id="pending_billing" style="cursor:pointer">
                        <div class="card-body p-0 text-center">
                            <p class="mb-1">PENDING BILLING</p>
                            <p>
                                <span class="fs-30">0</span>
                                <span class="badge badge-secondary">0%</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3   transparent">
            <div class="">
                <div class="">
                    <div class="card card-tale pb-0 bg-primary" id="ready_for_billing" style="cursor:pointer">
                        <div class="card-body p-0 text-center">
                            <p class="mb-1">READY FOR BILLING</p>
                            <p>
                                <span class="fs-30">0</span>
                                <span class="badge badge-secondary">0%</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3  transparent">
            <div class="">
                <div class="">
                    <div class="card bg-success pb-0" id="invoiced" style="cursor:pointer">
                        <div class="card-body p-0 text-center text-white">
                            <p class="mb-1">INVOICED</p>
                            <p>
                                <span class="fs-30">0</span>
                                <span class="badge badge-secondary">0%</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}
        <div class="col-md-3  transparent">
            <div class="">
                <div class="">
                    <div class="card card-tale pb-0" id="all" style="cursor:pointer">
                        <div class="card-body p-0 text-center">
                            <p class="mb-1">ALL SHIPMENTS</p>
                            <p>
                                <span class="fs-30">{{ $totalShipmentsLast3Months }}</span>
                                {{-- <span class="badge badge-secondary">0%</span> --}}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="table-responsive">
    <table class="table table-sm w-100" id="dashboardTable">
        <thead>
            <th>Reference Number</th>
            <th>Service Type</th>
            <th>Shipperrrr</th>
            <th>Consignee</th>
            <th>Origin</th>
            <th>Destination</th>
            <th>Revenue</th>
            <th>Cost</th>
            <th>File Respond Send</th>
            <th>File Respond Received</th>
            <th>Charge Respond</th>
            <th>Document Respond</th>
            <th>Submission Status</th>
            <th>Submitted On</th>
            <th>Triggered By</th>
            <th>Triggered On</th>
            <th>Options</th>
        </thead>
        <tbody>
            @forelse ($subDetails as $subDetail)
            <tr>

                <td>
                    <a target="__blank" href="{{ URL::signedRoute('bill', [$subDetail->ExpressShipmentInfoID]) }}">{{
                        $subDetail->ReferenceNo }}</a>
                </td>
                <td>
                    {{ $subDetail->ServiceType ?? 'Not Updated' }}
                </td>
                <td>{{ $subDetail->Shipper ?? 'Not Updated' }}</td>
                <td>{{ $subDetail->Consignee ?? 'Not Updated' }}</td>
                <td>{{ $subDetail->Origin ?? 'Not Updated' }}</td>
                <td>{{ $subDetail->Destination ?? 'Not Updated' }}</td>
                <td>{{ $subDetail->Revenue ?? '0.00' }}</td>
                <td>{{ $subDetail->Cost ?? '0.00' }}</td>
                <td>
                    @isset($subDetail->FileRespondReceived)
                    <a target="_blank" href="{{ URL::signedRoute('download-xml', [$subDetail->Id]) }}"
                        class="text-sm">XML File <i class="mdi mdi-download"></i>
                    </a>
                    @else
                        Pending Billing
                    @endisset
                </td>
                <td>
                    @isset($subDetail->FileRespondReceived)

                            @if (str_contains($subDetail->FileRespondReceived, 'Success') || str_contains($subDetail->FileRespondReceived, 'Successfully') )
                            {{-- <span>
                                <a href="#" id="errors" code="{{ $subDetail->Id }}" criteria="FileRespondReceived"
                                    data-toggle="tooltip" title="View">
                                    <span class="text-danger">Fail</span>
                                    <i class="mdi mdi-eye"></i>
                                </a>
                            </span> &nbsp; --}}
                            {{-- <small>
                                <a href="/scmIntergration/{{ $subDetail->ExpressShipmentInfoID }}">
                                    <i class="fa fa-refresh" style="font-size: 14px" aria-hidden="true" data-toggle="tooltip" title="Re-Trigger"></i>
                                </a>
                            </small> --}}
                            Success
                            @else
                                Failed
                            @endif
                    @else
                    Pending Billing
                    @endisset
                </td>
                <td>
                    @isset($subDetail->AddChargeRespond)
                        @if (str_contains($subDetail->AddChargeRespond, 'Sucessfully') ||
                        str_contains($subDetail->AddChargeRespond, 'Success'))
                        {{-- <a href="#" id="errors" code="{{ $subDetail->Id }}" criteria="AddChargeRespond"
                            data-toggle="tooltip" title="View">
                            <span class="text-danger">Fail</span>
                            <i class="mdi mdi-eye"></i>
                        </a>
                        <small>
                            <a href='{{ URL::signedRoute('push-charges', [$subDetail->ExpressShipmentInfoID]) }}'>
                                <i class="fa fa-refresh" aria-hidden="true" data-toggle="tooltip"
                                    title="Re-Trigger"></i>
                                </a>
                        </small> --}}
                        Success
                        @else
                            Failed
                        @endif
                    @else
                        Pending Billing
                    @endisset

                </td>
                <td>
                    @isset($subDetail->DocumentRespond)
                        @if (str_contains($subDetail->DocumentRespond, 'Sucessfully') || str_contains($subDetail->DocumentRespond, 'Success'))
                        {{-- <a href="#" id="errors" code="{{ $subDetail->Id }}" criteria="DocumentRespond" data-toggle="tooltip"
                            title="View">
                            <span class="text-danger">Fail</span>
                            <i class="mdi mdi-eye"></i>
                        </a>
                        <small>
                            <a href='{{ URL::signedRoute('push-documents', [$subDetail->ExpressShipmentInfoID]) }}'><i
                                    class="fa fa-refresh" aria-hidden="true" data-toggle="tooltip"
                                    title="Re-Trigger"></i></a>
                                </small> --}}
                                Success
                        @else
                        Failed
                        @endif
                    @else
                        Pending Billing
                    @endisset

                </td>
                <td>{{ str_replace("_"," ",$subDetail->SubmissionStatus) }}</td>
                <td>{{ $subDetail->CreatedOn }}</td>
                <td>{{ $subDetail->CreatedBy }}</td>
                <td>{{ $subDetail->LastModifiedOn }}</td>
                <td>
                    <a class="mr-2"
                    target="__blank"
                        href="{{ URL::signedRoute('bill', [$subDetail->ExpressShipmentInfoID]) }}"><i class="fa fa-eye"></i></a>
                    <a href="/#"><i class="fa fa-download"></i></a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">No Submission Details</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    {{-- error modal --}}
    <div class="modal fade" tabindex="-1" id="errorModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Errors</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="errorValue"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-dismiss="modal"><i
                            class="mdi mdi-close-circle-outline"></i> Close</button>
                    {{-- <button type="button" class="btn btn-primary">Save changes</button> --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(() => {
        });
        let today = new Date();
        let dd = String(today.getDate()).padStart(2, '0');
        let mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
        let yyyy = today.getFullYear();

        today = mm + '_' + dd + '_' + yyyy;

        // $('#dashboardTable tfoot th').each(function () {
        //     var title = $(this).text();
        //     $(this).html('<input type="text" placeholder="Search ' + title + '" />');
        // });

            let dashboardTable = $('#dashboardTable').DataTable({
                "order": [[7, 'asc']],
                // processing: true,
                // serverSide: true,
                // stateSave: true,
                scrollX: true,
                autoWidth: true,
                // bPaginate: true,
                // ajax: '{!! URL::signedRoute('scm_data') !!}',
                fixedColumns: {
                    left: 1,
                    right: 1
                },
                // buttons: [
                //     {
                //         extend: 'colvis',
                //         text: '<a href="#">Column Visibility</a>',
                //         columns: ':not(.noVis)',
                //         columnText: function(dt, idx, title) {
                //             return title;
                //         },
                //     },
                //     {
                //         text: '<img src="https://img.icons8.com/fluency/20/000000/microsoft-excel-2019.png" />',
                //         extend: 'excel',
                //         title: 'FIT_EXPRESS_REPORT_' + today,
                //     },
                // ],
                // columns: [
                //     {
                //         data: 'ReferenceNo',
                //         name: 'Reference_Number',
                //     },
                //     {
                //     data: 'TriggeredOn',
                //     name: 'Triggered_On',
                //     },
                //     {
                //         data: 'Functions',
                //         name: 'Functions',
                //         orderable: false,
                //         searchable: false
                //     },
                // ],
                // columnDefs: [{
                //         targets: 1,
                //         className: 'noVis'
                //     },
                //     {
                //         targets: 0,
                //         className: 'noVis'
                //     }
                // ],
                initComplete: function () {
                    // Apply the search
                    // this.api()
                    //     .columns()
                    //     .every(function () {
                    //         var that = this;

                    //         $('input', this.footer()).on('keyup change clear', function () {
                    //         if (that.search() !== this.value) {
                    //         that.search(this.value).draw();
                    //         }
                    //     });
                    // });
                },
            });



            // searchTable('Fail');

            $('#ready_for_billing').on('click', function () {
                // searchTable('Ready For Billing');
                searchTableByCol(12, 'Ready For Billing');
            });

            $('#pending_billing').on('click', function () {
                // searchTable('Pending Billing');
                searchTableByCol(12, 'Pending Billing');
            });

            $('#invoiced').on('click', function () {
            // searchTable('Pending Billing');
            searchTableByCol(12, 'Invoiced');
            });

            $('#all').on('click', function () {
                // searchTable("");
                searchTableByCol(12,"");
            });

            function searchTable(param) {
                dashboardTable
                    .search(param)
                    // .order([7, 'desc'])
                    .draw();
            }

            function searchTableByCol(col, param) {
                dashboardTable
                .columns(col)
                .search(param)
                // .order([7, 'desc'])
                .draw();
            }

            /** Errors view*/
            $(document.body).on('click', "a[id='errors']", function(e){
                e.preventDefault();
                let submissionId = $(this).attr('code');
                let sucmissionCriteria = $(this).attr('criteria');
                $('.overlay').show();
                $.ajax({
                    url: '/submission_errors/'+sucmissionCriteria+'/'+submissionId,
                    type: 'GET',
                    success: function(response){
                        $('#errorModal').modal('show');
                        $('#errorValue').empty();
                        $('#errorValue').append(response);
                    },
                    error: function(error){
                        console.log(error);
                    }
                });
                $('.overlay').hide();
            });
</script>
@endsection
