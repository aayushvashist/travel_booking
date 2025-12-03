<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Travel Booking</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f7f8fc; font-family: 'Poppins', sans-serif; }
        nav { background: white; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        footer { background: #001f3f; color: #fff; padding: 30px 0; margin-top: 40px;}
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('frontend.home') }}">TravelBooking</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a href="#" class="nav-link">Hotels</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Flights</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Buses</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Cabs</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Packages</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Login</a></li>
            </ul>
        </div>
    </div>
</nav>

{{-- PAGE CONTENT --}}
<main class="py-4">
    @yield('content')
</main>

{{-- FOOTER --}}
<footer>
    <div class="container text-center">
        <p class="mb-0">© 2025 Travel Booking. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
