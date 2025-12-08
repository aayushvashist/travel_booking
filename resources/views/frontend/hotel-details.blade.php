@extends('layouts.app')

@section('content')
<style>
    .hotel-main-img {
        height: 360px;
        object-fit: cover;
        border-radius: 10px;
    }
    .thumb-img {
        height: 160px;
        object-fit: cover;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.3s;
    }
    .thumb-img:hover {
        transform: scale(1.03);
    }
    .rating-box {
        background: #003580;
        color: white;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 4px;
    }
    .amenity-item {
        background: #eef6ff;
        display: inline-block;
        padding: 6px 14px;
        border-radius: 8px;
        margin: 4px;
        font-size: 14px;
    }
</style>

<div class="container mt-5">

    <!-- Hotel Name & Rating -->
    <h2 class="fw-bold text-primary">{{ $hotel->name }}</h2>
    <p class="text-muted fs-6 mb-1">
        📍 {{ $hotel->location->name }}
    </p>
    <span class="rating-box">{{ $hotel->rating }} ★</span>

    <!-- Main Image -->
    <div class="mt-4 mb-4">
        <img src="{{ asset('uploads/hotels/'.$hotel->featured_image) }}" class="hotel-main-img w-100">
    </div>

    <!-- Price -->
    <div class="mb-3">
        <h3 class="fw-bold text-success">
            ₹{{ number_format($hotel->price) }}
            <span class="text-muted fs-6"> / night</span>
        </h3>
    </div>

    <!-- Description -->
    <div class="mt-4">
        <h4 class="fw-bold mb-2">🏨 About this property</h4>
        <p style="font-size: 15px; line-height: 1.6;">
            {{ $hotel->description }}
        </p>
    </div>

    <!-- Amenities (if available in DB later) -->
    @if(isset($hotel->amenities) && is_array(json_decode($hotel->amenities)))
        <div class="mt-4">
            <h5 class="fw-bold">✨ Amenities</h5>
            @foreach(json_decode($hotel->amenities) as $a)
                <span class="amenity-item">{{ $a }}</span>
            @endforeach
        </div>
    @endif

    <!-- Booking CTA -->
    <div class="sticky-bottom mt-5">
        @auth
    <a href="{{ route('hotel.book', $hotel->id) }}" class="btn btn-primary btn-lg w-100 mt-4">Book Now</a>
@else
    <a href="{{ route('login') }}" class="btn btn-primary btn-lg w-100 mt-4">Login to Book</a>
@endauth
    </div>

</div>
@endsection
