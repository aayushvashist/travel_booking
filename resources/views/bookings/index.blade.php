@extends('layouts.app')

@section('content')
<div class="container mt-4">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <h2 class="mb-3">Universal Booking System</h2>

    <form action="{{ route('booking.store') }}" method="POST">
        @csrf

        {{-- Booking Type --}}
        <div class="mb-3">
            <label class="form-label">Booking Type</label>
            <select class="form-control" id="booking_type" name="booking_type" required>
                <option value="">Select</option>
                <option value="bus">Bus</option>
                <option value="flight">Flight</option>
                <option value="hotel">Hotel</option>
                <option value="cab">Cab</option>
            </select>
        </div>

        {{-- Dynamic Fields --}}
        <div id="dynamicFields"></div>

        {{-- Passengers --}}
        <div class="mb-3">
            <label class="form-label">Passengers Details (JSON)</label>
            <textarea class="form-control" name="passengers" required placeholder='Example: [{"name": "John", "age": 28}]'></textarea>
        </div>

        {{-- Total Amount --}}
        <div class="mb-3">
            <label class="form-label">Total Amount</label>
            <input type="number" class="form-control" name="total_amount" required>
        </div>

        <button class="btn btn-primary mt-2" type="submit">Book Now</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('booking_type').addEventListener('change', function() {
    const type = this.value;
    let html = '';

    if(type === 'hotel') {
        html = `
            <div class="mb-3">
                <label>Hotel Room (Item ID)</label>
                <input type="number" class="form-control" name="item_id">
            </div>
            <div class="mb-3">
                <label>Check In</label>
                <input type="date" class="form-control" name="check_in">
            </div>
            <div class="mb-3">
                <label>Check Out</label>
                <input type="date" class="form-control" name="check_out">
            </div>
        `;
    }

    if(type === 'flight' || type === 'bus' || type === 'cab') {
        html = `
            <div class="mb-3">
                <label>Schedule ID / Trip ID (Item ID)</label>
                <input type="number" class="form-control" name="item_id">
            </div>
        `;
    }

    document.getElementById('dynamicFields').innerHTML = html;
});
</script>
@endsection
