```blade
@extends('layouts.app')

@section('title', 'Request Pickup - Step 1')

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
            <h1 class="h3 mb-0">Request Pickup - Step 1: Client Details</h1>
        </div>
        <div class="card-body">
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            <form action="{{ route('pickups.store.step1') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="client_code" class="form-label">Client Code</label>
                    <input type="text" name="client_code" id="client_code" class="form-control" value="{{ old('client_code', Auth::user()->client_code ?? 'CLIENT123') }}" required>
                    @error('client_code')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', Auth::user()->name ?? 'John Doe') }}" required>
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <textarea name="address" id="address" class="form-control" rows="4" required>{{ old('address', Auth::user()->address ?? '123 Main St, City, Country') }}</textarea>
                    @error('address')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('pickups.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Next</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
```
