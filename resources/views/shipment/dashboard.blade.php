@extends('layouts.app')

@section('title', 'SCM Dashboard')

@section('content')
    <div class="">
        <div class="p-1">
            <button class="btn btn-sm btn-warning" style="width:90px;" id="fail">Failed</button>
            <button class="btn btn-sm btn-success" style="width:90px;" id="success">Success</button>
            <a href="/scm/re-trigger-all" target="_blank" class="btn btn-sm btn-primary" style="width:100px;" >Re-Trigger All</a>
        </div>

        <table class="table table-sm" id="dashboardTable">
            <thead>
                <th>Reference Number</th>
                <th>File Respond Send</th>
                <th>File Respond Received</th>
                <th>Charge Respond</th>
                <th>Document Respond</th>
                <th>Submitted On</th>
                <th>Triggered By</th>
                <th>Triggered On</th>
            </thead>
            <tbody>
                @forelse ($subDetails as $subDetail)
                    <tr>
                        <td><a target="__blank" href="/shipment/{{ $subDetail->ExpressShipmentInfoID }}">{{ $subDetail->ReferenceNo }}</a></td>
                        <td>
                            <a target="_blank" href="{{ URL::signedRoute('download-xml', [$subDetail->Id]) }}"
                                class="text-sm">XML File <i class="mdi mdi-download"></i>
                            </a>
                        </td>
                        <td>
                            @if (!str_contains($subDetail->FileRespondReceived, 'Success'))
                                {{-- TODO:  show the errors --}}
                               <span><a href="#" id="errors" code="{{ $subDetail->Id }}" criteria="FileRespondReceived" data-toggle="tooltip" title="View">
                                    <span class="text-danger">Fail</span>
                                    <i class="mdi mdi-eye"></i>
                                </a></span> &nbsp;
                                <small><a href="/scmIntergration/{{ $subDetail->ExpressShipmentInfoID }}"><i
                                            class="fa fa-refresh" aria-hidden="true" data-toggle="tooltip"
                                            title="Re-Trigger"></i></a></small>
                            @else
                                Success
                            @endif
                        </td>
                        <td>
                            @if (!str_contains($subDetail->AddChargeRespond, 'Revenue & Cost Charges Added Sucessfully...........') || !str_contains($subDetail->AddChargeRespond, 'Success'))
                                <a href="#" id="errors" code="{{ $subDetail->Id }}" criteria="AddChargeRespond" data-toggle="tooltip" title="View">
                                    <span class="text-danger">Fail</span>
                                    <i class="mdi mdi-eye"></i>
                                </a>
                                <small><a
                                        href='{{ URL::signedRoute('push-charges', [$subDetail->ExpressShipmentInfoID]) }}'><i
                                            class="fa fa-refresh" aria-hidden="true" data-toggle="tooltip"
                                            title="Re-Trigger"></i></a></small>
                            @else
                                Success
                            @endif
                        </td>
                        <td>
                            @if (!str_contains($subDetail->DocumentRespond, 'Sucessfully Uploaded') || !str_contains($subDetail->DocumentRespond, 'All Documents Sucessfully Uploaded into SCM...........'))
                                {{-- {{ substr($subDetail->DocumentRespond, 0, 30) }} --}}
                                <a href="#" id="errors" code="{{ $subDetail->Id }}" criteria="DocumentRespond" data-toggle="tooltip" title="View">
                                    <span class="text-danger">Fail</span>
                                    <i class="mdi mdi-eye"></i>
                                </a>
                                <small><a
                                        href='{{ URL::signedRoute('push-documents', [$subDetail->ExpressShipmentInfoID]) }}'><i
                                            class="fa fa-refresh" aria-hidden="true" data-toggle="tooltip"
                                            title="Re-Trigger"></i></a></small>
                            @else
                                Success
                            @endif
                        </td>
                        <td>{{ $subDetail->CreatedOn }}</td>
                        <td>{{ $subDetail->CreatedBy }}</td>
                        <td>{{ $subDetail->LastModifiedOn }}</td>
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
                  <button type="button" class="btn btn-outline-secondary btn-sm" data-dismiss="modal"><i class="mdi mdi-close-circle-outline"></i> Close</button>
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
            let dashboardTable = $('#dashboardTable').DataTable({

            });

            searchTable('Fail');

            $('#success').on('click', function () {
                searchTable('Success');
            });
            $('#fail').on('click', function () {
                searchTable('Fail');
            });

            function searchTable(param) {
                dashboardTable
                    /*.columns([4])*/
                    .search(param)
                    .order([6, 'desc']) /**/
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
        });
    </script>
@endsection
