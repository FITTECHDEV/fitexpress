@extends('layouts.app')

@section('styles')

@endsection

@section('content')
    <div class="row">
        <div class="col-6 col-xl-8 mb-4 mb-xl-0">
            {{-- <h3 class="font-weight-bold">{{ config('app.name', "FIT EXPRESS")}}</h3> --}}
            <h2 class="font-weight-normal mb-1">Shipment Details</h2>
        </div>
        <div class="col-6 col-xl-4">
            <div class="text-right">
                <div class="dropdown flex-md-grow-1 flex-xl-grow-0">
                    <a href="{{ route('shipment.create') }}" class="btn btn-primary btn-sm"><i class="icon-plus"></i>
                        Create Shipment</a>
                </div>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <div id="example_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <table id="shipmentTable" class="display expandable-table dataTable no-footer" style="width: 100%;"
                        role="grid">
                        <thead>
                            <tr role="row">
                                <th class="select-checkbox sorting_disabled" rowspan="1" colspan="1" aria-label="Quote#"
                                    style="width: 56px;">Quote#</th>
                                <th class="sorting_asc" tabindex="0" aria-controls="example" rowspan="1" colspan="1"
                                    aria-label="Product: activate to sort column descending" aria-sort="ascending"
                                    style="width: 61px;">Product</th>
                                <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1"
                                    aria-label="Business type: activate to sort column ascending" style="width: 103px;">
                                    Business type</th>
                                <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1"
                                    aria-label="Policy holder: activate to sort column ascending" style="width: 98px;">
                                    Policy holder</th>
                                <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1"
                                    aria-label="Premium: activate to sort column ascending" style="width: 69px;">Premium
                                </th>
                                <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1"
                                    aria-label="Status: activate to sort column ascending" style="width: 51px;">Status</th>
                                <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1"
                                    aria-label="Updated at: activate to sort column ascending" style="width: 84px;">Updated
                                    at</th>
                                <th class="details-control sorting_disabled" rowspan="1" colspan="1" aria-label=""
                                    style="width: 3px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="odd">
                                <td valign="top" colspan="8" class="dataTables_empty">No data available in table</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            {{-- <div class="row">
                <div class="col-sm-12 col-md-5"></div>
                <div class="col-sm-12 col-md-7"></div>
            </div> --}}
        </div>
    </div>
@endsection

@section('scripts')

@endsection
