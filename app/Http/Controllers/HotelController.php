<?php

namespace App\Http\Controllers;
use App\Models\Hotel;
use App\Models\Location;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function index(Request $request) {
        $city = $request->query('city');
        $query = Hotel::with('location','rooms');

        if($city){
            $query->whereHas('location', function($q) use($city){
                $q->where('city','like',"%{$city}%");
            });
        }
        $hotels = $query->paginate(10);
        $locations = Location::orderBy('city')->get();
        return view('hotels.index', compact('hotels','locations','city'));
    }

    public function show($id)
    {
        $hotel = Hotel::with('location')->findOrFail($id);
        return view('frontend.hotel-details', compact('hotel'));
    }
    public function book($id)
    {
        $hotel = Hotel::findOrFail($id);
        return view('frontend.booking', compact('hotel'));
    }


}
