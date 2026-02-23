<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cart extends Model
{
    use SoftDeletes;

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function carts_products(){
        return $this->hasMany(Cart_Product::class);
    }
    
    public function order(){
        return $this->hasOne(Order::class);
    }
}
