<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusSchedule extends Model
{
     use HasFactory;
    protected $fillable=['bus_id','departure_datetime','arrival_datetime','seats_total','seats_available','price'];
    public function bus(){ return $this->belongsTo(Bus::class); }
}
