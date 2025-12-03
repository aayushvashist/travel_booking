<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomInventory extends Model
{
    use HasFactory;
    protected $table='rooms_inventory';
    protected $fillable=['hotel_room_id','date','available_count','price_override'];
    public function room(){ return $this->belongsTo(HotelRoom::class,'hotel_room_id'); }
}
