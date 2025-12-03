<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location;
use App\Models\Hotel;
use App\Models\BusSchedule;

class HomeController extends Controller
{
    public function index() {
        $popularCities = Location::limit(6)->get();
        $featuredHotels = Hotel::with('location')->limit(6)->get();
        // You can add featured offers, popular routes, etc.
                $hotels = Hotel::all();
        return view('frontend.home', compact('popularCities','featuredHotels','hotels'));
    }

    public function search(Request $request) {
    $city = $request->city;
    $check_in = $request->check_in;
    $check_out = $request->check_out;

    $results = Hotel::whereHas('location', function ($query) use ($city) {
        $query->where('city', 'LIKE', "%$city%");
    })->get();

    return view('frontend.search-results', compact('results', 'city', 'check_in', 'check_out'));
    }

    public function hotelDetails($id)
    {
        $hotel = Hotel::with('location')->findOrFail($id);
        return view('frontend.hotel-details', compact('hotel'));
    }


}
