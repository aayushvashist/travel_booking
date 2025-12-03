<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    use HasFactory;
    protected $fillable=['operator_name','bus_type','source_location_id','dest_location_id'];
    public function source(){ return $this->belongsTo(Location::class,'source_location_id'); }
    public function dest(){ return $this->belongsTo(Location::class,'dest_location_id'); }
    public function schedules(){ return $this->hasMany(BusSchedule::class); }
}
