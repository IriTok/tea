<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductFlavor extends Model
{
    public $timestamps = false;
    
    protected $fillable = ['product_id', 'flavor_id', 'intensity'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function flavor()
    {
        return $this->belongsTo(Flavor::class);
    }
}