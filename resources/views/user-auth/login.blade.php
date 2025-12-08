@extends('frontend.layouts.app')  {{-- Use your frontend layout --}}
@section('content')

<div class="container mt-4 mb-4">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white text-center">
                    <h5 class="mb-0">Login to Continue</h5>
                </div>
                <div class="card-body">

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('user.login.post') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" required class="form-control" placeholder="Enter email">
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" required class="form-control" placeholder="Password">
                        </div>

                        <button class="btn btn-primary w-100">Login</button>

                    </form>

                    <p class="text-center mt-3">
                        Don't have an account?
                        <a href="{{ route('user.register') }}">Register</a>
                    </p>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
