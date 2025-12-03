@extends('layouts.app')
@section('title',$hotel->name)
@section('content')
<div class="row">
  <div class="col-md-8">
    <h2>{{ $hotel->name }}</h2>
    <p>{{ $hotel->description }}</p>
    <h4>Rooms</h4>
    @foreach($hotel->rooms as $room)
      <div class="card mb-2">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <strong>{{ $room->room_type }}</strong>
            <p class="mb-0">Price per night: ₹{{ $room->price_per_night }}</p>
            <p class="mb-0">Capacity: {{ $room->capacity }}</p>
          </div>
          <div>
            <a href="{{ route('bookings.create', $room->id) }}" class="btn btn-primary">Book</a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>
@endsection
