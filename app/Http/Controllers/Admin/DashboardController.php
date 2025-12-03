<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\User;

class DashboardController extends Controller {
    public function index(){
        $totalBookings = Booking::count();
        $totalHotels = Hotel::count();
        $totalUsers = User::count();
        $recentBookings = Booking::latest()->limit(6)->get();
        return view('admin.dashboard', compact('totalBookings','totalHotels','totalUsers','recentBookings'));
    }
}
