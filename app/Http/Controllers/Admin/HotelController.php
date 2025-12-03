<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hotel;
use App\Models\Location;

class HotelController extends Controller {
    public function index(){
        $hotels = Hotel::with('location')->paginate(15);
        return view('admin.hotels.index', compact('hotels'));
    }

    public function create(){
        $locations = Location::all();
        return view('admin.hotels.create', compact('locations'));
    }

    public function store(Request $r){
        $data = $r->validate([
            'name'=>'required|string',
            'location_id'=>'required|exists:locations,id',
            'star_rating'=>'nullable|integer',
            'description'=>'nullable|string'
        ]);
        Hotel::create($data);
        return redirect()->route('admin.hotels.index')->with('success','Hotel created');
    }

    public function edit(Hotel $hotel){
        $locations = Location::all();
        return view('admin.hotels.edit', compact('hotel','locations'));
    }

    public function update(Request $r, Hotel $hotel){
        $data = $r->validate([
            'name'=>'required|string',
            'location_id'=>'required|exists:locations,id',
            'star_rating'=>'nullable|integer',
            'description'=>'nullable|string'
        ]);
        $hotel->update($data);
        return redirect()->route('admin.hotels.index')->with('success','Updated');
    }

    public function destroy(Hotel $hotel){
        $hotel->delete();
        return back()->with('success','Deleted');
    }
}
