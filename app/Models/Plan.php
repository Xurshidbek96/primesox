<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;
    protected $guarded = [] ;

    public function coupons(){ return $this->hasMany(Coupon::class) ; }

    public function orders(){ return $this->hasMany(Order::class) ; }
}