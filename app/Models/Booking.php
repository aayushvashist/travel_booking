<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'booking_type',
        'item_id',
        'check_in',
        'check_out',
        'passengers',
        'total_amount',
        'status',
        'payment_id'
    ];
}