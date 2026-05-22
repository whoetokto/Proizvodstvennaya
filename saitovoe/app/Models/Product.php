<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'artist_id',
        'title',
        'description',
        'price',
        'type',
        'image',
        'is_active',
    ];
    public function favoritedBy()
{
    return $this->belongsToMany(
        \App\Models\User::class,
        'favorites'
    );
}
}