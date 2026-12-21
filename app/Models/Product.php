<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Product extends Model
{
    use Sluggable;

    public $timestamps = false;
    
    protected $fillable = [
        'category_id', 'slug', 'name', 'description', 
        'country', 'type', 'material', 'price'
    ];

    public function sluggable() : array
    {
        return [
            'slug' => [
                'source' => 'name',
                'onUpdate' => true
            ]
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function flavors()
    {
        return $this->belongsToMany(Flavor::class, 'product_flavors')
                    ->withPivot('intensity');
    }
}