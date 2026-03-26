@extends('layouts.app')

@section('styles')
<style>
    .card-outline-top-primary  { border-top: 3px solid #007bff; }
    .card-outline-top-warning  { border-top: 3px solid #ffc107; }
    .card-outline-top-success  { border-top: 3px solid #28a745; }
    .card-outline-top-info     { border-top: 3px solid #17a2b8; }
    .card-outline-top-danger   { border-top: 3px solid #dc3545; }
    .card-outline-top-secondary{ border-top: 3px solid #6c757d; }

    #activity-log .list-group-item { font-size: 0.82rem; padding: 6px 12px; }
    #activity-log .log-success { border-left: 3px solid #28a745; }
    #activity-log .log-error   { border-left: 3px solid #dc3545; }
    #activity-log .log-info    { border-left: 3px solid #17a2b8; }
</style>
@endsection

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="row mb-3">
        <div class="col-12">
            <h3 class="page-title">
                <i class="mdi mdi-truck-delivery"></i> Last Mile Operations
                <small class="text-muted ml-2" style="font-size:0.75rem;">ET eCom LMP &mdash; Scan · Accept · Dispatch</small>
            </h3>
        </div>
    </div>

    {{-- Alert Area --}}
    <div id="alert-area"></div>

    {{-- ══════════════════════════════════════════════════════════
         STEP 1 — LOAD INFO
    ══════════════════════════════════════════════════════════ --}}
    <div class="card card-outline-top-primary">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="card-title mb-0">
                <span class="badge badge-primary mr-1">1</span> Load Information
            </h6>
            <button type="button" class="btn btn-primary btn-sm" id="btn-load-info">
                <i class="mdi mdi-refresh mr-1"></i> Fetch Load Info
            </button>
        </div>
        <div class="card-body p-0">
            <div id="load-info-placeholder" class="text-center text-muted py-4">
                <i class="mdi mdi-truck mdi-36px d-block mb-2"></i>
                Click <strong>Fetch Load Info</strong> to retrieve current load data.
            </div>
            <div id="load-info-table-wrap" class="table-responsive" style="display:none;">
                <table class="table table-bordered table-hover table-sm mb-0" id="load-info-table">
                    <thead class="thead-light">
                        <tr>
                            <th>Entity ID</th>
                            <th>Description</th>
                            <th>Connotes</th>
                            <th>Bags</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="load-info-body"></tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════
         STEP 2 — SCAN LOAD
    ══════════════════════════════════════════════════════════ --}}
    <div class="card card-outline-top-warning">
        <div class="card-header">
            <h6 class="card-title mb-0">
                <span class="badge badge-warning mr-1">2</span> Scan Load
            </h6>
        </div>
        <div class="card-body">
            <div class="row align-items-end">
                <div class="col-md-4">
                    <label class="font-weight-bold">Entity ID</label>
                    <input type="text" id="scan-entity-id" class="form-control" placeholder="e.g. ENT001">
                </div>
                <div class="col-md-5">
                    <label class="font-weight-bold">Scan Value <small class="text-muted">(connote / bag number)</small></label>
                    <div class="input-group">
                        <input type="text" id="scan-value" class="form-control" placeholder="Scan or type value…">
                        <div class="input-group-append">
                            <button class="btn btn-warning" id="btn-scan">
                                <i class="mdi mdi-barcode-scan mr-1"></i> Scan
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div id="scan-result-wrap" class="mt-3" style="display:none;">
                <h6 class="font-weight-bold text-muted mb-2">Scanned Items</h6>
                <ul class="list-group" id="scan-result-list"></ul>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════
         STEP 3 — ACCEPT LOAD
    ══════════════════════════════════════════════════════════ --}}
    <div class="card card-outline-top-success">
        <div class="card-header">
            <h6 class="card-title mb-0">
                <span class="badge badge-success mr-1">3</span> Accept Load
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <label class="font-weight-bold">Connote Numbers <small class="text-muted">(comma-separated)</small></label>
                    <textarea id="accept-connotes" class="form-control" rows="2" placeholder="CN001, CN002, CN003"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="font-weight-bold">Bag Numbers <small class="text-muted">(comma-separated, optional)</small></label>
                    <textarea id="accept-bags" class="form-control" rows="2" placeholder="BAG001, BAG002"></textarea>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-4">
                    <label class="font-weight-bold">Location Code</label>
                    <input type="text" id="accept-location" class="form-control" placeholder="e.g. NBI">
                </div>
                <div class="col-md-4">
                    <label class="font-weight-bold">Timestamp</label>
                    <input type="datetime-local" id="accept-timestamp" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="font-weight-bold">User Name</label>
                    <input type="text" id="accept-username" class="form-control" value="{{ auth()->user()->name ?? '' }}">
                </div>
            </div>
            <div class="mt-3">
                <button class="btn btn-success" id="btn-accept">
                    <i class="mdi mdi-check-circle mr-1"></i> Accept Load
                </button>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════
         STEP 4 — DEBAG
    ══════════════════════════════════════════════════════════ --}}
    <div class="card card-outline-top-info">
        <div class="card-header">
            <h6 class="card-title mb-0">
                <span class="badge badge-info mr-1">4</span> Debag
            </h6>
        </div>
        <div class="card-body">
            <div class="row align-items-end">
                <div class="col-md-4">
                    <label class="font-weight-bold">Bag Number</label>
                    <input type="text" id="debag-bag-number" class="form-control" placeholder="e.g. BAG001">
                </div>
                <div class="col-md-3">
                    <button class="btn btn-info" id="btn-debag">
                        <i class="mdi mdi-package-variant-closed mr-1"></i> Debag
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════
         STEP 5 — OUT FOR DELIVERY
    ══════════════════════════════════════════════════════════ --}}
    <div class="card card-outline-top-danger">
        <div class="card-header">
            <h6 class="card-title mb-0">
                <span class="badge badge-danger mr-1">5</span> Out for Delivery
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <label class="font-weight-bold">Connote Numbers <small class="text-muted">(comma-separated)</small></label>
                    <textarea id="ofd-connotes" class="form-control" rows="2" placeholder="CN001, CN002"></textarea>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="font-weight-bold">Driver Name</label>
                            <input type="text" id="ofd-driver-name" class="form-control" placeholder="John Doe">
                        </div>
                        <div class="col-md-6">
                            <label class="font-weight-bold">Driver Contact</label>
                            <input type="text" id="ofd-driver-contact" class="form-control" placeholder="+254700000000">
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label class="font-weight-bold">Vehicle Type</label>
                            <select id="ofd-vehicle-type" class="form-control">
                                <option value="">-- Select --</option>
                                <option value="Motorcycle">Motorcycle</option>
                                <option value="Van">Van</option>
                                <option value="Truck">Truck</option>
                                <option value="Bicycle">Bicycle</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <button class="btn btn-danger" id="btn-ofd">
                    <i class="mdi mdi-truck-fast mr-1"></i> Dispatch Out for Delivery
                </button>
            </div>
        </div>
    </div>

    {{-- Activity Log --}}
    <div class="card card-outline-top-secondary">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="card-title mb-0"><i class="mdi mdi-format-list-bulleted mr-1"></i> Activity Log</h6>
            <button class="btn btn-sm btn-default" id="btn-clear-log">
                <i class="mdi mdi-delete mr-1"></i> Clear
            </button>
        </div>
        <div class="card-body p-0">
            <ul class="list-group list-group-flush" id="activity-log" style="max-height:260px; overflow-y:auto;">
                <li class="list-group-item text-muted" style="font-size:0.82rem;">No activity yet.</li>
            </ul>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
