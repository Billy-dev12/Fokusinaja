<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShopItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'type',
        'price',
        'payload',
        'is_active'
    ];

    protected $casts = [
        'payload' => 'array',
        'is_active' => 'boolean',
    ];
}
