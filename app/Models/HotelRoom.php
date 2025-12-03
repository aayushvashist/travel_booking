<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HotelRoom extends Model
{
      use HasFactory;
    protected $fillable = ['hotel_id','room_type','price_per_night','total_rooms','capacity','amenities'];
    protected $casts = ['amenities'=>'array'];
    public function hotel(){ return $this->belongsTo(Hotel::class); }
    public function inventory(){ return $this->hasMany(RoomInventory::class); }
}