$(function () {

    const CSRF = $('meta[name="csrf-token"]').attr('content');

    // ── Helpers ──────────────────────────────────────────────────────────────

    function parseList(str) {
        return str.split(',').map(s => s.trim()).filter(Boolean);
    }

    function log(msg, type = 'info') {
        const time  = new Date().toLocaleTimeString();
        const cls   = `log-${type}`;
        const icon  = type === 'success' ? 'check-circle' : type === 'error' ? 'close-circle' : 'information';
        const color = type === 'success' ? 'text-success' : type === 'error' ? 'text-danger' : 'text-info';

        const $item = $(`
            <li class="list-group-item ${cls}">
                <i class="mdi mdi-${icon} ${color} mr-1"></i>
                <strong>${time}</strong> — ${msg}
            </li>
        `);

        $('#activity-log').find('.text-muted').remove();
        $('#activity-log').prepend($item);
    }

    function flash(msg, type = 'success') {
        const cls  = type === 'success' ? 'alert-success' : type === 'error' ? 'alert-danger' : 'alert-info';
        const icon = type === 'success' ? 'check-circle' : type === 'error' ? 'alert-circle' : 'information';
        const $el  = $(`
            <div class="alert ${cls} alert-dismissible fade show" role="alert">
                <strong><i class="mdi mdi-${icon}"></i></strong> ${msg}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        `);
        $('#alert-area').html($el);
        setTimeout(() => $el.alert('close'), 5000);
    }

    function loading(btn, state) {
        if (state) {
            $(btn).prop('disabled', true).prepend('<span class="spinner-border spinner-border-sm mr-1"></span>');
        } else {
            $(btn).prop('disabled', false).find('.spinner-border').remove();
        }
    }

    function handleResponse(res, successMsg) {
        if (res.success !== false) {
            flash(successMsg, 'success');
            log(successMsg, 'success');
        } else {
            const msg = res.message || 'Operation failed.';
            flash(msg, 'error');
            log(msg, 'error');
        }
    }

    function handleError(xhr, context) {
        const msg = xhr.responseJSON?.message || `${context} failed (${xhr.status}).`;
        flash(msg, 'error');
        log(msg, 'error');
    }

    // ── 1. Fetch Load Info ───────────────────────────────────────────────────

    $('#btn-load-info').on('click', function () {
        loading(this, true);
        log('Fetching load info…', 'info');

        $.ajax({
            url: '{{ route("lmp.load-info") }}',
            method: 'GET',
            success(data) {
                const rows = Array.isArray(data) ? data : (data.data ?? []);
                if (!rows.length) {
                    $('#load-info-placeholder').html('<i class="mdi mdi-inbox mdi-36px d-block mb-2 text-muted"></i>No load data returned.').show();
                    $('#load-info-table-wrap').hide();
                    return;
                }
                let html = '';
                rows.forEach(row => {
                    html += `
                        <tr>
                            <td><code>${row.entityId ?? '—'}</code></td>
                            <td>${row.description ?? '—'}</td>
                            <td><span class="badge badge-primary">${row.connoteCount ?? 0}</span></td>
                            <td><span class="badge badge-secondary">${row.bagCount ?? 0}</span></td>
                            <td><span class="badge badge-${row.status === 'Active' ? 'success' : 'warning'}">${row.status ?? '—'}</span></td>
                            <td class="text-center">
                                <button class="btn btn-xs btn-outline-warning btn-use-entity" data-id="${row.entityId ?? ''}">
                                    Use
                                </button>
                            </td>
                        </tr>`;
                });
                $('#load-info-body').html(html);
                $('#load-info-placeholder').hide();
                $('#load-info-table-wrap').show();
                log('Load info fetched successfully.', 'success');
            },
            error(xhr) { handleError(xhr, 'Fetch load info'); },
            complete() { loading('#btn-load-info', false); }
        });
    });

    $(document).on('click', '.btn-use-entity', function () {
        const id = $(this).data('id');
        $('#scan-entity-id').val(id).focus();
        flash(`Entity <strong>${id}</strong> loaded into Scan section.`, 'info');
    });

    // ── 2. Scan Load ─────────────────────────────────────────────────────────

    $('#btn-scan').on('click', function () {
        const entityId  = $('#scan-entity-id').val().trim();
        const scanValue = $('#scan-value').val().trim();

        if (!entityId || !scanValue) { flash('Entity ID and Scan Value are required.', 'error'); return; }

        loading(this, true);
        log(`Scanning: ${scanValue} → Entity ${entityId}`, 'info');

        $.ajax({
            url: '{{ route("lmp.scan") }}',
            method: 'POST',
            contentType: 'application/json',
            headers: { 'X-CSRF-TOKEN': CSRF },
            data: JSON.stringify({ entity_id: entityId, scan_value: scanValue }),
            success(res) {
                const $item = $(`
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="mdi mdi-barcode text-warning mr-2"></i><strong>${scanValue}</strong></span>
                        <span class="badge badge-success badge-pill">Scanned</span>
                    </li>`);
                $('#scan-result-list').append($item);
                $('#scan-result-wrap').show();
                $('#scan-value').val('').focus();
                log(`Scanned: ${scanValue}`, 'success');
            },
            error(xhr) { handleError(xhr, 'Scan'); },
            complete() { loading('#btn-scan', false); }
        });
    });

    $('#scan-value').on('keypress', function (e) {
        if (e.which === 13) $('#btn-scan').trigger('click');
    });

    // ── 3. Accept Load ───────────────────────────────────────────────────────

    const now = new Date();
    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
    $('#accept-timestamp').val(now.toISOString().slice(0, 16));

    $('#btn-accept').on('click', function () {
        const connotes  = parseList($('#accept-connotes').val());
        const bags      = parseList($('#accept-bags').val());
        const location  = $('#accept-location').val().trim();
        const timestamp = $('#accept-timestamp').val();
        const userName  = $('#accept-username').val().trim();

        if (!connotes.length && !bags.length) { flash('Enter at least one connote or bag number.', 'error'); return; }
        if (!location || !timestamp || !userName) { flash('Location, timestamp, and user name are required.', 'error'); return; }

        loading(this, true);
        log(`Accepting ${connotes.length} connote(s), ${bags.length} bag(s) at ${location}…`, 'info');

        $.ajax({
            url: '{{ route("lmp.accept") }}',
            method: 'POST',
            contentType: 'application/json',
            headers: { 'X-CSRF-TOKEN': CSRF },
            data: JSON.stringify({ connotes, bags, location_code: location, timestamp, user_name: userName }),
            success(res) { handleResponse(res, `Load accepted at ${location}.`); },
            error(xhr)   { handleError(xhr, 'Accept load'); },
            complete()   { loading('#btn-accept', false); }
        });
    });

    // ── 4. Debag ─────────────────────────────────────────────────────────────

    $('#btn-debag').on('click', function () {
        const bagNo = $('#debag-bag-number').val().trim();
        if (!bagNo) { flash('Bag number is required.', 'error'); return; }

        loading(this, true);
        log(`Debagging: ${bagNo}`, 'info');

        $.ajax({
            url: '{{ route("lmp.debag") }}',
            method: 'POST',
            contentType: 'application/json',
            headers: { 'X-CSRF-TOKEN': CSRF },
            data: JSON.stringify({ bag_number: bagNo }),
            success(res) {
                handleResponse(res, `Bag ${bagNo} debagged successfully.`);
                $('#debag-bag-number').val('');
            },
            error(xhr)   { handleError(xhr, 'Debag'); },
            complete()   { loading('#btn-debag', false); }
        });
    });

    // ── 5. Out for Delivery ───────────────────────────────────────────────────

    $('#btn-ofd').on('click', function () {
        const connotes      = parseList($('#ofd-connotes').val());
        const driverName    = $('#ofd-driver-name').val().trim();
        const driverContact = $('#ofd-driver-contact').val().trim();
        const vehicleType   = $('#ofd-vehicle-type').val();

        if (!connotes.length)  { flash('Enter at least one connote.', 'error'); return; }
        if (!driverName)       { flash('Driver name is required.', 'error'); return; }
        if (!driverContact)    { flash('Driver contact is required.', 'error'); return; }
        if (!vehicleType)      { flash('Select a vehicle type.', 'error'); return; }

        loading(this, true);
        log(`Dispatching ${connotes.length} connote(s) via ${vehicleType} — Driver: ${driverName}`, 'info');

        $.ajax({
            url: '{{ route("lmp.out-for-delivery") }}',
            method: 'POST',
            contentType: 'application/json',
            headers: { 'X-CSRF-TOKEN': CSRF },
            data: JSON.stringify({ connotes, driver_name: driverName, driver_contact: driverContact, vehicle_type: vehicleType }),
            success(res) { handleResponse(res, `${connotes.length} shipment(s) dispatched out for delivery.`); },
            error(xhr)   { handleError(xhr, 'Out for delivery'); },
            complete()   { loading('#btn-ofd', false); }
        });
    });

    // ── Clear log ─────────────────────────────────────────────────────────────
    $('#btn-clear-log').on('click', function () {
        $('#activity-log').html('<li class="list-group-item text-muted" style="font-size:0.82rem;">No activity yet.</li>');
    });

});
</script>
@endsection
