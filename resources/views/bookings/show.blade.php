@extends('layouts.app')
@section('title','Booking #'.$booking->id)
@section('content')
<h3>Booking #{{ $booking->id }}</h3>
<p><strong>Type:</strong> {{ $booking->booking_type }}</p>
<p><strong>Amount:</strong> ₹{{ $booking->total_amount }}</p>
<p><strong>Status:</strong> {{ $booking->status }}</p>
@if($booking->booking_type=='hotel')
  @php
    $room = \App\Models\HotelRoom::find($booking->item_id);
  @endphp
  <p><strong>Hotel:</strong> {{ $room->hotel->name ?? '' }}</p>
  <p><strong>Check In:</strong> {{ $booking->check_in }}</p>
  <p><strong>Check Out:</strong> {{ $booking->check_out }}</p>
@endif
@endsection
