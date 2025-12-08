<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Travel Booking</title>
  <link rel="stylesheet" href="{{ mix('css/app.css') }}">
  <script src="{{ mix('js/app.js') }}" defer></script>
</head>
<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a href="{{ url('/') }}" class="nav-link">View Website</a>
            </li>
            <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST">@csrf
                    <button class="btn btn-danger btn-sm ml-2">Logout</button>
                </form>
            </li>
        </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a class="brand-link">
            <span class="brand-text font-weight-light">Travel Admin</span>
        </a>

        <div class="sidebar">
            <nav>
                <ul class="nav nav-pills nav-sidebar flex-column">
                    <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a></li>
                    <li class="nav-item"><a href="{{ route('admin.locations.index') }}" class="nav-link">Locations</a></li>
                    <li class="nav-item"><a href="{{ route('admin.hotels.index') }}" class="nav-link">Hotels</a></li>
                    <li class="nav-item"><a href="{{ route('admin.rooms.index') }}" class="nav-link">Rooms</a></li>
                    <li class="nav-item"><a href="{{ route('admin.packages.index') }}" class="nav-link">Packages</a></li>
                    <li class="nav-item"><a href="{{ route('admin.bookings.index') }}" class="nav-link">Bookings</a></li>
                    <li class="nav-item"><a href="{{ route('admin.payments.index') }}" class="nav-link">Payments</a></li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content -->
    <div class="content-wrapper p-4">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="main-footer text-center">
        © 2025 TravelBooking
    </footer>

</div>

</body>
</html>
