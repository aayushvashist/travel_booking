@extends('admin.layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Hotels</h3>
        <a href="{{ route('admin.hotels.create') }}" class="btn btn-primary float-right">Add Hotel</a>
    </div>

    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead><tr><th>ID</th><th>Name</th><th>Location</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach ($hotels as $hotel)
                <tr>
                    <td>{{ $hotel->id }}</td>
                    <td>{{ $hotel->name }}</td>
                    <td>{{ $hotel->location->name }}</td>
                    <td>
                        <a href="{{ route('admin.hotels.edit', $hotel) }}" class="btn btn-sm btn-info">Edit</a>
                        <form action="{{ route('admin.hotels.destroy', $hotel) }}" method="POST" style="display:inline-block">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Delete hotel?')" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
