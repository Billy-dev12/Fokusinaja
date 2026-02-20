<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mood extends Model
{
    protected $fillable = [
        'name',
        'icon',
        'color_hex',
        'background_path',
        'suggestion_text',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'current_mood_id');
    }
}
