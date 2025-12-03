<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Location;

class LocationsSeeder extends Seeder {
    public function run(){
        $cities = ['New Delhi','Mumbai','Bengaluru','Chennai','Hyderabad','Kolkata'];
        foreach($cities as $c){
            Location::create(['city'=>$c,'state'=>'','country'=>'India','slug'=>\Str::slug($c)]);
        }
    }
}
