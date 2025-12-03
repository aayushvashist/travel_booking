<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
     use HasFactory;
    protected $fillable = ['city','state','country','slug','lat','lng'];

    public function hotels(){ return $this->hasMany(Hotel::class); }
}
