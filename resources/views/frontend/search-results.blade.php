@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-3">Hotels in "{{ $city }}"</h2>
    <p class="text-muted">From {{ $check_in }} to {{ $check_out }}</p>

    @if(count($results) > 0)
        <div class="row">
            @foreach($results as $hotel)
                <div class="col-md-4 mb-4">
                    <div class="card shadow border-0 rounded">
                        <img src="{{ $hotel->images ? asset('storage/'.$hotel->images) : 'https://via.placeholder.com/400x250' }}"
                             class="card-img-top"
                             style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title">{{ $hotel->name }}</h5>
                            <p class="text-muted">{{ $hotel->location->city ?? 'Unknown Location' }}</p>
                            <p class="small text-muted">{{ Str::limit($hotel->description, 80) }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <span class="fw-bold">{{ $hotel->star_rating }} ⭐ Rating</span>
                                <a href="{{ route('hotel.details', $hotel->id) }}" class="btn btn-primary btn-sm">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    @else
        <div class="alert alert-warning mt-4">
            No hotels found in "{{ $city }}" for selected dates.
        </div>
    @endif

    <a href="{{ route('frontend.home') }}" class="btn btn-outline-secondary mt-3">
        ⬅ Back to Home
    </a>
</div>
@endsection
