@extends('admin.layouts.app')
@section('title','Edit Hotel')
@section('content')
<h3>Edit Hotel</h3>
<form method="POST" action="{{ route('admin.hotels.update', $hotel) }}">
  @csrf @method('PUT')
  <div class="mb-3"><label>Name</label><input name="name" class="form-control" value="{{ $hotel->name }}" required></div>
  <div class="mb-3"><label>Location</label>
    <select name="location_id" class="form-control">
      @foreach($locations as $loc)
        <option value="{{ $loc->id }}" {{ $hotel->location_id==$loc->id ? 'selected':'' }}>{{ $loc->city }}</option>
      @endforeach
    </select>
  </div>
  <div class="mb-3"><label>Star Rating</label><input name="star_rating" class="form-control" value="{{ $hotel->star_rating }}"></div>
  <div class="mb-3"><label>Description</label><textarea name="description" class="form-control">{{ $hotel->description }}</textarea></div>
  <button class="btn btn-success">Save</button>
</form>
@endsection
