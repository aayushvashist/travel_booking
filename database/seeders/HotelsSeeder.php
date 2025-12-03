<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Hotel;
use App\Models\HotelRoom;
use App\Models\Location;

class HotelsSeeder extends Seeder {
    public function run(){
        $loc = Location::inRandomOrder()->first();
        $hotel = Hotel::create([
            'name'=>'Hotel Demo '.$loc->city,
            'description'=>'Comfortable stay in '.$loc->city,
            'location_id'=>$loc->id,
            'star_rating'=>4,
            'address'=>'Demo address'
        ]);
        HotelRoom::create([
            'hotel_id'=>$hotel->id,
            'room_type'=>'Deluxe',
            'price_per_night'=>2500,
            'total_rooms'=>10,
            'capacity'=>2
        ]);
        HotelRoom::create([
            'hotel_id'=>$hotel->id,
            'room_type'=>'Suite',
            'price_per_night'=>4500,
            'total_rooms'=>5,
            'capacity'=>3
        ]);
    }
}
