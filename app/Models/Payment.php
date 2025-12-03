<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
    protected $fillable=['user_id','amount','method','status','transaction_reference','meta'];
    protected $casts=['meta'=>'array'];
    public function user(){ return $this->belongsTo(\App\Models\User::class); }
}
