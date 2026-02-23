<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cart_Product extends Model
{
    use SoftDeletes;

    public function cart(){
        return $this->belongsTo(Cart::class);
    }

    public function product_item(){
        return $this->belongsTo(Product_Item::class);
    }
}