<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'artist_id',
        'title',
        'description',
        'price_from',
        'delivery_days',
        'is_active',
        'image'
    ];

    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }
}