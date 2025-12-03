@extends('admin.layouts.app')
@section('title','Create Hotel')
@section('content')
<h3>Create Hotel</h3>
<form method="POST" action="{{ route('admin.hotels.store') }}">
  @csrf
  <div class="mb-3">
    <label>Name</label>
    <input name="name" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Location</label>
    <select name="location_id" class="form-control">
      @foreach($locations as $loc)
        <option value="{{ $loc->id }}">{{ $loc->city }}</option>
      @endforeach
    </select>
  </div>
  <div class="mb-3">
    <label>Star Rating</label><input name="star_rating" class="form-control">
  </div>
  <div class="mb-3">
    <label>Description</label><textarea name="description" class="form-control"></textarea>
  </div>
  <button class="btn btn-success">Create</button>
</form>
@endsection
