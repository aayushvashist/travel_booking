@extends('layouts.app')
@section('title','Book Room')
@section('content')
<h3>Book: {{ $room->hotel->name }} - {{ $room->room_type }}</h3>
<form method="POST" action="{{ route('bookings.store') }}">
  @csrf
  <input type="hidden" name="room_id" value="{{ $room->id }}">
  <div class="mb-3">
    <label>Check In</label>
    <input type="date" name="check_in" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Check Out</label>
    <input type="date" name="check_out" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Guests</label>
    <input type="number" name="guests" class="form-control" value="1" min="1" required>
  </div>
  <button class="btn btn-success">Pay (Mock) & Confirm</button>
</form>
@endsection
