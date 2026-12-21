<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Flavor extends Model
{
    use Sluggable;

    public $timestamps = false;
    
    protected $fillable = ['name', 'slug'];

    public function sluggable() : array
    {
        return [
            'slug' => [
                'source' => 'name',
                'onUpdate' => true
            ]
        ];
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_flavors')
                    ->withPivot('intensity');
    }
}