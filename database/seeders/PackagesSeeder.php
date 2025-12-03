<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Package;


class PackagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Package::create([
            'title' => 'Weekend in Goa',
            'slug' => 'weekend-in-goa',
            'short_description' => '2 nights beach stay with breakfast',
            'price' => 7999,
            'duration_days' => 2,
            'image' => null,
        ]);

        Package::create([
            'title' => 'Himachal Hill Trip',
            'slug' => 'himachal-hill-trip',
            'short_description' => '5 nights mountain stay and sightseeing',
            'price' => 19999,
            'duration_days' => 5,
            'image' => null,
        ]);
    }
}
