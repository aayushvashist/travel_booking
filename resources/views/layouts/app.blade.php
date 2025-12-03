<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title', 'TravelBooking')</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-white bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="{{ route('frontend.home') }}">TravelBooking</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navBar" aria-controls="navBar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navBar">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a href="{{ route('hotels.index') }}" class="nav-link">Hotels</a></li>
        <li class="nav-item"><a href="#" class="nav-link">Flights</a></li>
        <li class="nav-item"><a href="#" class="nav-link">Buses</a></li>
        <li class="nav-item"><a href="#" class="nav-link">Cabs</a></li>
        <li class="nav-item"><a href="#" class="nav-link">Packages</a></li>

        @auth
          <li class="nav-item"><a class="nav-link" href="{{ route('bookings.my') }}">My Bookings</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">{{ auth()->user()->name }}</a>
            <div class="dropdown-menu dropdown-menu-end">
              <a class="dropdown-item" href="#">Profile</a>
              <form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item">Logout</button></form>
            </div>
          </li>
        @else
          <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
        @endauth
      </ul>
    </div>
  </div>
</nav>

<main class="py-4">
  @yield('content')
</main>

<footer class="bg-light py-3">
  <div class="container text-center">© {{ date('Y') }} TravelBooking</div>
</footer>
</body>
</html>
