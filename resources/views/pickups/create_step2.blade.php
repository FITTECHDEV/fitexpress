
@extends('layouts.app')

@section('title', 'Request Pickup - Step 2')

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
    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #d1d5db;
        padding: 0.75rem;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }
    .form-control:focus, .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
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
    .btn-secondary {
        border-radius: 8px;
        padding: 0.75rem 1.5rem;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }
    .btn-secondary:hover {
        transform: translateY(-2px);
    }
    .alert {
        border-radius: 8px;
        margin-bottom: 1.5rem;
    }
    .text-danger {
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
</style>
<div class="container py-4">
    <div class="card">
        <div class="card-header">
            <h1 class="h3 mb-0">Request Pickup - Step 2: Product Details</h1>
        </div>
        <div class="card-body">
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            <form action="{{ route('pickups.store.step2') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="product_type" class="form-label">Product Type</label>
                    <select name="product_type" id="product_type" class="form-select" required>
                        <option value="">Select Product Type</option>
                        <option value="Electronics" {{ old('product_type') == 'Electronics' ? 'selected' : '' }}>Electronics</option>
                        <option value="Clothing" {{ old('product_type') == 'Clothing' ? 'selected' : '' }}>Clothing</option>
                        <option value="Perishables" {{ old('product_type') == 'Perishables' ? 'selected' : '' }}>Perishables</option>
                        <option value="Other" {{ old('product_type') == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('product_type')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="weight" class="form-label">Weight (kg)</label>
                    <input type="number" name="weight" id="weight" class="form-control" step="0.1" min="0.1" value="{{ old('weight') }}" required>
                    @error('weight')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="pickup_date" class="form-label">Pickup Date</label>
                    <input type="date" name="pickup_date" id="pickup_date" class="form-control" value="{{ old('pickup_date') }}" required>
                    @error('pickup_date')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="pickup_time" class="form-label">Pickup Time</label>
                    <input type="time" name="pickup_time" id="pickup_time" class="form-control" value="{{ old('pickup_time') }}" required>
                    @error('pickup_time')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('pickups.create.step1') }}" class="btn btn-secondary">Back</a>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

