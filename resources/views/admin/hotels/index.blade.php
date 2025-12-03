@extends('admin.layouts.app')
@section('title','Hotels')
@section('content')
<div class="d-flex justify-content-between mb-3">
  <h3>Hotels</h3>
  <a href="{{ route('admin.hotels.create') }}" class="btn btn-primary">Add Hotel</a>
</div>
<table class="table table-striped">
  <thead><tr><th>ID</th><th>Name</th><th>Location</th><th>Actions</th></tr></thead>
  <tbody>
    @foreach($hotels as $h)
      <tr>
        <td>{{ $h->id }}</td>
        <td>{{ $h->name }}</td>
        <td>{{ $h->location->city ?? '-'}}</td>
        <td>
          <a href="{{ route('admin.hotels.edit', $h) }}" class="btn btn-sm btn-secondary">Edit</a>
          <form method="POST" action="{{ route('admin.hotels.destroy', $h) }}" style="display:inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

{{ $hotels->links() }}
@endsection
