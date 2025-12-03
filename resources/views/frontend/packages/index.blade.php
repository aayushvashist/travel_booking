@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2>Available Packages</h2>
    <div class="row">
        @foreach($packages as $package)
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5>{{ $package->title }}</h5>
                        <p>{{ $package->short_description }}</p>
                        <p><strong>Price:</strong> {{ $package->formatted_price }}</p>
                        <a href="#" class="btn btn-primary">Book Now</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
