@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Dukqa Booking Status Overview</h2>

    {{-- Search & Filter Bar --}}
    <form method="GET" action="{{ route('dukqa.booking.status') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search by Booking No..."
                value="{{ request('search') }}"
            >
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">-- All Statuses --</option>
                @foreach($statuses as $status)
                    <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>
        <div class="col-md-1">
            <a href="{{ route('dukqa.booking.status') }}" class="btn btn-outline-secondary w-100">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Booking No</th>
                    <th>Received On</th>
                    <th>Booking Status</th>
                    <th>Documents</th>
                    <th>Milestones Sent</th>
                    <th>Last Activity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr>
                    <td><strong>{{ $booking->BookingNo }}</strong></td>

                    <td>
                        {{ $booking->BookingReceivedOn
                            ? \Carbon\Carbon::parse($booking->BookingReceivedOn)->format('Y-m-d H:i')
                            : 'N/A' }}
                    </td>

                    <td>
                        @php
                            $badgeClass = match(strtolower($booking->BookingStatus ?? '')) {
                                'sent', 'success', 'completed' => 'success',
                                'pending'                      => 'warning text-dark',
                                'failed', 'error'              => 'danger',
                                'processing'                   => 'info text-dark',
                                default                        => 'secondary',
                            };
                        @endphp
                        <span class="badge bg-{{ $badgeClass }}">
                            {{ $booking->BookingStatus ?? 'Pending' }}
                        </span>
                    </td>

                    <td>
                        @if($booking->document_count > 0)
                            <span class="badge bg-info text-dark">{{ $booking->document_count }} doc(s)</span>
                        @else
                            <span class="text-muted small">None</span>
                        @endif
                    </td>

                    <td>
                        @if($booking->milestone_count > 0)
                            <span class="badge bg-primary">{{ $booking->milestone_count }} milestone(s)</span>
                        @else
                            <span class="text-muted small">None</span>
                        @endif
                    </td>

                    <td>
                        {{ $booking->LastActivity
                            ? \Carbon\Carbon::parse($booking->LastActivity)->format('Y-m-d H:i')
                            : 'N/A' }}
                    </td>

                    <td>
                        <button
                            class="btn btn-sm btn-outline-primary"
                            onclick="toggleDetails('{{ $booking->BookingNo }}')"
                        >
                            <i class="bi bi-chevron-down"></i> Details
                        </button>
                    </td>
                </tr>

                {{-- Expanded Details Row --}}
                <tr id="details-{{ $booking->BookingNo }}" class="d-none">
                    <td colspan="7" class="p-0">
                        <div class="p-3 bg-light border-top border-bottom">

                            {{-- Documents Table --}}
                            <h6 class="mb-2">
                                <i class="bi bi-file-earmark-text"></i> Documents
                            </h6>

                            @if(isset($documents[$booking->BookingNo]) && $documents[$booking->BookingNo]->count() > 0)
                                <table class="table table-sm table-bordered mb-4 bg-white">
                                    <thead class="table-secondary">
                                        <tr>
                                            <th>#</th>
                                            <th>Document Name</th>
                                            <th>File Type</th>
                                            <th>Status</th>
                                            <th>Description</th>
                                            <th>Received On</th>
                                            <th>File</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($documents[$booking->BookingNo] as $i => $doc)
                                            @php
                                                $docBadge = match(strtolower($doc->Status ?? '')) {
                                                    'sent', 'success', 'completed' => 'success',
                                                    'pending'                      => 'warning text-dark',
                                                    'failed', 'error'              => 'danger',
                                                    default                        => 'secondary',
                                                };
                                            @endphp
                                            <tr>
                                                <td>{{ $i + 1 }}</td>
                                                <td>{{ $doc->Filename ?? '—' }}</td>
                                                <td>
                                                    @if($doc->FileType)
                                                        <span class="badge bg-secondary">{{ $doc->FileType }}</span>
                                                    @else
                                                        —
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-{{ $docBadge }}">
                                                        {{ $doc->Status ?? '—' }}
                                                    </span>
                                                </td>
                                                <td class="small text-muted">{{ $doc->Description ?? '—' }}</td>
                                                <td>
                                                    {{ $doc->ReceivedOn
                                                        ? \Carbon\Carbon::parse($doc->ReceivedOn)->format('Y-m-d H:i')
                                                        : '—' }}
                                                </td>
                                                <td>
                                                    @if($doc->AzurePath)
                                                        <a href="{{ $doc->AzurePath }}" target="_blank" class="btn btn-xs btn-outline-secondary btn-sm">
                                                            <i class="bi bi-download"></i> View
                                                        </a>
                                                    @else
                                                        <span class="text-muted small">N/A</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <p class="text-muted small mb-4">No documents found for this booking.</p>
                            @endif

                            {{-- Milestones Table --}}
                            <h6 class="mb-2">
                                <i class="bi bi-flag"></i> Milestones
                            </h6>

                            @if(isset($milestones[$booking->BookingNo]) && $milestones[$booking->BookingNo]->count() > 0)
                                <table class="table table-sm table-bordered mb-0 bg-white">
                                    <thead class="table-secondary">
                                        <tr>
                                            <th>#</th>
                                            <th>Event / Status</th>
                                            <th>Timestamp</th>
                                            <th>Location</th>
                                            <th>Remarks</th>
                                            <th>Sent On</th>
                                            <th>Row Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($milestones[$booking->BookingNo] as $i => $milestone)
                                            @php
                                                $p = $milestone->parsed;
                                                $eventCode = $p['eventCode'] ?? $p['status'] ?? '—';
                                                $msBadge = match(strtolower($eventCode)) {
                                                    'delivered', 'completed'                     => 'success',
                                                    'in_customs', 'out_for_delivery', 'in_transit',
                                                    'arrived'                                    => 'info text-dark',
                                                    'failed', 'returned', 'exception'            => 'danger',
                                                    'pending', 'booked'                          => 'warning text-dark',
                                                    default                                      => 'secondary',
                                                };
                                            @endphp
                                            <tr>
                                                <td>{{ $i + 1 }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $msBadge }}">{{ $eventCode }}</span>
                                                </td>
                                                <td>
                                                    {{ isset($p['timestamp'])
                                                        ? \Carbon\Carbon::parse($p['timestamp'])->format('Y-m-d H:i')
                                                        : '—' }}
                                                </td>
                                                <td>{{ ($p['location'] ?? '') ?: '—' }}</td>
                                                <td>{{ ($p['remarks'] ?? '') ?: '—' }}</td>
                                                <td>
                                                    {{ $milestone->ProcessedOn
                                                        ? \Carbon\Carbon::parse($milestone->ProcessedOn)->format('Y-m-d H:i')
                                                        : '—' }}
                                                </td>
                                                <td>
                                                    <span class="badge bg-{{ strtolower($milestone->Status) === 'sent' ? 'success' : 'secondary' }}">
                                                        {{ $milestone->Status }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <p class="text-muted small mb-0">No milestones have been sent for this booking.</p>
                            @endif

                        </div>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">No bookings found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-between align-items-center mt-3">
        <small class="text-muted">
            Showing {{ $bookings->firstItem() }}–{{ $bookings->lastItem() }} of {{ $bookings->total() }} bookings
        </small>
        {{ $bookings->links() }}
    </div>
</div>

<script>
function toggleDetails(bookingNo) {
    const row = document.getElementById('details-' + bookingNo);
    if (row) {
        row.classList.toggle('d-none');
        const btn = event.currentTarget;
        const icon = btn.querySelector('i');
        if (icon) {
            icon.classList.toggle('bi-chevron-down');
            icon.classList.toggle('bi-chevron-up');
        }
    }
}
</script>
@endsection
