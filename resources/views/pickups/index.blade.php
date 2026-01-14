@extends('layouts.app')

@section('title', 'Pickup Requests')

@section('content')
<style>
    body {
        background-color: #f4f6f9;
        font-family: 'Inter', sans-serif;
    }
    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }
    .card-header {
        background: linear-gradient(135deg, #6b7280, #4b5563);
        color: white;
        border-radius: 12px 12px 0 0;
        padding: 1.5rem;
    }
    .btn-primary {
        background-color: #2563eb;
        border: none;
        border-radius: 8px;
        padding: 0.75rem 1.5rem;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }
    .btn-primary:hover {
        background-color: #1d4ed8;
        transform: translateY(-2px);
    }
    .table {
        margin-bottom: 0;
        background-color: white;
    }
    .table th {
        background-color: #e5e7eb;
        color: #374151;
        font-weight: 600;
    }
    .table td {
        vertical-align: middle;
    }
    .table tr:hover {
        background-color: #f9fafb;
    }
    .alert {
        border-radius: 8px;
        margin-bottom: 1.5rem;
    }
</style>
<div class="container py-4">
    <div class="card">
        <div class="card-header">
            <h1 class="h3 mb-0">Pickup Requests</h1>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="mb-4">
                <a href="{{ route('pickups.create.step1') }}" class="btn btn-primary">Request Pickup</a>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Client Code</th>
                            <th>Name</th>
                            <th>Address</th>
                            <th>Product Type</th>
                            <th>Weight (kg)</th>
                            <th>Pickup Date</th>
                            <th>Pickup Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (isset($pickups) && $pickups->isNotEmpty())
                            @foreach ($pickups as $pickup)
                                <tr>
                                    <td>{{ $pickup->client_code }}</td>
                                    <td>{{ $pickup->name }}</td>
                                    <td>{{ $pickup->address }}</td>
                                    <td>{{ $pickup->product_type }}</td>
                                    <td>{{ $pickup->weight }}</td>
                                    <td>{{ $pickup->pickup_date }}</td>
                                    <td>{{ $pickup->pickup_time }}</td>
                                </tr>
                            @endforeach
                        @else
                            <!-- Placeholder data for testing -->
                            <tr>
                                <td>CLIENT123</td>
                                <td>John Doe</td>
                                <td>123 Main St, City</td>
                                <td>Electronics</td>
                                <td>5.5</td>
                                <td>2025-10-15</td>
                                <td>14:00</td>
                            </tr>
                            <tr>
                                <td>CLIENT456</td>
                                <td>Jane Smith</td>
                                <td>456 Elm St, City</td>
                                <td>Clothing</td>
                                <td>2.3</td>
                                <td>2025-10-16</td>
                                <td>09:30</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

