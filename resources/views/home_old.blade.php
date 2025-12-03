@extends('layouts.app')

@section('title','TravelBooking - Home')

@section('content')
<section class="hero">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-7 text-white">
        <h1 class="display-5">Search hotels, buses & more</h1>
        <p class="lead">Find great deals and easy booking — hotels, buses and packages all at one place.</p>

        <form action="{{ route('hotels.index') }}" class="row g-2">
          <div class="col-md-5">
            <input name="city" class="form-control form-control-lg" placeholder="Enter city (e.g., Bengaluru)">
          </div>
          <div class="col-md-3">
            <input type="date" name="check_in" class="form-control form-control-lg">
          </div>
          <div class="col-md-3">
            <input type="date" name="check_out" class="form-control form-control-lg">
          </div>
          <div class="col-md-1">
            <button class="btn btn-dark btn-lg w-100">Search</button>
          </div>
        </form>
      </div>

      <div class="col-md-5 d-none d-md-block">
        <img src="https://images.unsplash.com/photo-1502920917128-1aa500764b4f?auto=format&fit=crop&w=800&q=60" class="img-fluid rounded" alt="travel">
      </div>
    </div>
  </div>
</section>

<div class="container my-5">
  <h3 class="section-title">Popular Cities</h3>
  <div class="row">
    @foreach($popularCities as $city)
      <div class="col-md-2 col-6 mb-3">
        <a href="{{ route('hotels.index', ['city' => $city->city]) }}" class="text-decoration-none text-dark">
          <div class="card">
            <div class="card-body text-center py-3">
              <strong>{{ $city->city }}</strong>
            </div>
          </div>
        </a>
      </div>
    @endforeach
  </div>

  <h3 class="section-title">Featured Hotels</h3>
  <div class="row">
    @foreach($featuredHotels as $hotel)
      <div class="col-md-4 mb-3">
        <div class="card">
          <img src="https://via.placeholder.com/800x300?text=Hotel" class="card-img-top" alt="hotel">
          <div class="card-body">
            <h5>{{ $hotel->name }} <small class="text-muted">({{ $hotel->location->city }})</small></h5>
            <p class="mb-1">{{ Str::limit($hotel->description, 90) }}</p>
            <a href="{{ route('hotels.show', $hotel) }}" class="btn btn-primary btn-sm">View & Book</a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>
@endsection
