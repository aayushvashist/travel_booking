@extends('layouts.front')

@section('content')
<div class="hero-section text-white d-flex align-items-center"
     style="background: url('/images/travel-bg.jpg') center/cover; height: 420px;">
    <div class="container text-center">
        <h1 class="fw-bold" style="color:#1e293b;">Plan Your Perfect Trip</h1>
        <p style="color:#475569;">Hotels • Flights • Buses • Cabs — Book everything in one place</p>


        <form action="{{ route('search.hotels') }}" method="GET" class="row bg-white p-3 rounded shadow mx-auto"
              style="max-width: 900px;">
            <div class="col-md-4">
                <select name="city" class="form-control">
                    @foreach($popularCities as $location)
                        <option value="{{ $location->city }}">{{ $location->city }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <input type="date" name="check_in" class="form-control">
            </div>
            <div class="col-md-3">
                <input type="date" name="check_out" class="form-control">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Search</button>
            </div>
        </form>
    </div>
</div>

<div class="container mt-5">
    <h3 class="fw-bold mb-3">Popular Cities</h3>
    <div class="d-flex flex-wrap gap-3">
        @foreach(['New Delhi','Mumbai','Bengaluru','Chennai','Hyderabad','Kolkata'] as $city)
            <a href="{{ url('/search?city=' . $city) }}" class="city-card shadow-sm p-3 rounded">
                {{ $city }}
            </a>
        @endforeach
    </div>

    <h3 class="fw-bold mt-5 mb-3">Featured Hotels</h3>
    <div class="row">
        @foreach($hotels as $hotel)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <img src="{{ $hotel->image }}" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title">{{ $hotel->name }}</h5>
                        <p>{{ $hotel->city }}</p>
                        <a href="{{ route('hotel.details', $hotel->id) }}" class="btn btn-primary w-100">View & Book</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
