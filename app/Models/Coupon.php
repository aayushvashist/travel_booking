<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;
    protected $fillable=['code','discount_type','amount','valid_from','valid_till','min_order_value','usage_limit','used_count'];
    protected $dates=['valid_from','valid_till'];
}
