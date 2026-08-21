@extends('layouts.app')

@section('title', 'WhatsApp Milestone Updates')

@section('content')
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <h4 class="mb-0">WhatsApp Milestone Updates</h4>
    </div>

    <div class="card milestones-card">
        <div class="card-header">
            <div class="row align-items-end">
                <div class="col-md-3">
                    <label for="filter-job-no">Job No</label>
                    <input type="text" id="filter-job-no" class="form-control form-control-sm" placeholder="e.g. UG-AI-26-00391">
                </div>
                <div class="col-md-2">
                    <label for="filter-status">Status</label>
                    <select id="filter-status" class="form-control form-control-sm">
                        <option value="">All Statuses</option>
                        <option value="received">Received</option>
                        <option value="sent">Sent</option>
                        <option value="delivered">Delivered</option>
                        <option value="failed">Failed</option>
                        <option value="undelivered">Undelivered</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="filter-date-from">From Date</label>
                    <input type="date" id="filter-date-from" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <label for="filter-date-to">To Date</label>
                    <input type="date" id="filter-date-to" class="form-control form-control-sm">
                </div>
                <div class="col-md-3 d-flex">
                    <button id="btn-filter" class="btn btn-sm btn-primary flex-fill mr-2">
                        <i class="fa fa-filter"></i> Filter
                    </button>
                    <button id="btn-export" class="btn btn-sm btn-success flex-fill">
                        <i class="fa fa-file-excel"></i> Export
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body table-responsive">
            <table id="milestones-table" class="table table-bordered table-striped table-sm" style="width:100%">
                <thead>
                    <tr>
                        <th>Job No</th>
                        <th>Activity</th>
                        <th>Code</th>
                        <th>Profile</th>
                        <th>From</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Body</th>
                        <th>Created On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    <div class="modal fade" id="details-modal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Correspondence Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="details-error" class="alert alert-danger d-none"></div>
                    <h6>Inbound</h6>
                    <pre id="inbound-json" class="bg-light p-2" style="max-height:250px;overflow:auto;"></pre>
                    <h6>Outbound</h6>
                    <pre id="outbound-json" class="bg-light p-2" style="max-height:250px;overflow:auto;"></pre>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        .milestones-card .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #e3e6ea;
        }

        .milestones-card label {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #6c757d;
            margin-bottom: 0.25rem;
        }

        #btn-export {
            background-color: #1e7e34;
            border-color: #1e7e34;
        }

        #btn-export:hover {
            background-color: #17692c;
            border-color: #17692c;
        }

        #btn-export:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        #milestones-table td, #milestones-table th {
            vertical-align: middle;
            font-size: 0.85rem;
        }

        #milestones-table .badge {
            font-size: 0.7rem;
            padding: 0.35em 0.6em;
            letter-spacing: 0.02em;
        }

        .view-details {
            font-size: 0.75rem;
        }
    </style>
@endsection

@section('scripts')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function () {
            const table = $('#milestones-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('whatsapp-milestones.data') }}",
                    data: function (d) {
                        d.job_no = $('#filter-job-no').val();
                        d.status = $('#filter-status').val();
                        d.date_from = $('#filter-date-from').val();
                        d.date_to = $('#filter-date-to').val();
                    }
                },
                columns: [
                    { data: 'JobNo', name: 'JobNo', defaultContent: '-' },
                    { data: 'ActivityName', name: 'ActivityName', defaultContent: '-' },
                    { data: 'ActivityCode', name: 'ActivityCode', defaultContent: '-' },
                    { data: 'ProfileName', name: 'ProfileName', defaultContent: '-' },
                    { data: 'From', name: 'From' },
                    { data: 'MessageType', name: 'MessageType' },
                    { data: 'status_badge', name: 'status_badge', orderable: false, searchable: false },
                    { data: 'body_short', name: 'body_short' },
                    { data: 'CreatedOn', name: 'CreatedOn' },
                    { data: 'actions', name: 'actions', orderable: false, searchable: false }
                ],
                order: [[8, 'desc']]
            });

            $('#btn-filter').on('click', function () {
                table.ajax.reload();
            });

            $('#btn-export').on('click', function () {
                const $btn = $(this);
                const originalHtml = $btn.html();

                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Exporting...');

                const params = new URLSearchParams({
                    job_no: $('#filter-job-no').val() ?? '',
                    status: $('#filter-status').val() ?? '',
                    date_from: $('#filter-date-from').val() ?? '',
                    date_to: $('#filter-date-to').val() ?? '',
                });

                window.location.href = `{{ route('whatsapp-milestones.export') }}?${params.toString()}`;

                // Re-enable button after a short delay since download doesn't fire a JS callback
                setTimeout(() => {
                    $btn.prop('disabled', false).html(originalHtml);
                }, 2000);
            });

            $(document).on('click', '.view-details', function () {
                const id = $(this).data('id');
                $('#details-error').addClass('d-none').text('');

                $.ajax({
                    url: `/whatsapp-milestones/${id}/details`,
                    type: 'GET',
                    success: function (res) {
                        $('#inbound-json').text(JSON.stringify(res.inbound, null, 2));
                        $('#outbound-json').text(JSON.stringify(res.outbound, null, 2));
                        if (res.errorCode) {
                            $('#details-error').removeClass('d-none')
                                .text(`Error ${res.errorCode}: ${res.errorMessage ?? ''}`);
                        }
                        $('#details-modal').modal('show');
                    },
                    error: function (xhr, status, error) {
                        console.error('Error fetching details:', error);
                        $('#details-error').removeClass('d-none').text('Failed to load details.');
                        $('#details-modal').modal('show');
                    },
                });
            });
        });
    </script>
@endsection