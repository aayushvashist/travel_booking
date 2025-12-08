@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-7">
            <h2 class="fw-bold">{{ $hotel->name }}</h2>
            <p class="text-muted">{{ $hotel->location->name ?? $hotel->location->city ?? '' }}</p>

            <img src="{{ $hotel->featured_image ? asset('uploads/hotels/'.$hotel->featured_image) : 'https://via.placeholder.com/900x400' }}" class="img-fluid rounded mb-3">

            <h5 class="mt-3">About</h5>
            <p class="text-muted">{{ $hotel->description }}</p>
        </div>

        <div class="col-md-5">
            <div class="card shadow-sm p-4">
                <h5>Complete Booking</h5>
                <form method="POST" action="{{ route('bookings.store') }}">
                    @csrf

                    <input type="hidden" name="booking_type" value="hotel">
                    <input type="hidden" name="item_id" value="{{ $hotel->id }}">

                    <div class="mb-3">
                        <label class="form-label">Check-in</label>
                        <input type="date" name="check_in" value="{{ $defaultCheckIn ?? old('check_in') }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Check-out</label>
                        <input type="date" name="check_out" value="{{ $defaultCheckOut ?? old('check_out') }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Guests / Passengers (comma separated)</label>
                        <input name="passengers" value="{{ old('passengers', auth()->user()->name ?? '') }}" placeholder="e.g., John Doe, Jane Doe" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Total Amount (₹)</label>
                        <input type="number" name="total_amount" step="0.01" class="form-control" value="{{ old('total_amount', $hotel->price ?? 0) }}" required>
                    </div>

                    <button class="btn btn-primary w-100">Confirm Booking</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
