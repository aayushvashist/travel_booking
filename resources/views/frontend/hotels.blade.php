@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h3 class="fw-bold mb-3">Available Hotels</h3>

    <form method="GET" action="{{ route('hotels') }}" class="row mb-4 g-2">
        <div class="col-md-4">
            <input type="text" name="city" class="form-control" placeholder="Search by City" value="{{ request('city') }}">
        </div>
        <div class="col-md-3">
            <select name="property_type" class="form-control">
                <option value="">Property Type</option>
                <option value="Hotel">Hotel</option>
                <option value="Resort">Resort</option>
                <option value="Villa">Villa</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="rating" class="form-control">
                <option value="">Minimum Rating</option>
                <option value="3">3★ & above</option>
                <option value="4">4★ & above</option>
                <option value="5">5★ only</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Search</button>
        </div>
    </form>

    <div class="row">
        @foreach($hotels as $hotel)
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <img src="{{ asset('uploads/hotels/'.$hotel->featured_image) }}" class="card-img-top" alt="">
                <div class="card-body">
                    <h5 class="fw-bold">{{ $hotel->name }}</h5>
                    <span class="badge bg-warning text-dark">{{ $hotel->rating }} ★</span>
                    <p class="text-muted mb-1">{{ $hotel->location->name }}</p>
                    <p class="fw-bold">₹{{ number_format($hotel->price) }} / night</p>

                    <a href="{{ route('hotel.detail', $hotel->slug) }}" class="btn btn-success w-100">
                        View Details
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-3">
        {{ $hotels->links() }}
    </div>

</div>
@endsection
