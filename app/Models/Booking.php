<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id', 'format_id', 'quantity', 'total', 'date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function format()
    {
        return $this->belongsTo(Format::class);
    }
}