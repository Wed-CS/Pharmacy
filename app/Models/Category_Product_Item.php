<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category_Product_Item extends Model
{
    use SoftDeletes;

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function product_item(){
        return $this->belongsTo(Product_Item::class);
    }
}
