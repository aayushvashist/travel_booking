<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;
    protected $fillable = ['name','description','location_id','star_rating','address','amenities','images'];
    protected $casts = [
        'amenities' => 'array',
        'images' => 'array',
    ];
    public function location(){ return $this->belongsTo(Location::class); }
    public function rooms(){ return $this->hasMany(HotelRoom::class); }
}
