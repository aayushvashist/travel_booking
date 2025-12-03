@extends('frontend.layouts.master')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Book Package</h2>

    <div class="card">
        <div class="card-body">
            <h4>{{ $package->title }}</h4>
            <p>{{ $package->short_description }}</p>
            <h5 class="text-success">Price: ₹{{ $package->price }}</h5>
        </div>
    </div>

    <form action="{{ route('bookings.store') }}" method="POST" class="mt-4">
        @csrf

        <input type="hidden" name="package_id" value="{{ $package->id }}">

        <div class="mb-3">
            <label class="form-label">Your Name</label>
            <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Travel Date</label>
            <input type="date" class="form-control" name="travel_date" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Number of Travelers</label>
            <input type="number" class="form-control" name="num_travelers" min="1" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Special Request (Optional)</label>
            <textarea class="form-control" name="special_request" rows="3"></textarea>
        </div>

        <button class="btn btn-primary btn-lg w-100">Confirm Booking</button>
    </form>
</div>
@endsection
