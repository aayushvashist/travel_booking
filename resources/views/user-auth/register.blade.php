@extends('frontend.layouts.app')
@section('content')

<div class="container mt-4 mb-4">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white text-center">
                    <h5 class="mb-0">Create an Account</h5>
                </div>
                <div class="card-body">

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('user.register.post') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label>Full Name</label>
                            <input type="text" name="name" required class="form-control" placeholder="Enter full name">
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" required class="form-control" placeholder="Enter email">
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" required class="form-control" placeholder="Create password">
                        </div>

                        <div class="mb-3">
                            <label>Confirm Password</label>
                            <input type="password" name="password_confirmation" required class="form-control" placeholder="Confirm password">
                        </div>

                        <button class="btn btn-success w-100">Register</button>

                    </form>

                    <p class="text-center mt-3">
                        Already have an account?
                        <a href="{{ route('user.login') }}">Login</a>
                    </p>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
