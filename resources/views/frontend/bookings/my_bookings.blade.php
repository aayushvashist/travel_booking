@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h3 class="fw-bold">My Bookings</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @forelse($bookings as $b)
    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <div class="fw-bold">{{ ucfirst($b->booking_type) }} Booking</div>
                @if($b->hotel)
                    <div class="text-muted">{{ $b->hotel->name }}</div>
                @endif
                <div class="small text-muted">Dates: {{ optional($b->check_in)->format('d M Y') ?? '-' }} — {{ optional($b->check_out)->format('d M Y') ?? '-' }}</div>
                <div class="small text-muted">Passengers: {{ is_array($b->passengers) ? implode(', ', ($b->passengers['names'] ?? $b->passengers)) : (json_encode($b->passengers) ?? '-') }}</div>
            </div>

            <div class="text-end">
                <div class="fw-bold">₹{{ number_format($b->total_amount,2) }}</div>
                <div class="small text-muted">Status: {{ ucfirst($b->status) }}</div>
            </div>
        </div>
    </div>
    @empty
        <div class="alert alert-info">You don't have any bookings yet.</div>
    @endforelse

    <div class="mt-3">
        {{ $bookings->links() }}
    </div>
</div>
@endsection
