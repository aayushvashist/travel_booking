@extends('layouts.app')

@section('content')
<style>
    .hotel-card:hover {
        transform: translateY(-4px);
        transition: 0.3s;
    }
</style>

<div class="container py-5">

    <h3 class="fw-bold mb-1">Hotels in "{{ $city }}"</h3>
    <p class="text-muted mb-4">{{ $check_in }} → {{ $check_out }} • {{ count($results) }} properties found</p>

    @if(count($results) > 0)
        @foreach($results as $hotel)
        <div class="card mb-4 border-0 shadow-sm hotel-card">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="{{ $hotel->images ? asset('storage/'.$hotel->images) : 'https://via.placeholder.com/600x380' }}"
                        class="img-fluid rounded-start"
                        style="height:100%;object-fit:cover;">
                </div>

                <div class="col-md-5 p-4">
                    <h4 class="fw-bold">{{ $hotel->name }}</h4>
                    <p class="text-muted mb-1"><i class="bi bi-geo-alt"></i> {{ $hotel->location->city ?? 'Unknown Location' }}</p>
                    <p class="small text-secondary mt-2">{{ Str::limit($hotel->description, 150) }}</p>

                    <span class="badge bg-primary rounded-pill mt-2">
                        ⭐ {{ $hotel->star_rating }} / 5 Rating
                    </span>
                </div>

                <div class="col-md-3 d-flex flex-column justify-content-center align-items-end p-4">
                    @if($hotel->rooms->min('price_per_night'))
                        <h5 class="fw-bold text-dark mb-3">
                            ₹{{ number_format($hotel->rooms->min('price_per_night')) }}
                            <span class="text-muted fs-6">/ night</span>
                        </h5>
                    @endif

                    <a href="{{ route('hotel.details', $hotel->id) }}" class="btn btn-primary px-4">
                        View Availability
                    </a>
                </div>
            </div>
        </div>
        @endforeach

    @else
        <div class="alert alert-warning mt-5">
            ❌ No hotels found in "{{ $city }}" for selected dates.
        </div>
    @endif

    <div class="text-center mt-4">
        <a href="{{ route('frontend.home') }}" class="btn btn-outline-dark">
            ⬅ Back to Home
        </a>
    </div>
</div>
@endsection
