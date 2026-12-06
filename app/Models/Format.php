<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Format extends Model
{
    protected $fillable = ['name', 'price'];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}