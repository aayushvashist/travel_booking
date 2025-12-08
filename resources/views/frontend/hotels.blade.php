@extends('layouts.app')

@section('content')
<style>
    .hotel-card:hover {
        transform: scale(1.01);
        transition: 0.2s ease-in-out;
    }
    .hotel-img {
        height: 240px;
        object-fit: cover;
        border-radius: 8px;
    }
    .filter-box {
        background: #f1f7ff;
        border-radius: 8px;
        padding: 18px;
        border-left: 4px solid #0d6efd;
    }
</style>

<div class="container mt-5">

    <!-- Title Section -->
    <h2 class="fw-bold mb-3 text-primary">Find Your Perfect Stay</h2>
    <p class="text-muted" style="font-size: 15px;">Compare properties, prices & reviews before booking</p>

    <!-- Filter Search Box -->
    <form method="GET" action="{{ route('hotels') }}" class="row g-3 filter-box mb-4">
        <div class="col-md-4">
            <label class="form-label fw-bold">City</label>
            <input type="text" name="city" class="form-control"
                   placeholder="Enter City Name"
                   value="{{ request('city') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label fw-bold">Property Type</label>
            <select name="property_type" class="form-control">
                <option value="">Any</option>
                <option value="Hotel">Hotel</option>
                <option value="Resort">Resort</option>
                <option value="Villa">Villa</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-bold">Minimum Rating</label>
            <select name="rating" class="form-control">
                <option value="">Any</option>
                <option value="3">3★ & above</option>
                <option value="4">4★ & above</option>
                <option value="5">5★ only</option>
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button class="btn btn-primary w-100 fw-bold">🔍 Search</button>
        </div>
    </form>

    <!-- Hotels Result Count -->
    <div class="mb-3">
        <span class="fw-bold text-secondary">
            Showing {{ $hotels->count() }} properties
        </span>
    </div>

    <!-- Hotels List -->
    <div class="row">
        @foreach($hotels as $hotel)
        <div class="col-md-6 mb-4">
            <div class="card hotel-card shadow-sm p-2 rounded">
                <div class="row">
                    <!-- Hotel Image -->
                    <div class="col-md-5">
                        <img src="{{ asset('uploads/hotels/'.$hotel->featured_image) }}"
                             class="hotel-img w-100">
                    </div>

                    <!-- Details -->
                    <div class="col-md-7 d-flex flex-column">
                        <h5 class="fw-bold mt-2">{{ $hotel->name }}</h5>

                        <div class="mb-1">
                            <span class="badge bg-warning text-dark">{{ $hotel->rating }} ★</span>
                            <span class="text-muted ms-1">{{ $hotel->location->name }}</span>
                        </div>

                        <p class="small text-muted">
                            {{ Str::limit($hotel->description, 85) }}
                        </p>

                        <div class="mt-auto">
                            <p class="fw-bold text-success fs-5 mb-2">
                                ₹{{ number_format($hotel->price) }}
                                <span class="text-muted fs-6"> / night</span>
                            </p>

                            <a href="{{ route('hotel.detail', $hotel->slug) }}"
                               class="btn btn-primary w-100 fw-bold">
                                View Availability →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-4 d-flex justify-content-center">
        {{ $hotels->links() }}
    </div>

</div>
@endsection
