@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="fw-bold">{{ $hotel->name }}</h2>
    <span class="badge bg-warning text-dark">{{ $hotel->rating }} ★</span>

    <p class="text-muted">{{ $hotel->location->name }}</p>

    <img src="{{ asset('uploads/hotels/'.$hotel->featured_image) }}" class="img-fluid rounded mb-3">

    <h4 class="fw-bold text-success">₹{{ number_format($hotel->price) }} / night</h4>

    <div class="mt-3">
        <h5>Description</h5>
        <p>{{ $hotel->description }}</p>
    </div>

    <a href="#" class="btn btn-primary btn-lg w-100 mt-4">Book Now</a>
</div>
@endsection
