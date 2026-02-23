<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product_Item extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'price',
        'stock_quantity',
    ];

    public function categories_product_items(){
        return $this->hasMany(Category_Product_Item::class);
    }

    public function carts_products(){
        return $this->hasMany(Cart_Product::class);
    }

    public function product(){
        return $this->belongsTo(Product ::class);
    }
}
