<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'icon',
        'alt_text',
    ];

    public function product_items(){
        return $this->hasMany(Product_Item::class);
    }

    public function company(){
        return $this->belongsTo(Company::class);
    }
}
