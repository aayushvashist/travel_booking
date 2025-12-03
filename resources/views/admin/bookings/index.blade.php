@extends('admin.layouts.app')
@section('title','Bookings')
@section('content')
<h3>Bookings</h3>
<table class="table">
<thead><tr><th>#</th><th>User</th><th>Type</th><th>Amount</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
  @foreach($bookings as $b)
    <tr>
      <td>#{{ $b->id }}</td>
      <td>{{ $b->user->name ?? '—' }}</td>
      <td>{{ $b->booking_type }}</td>
      <td>₹{{ $b->total_amount }}</td>
      <td>{{ $b->status }}</td>
      <td><a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-sm btn-primary">View</a></td>
    </tr>
  @endforeach
</tbody>
</table>

{{ $bookings->links() }}
@endsection
