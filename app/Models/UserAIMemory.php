<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAIMemory extends Model
{
    use HasFactory;

    protected $table = 'user_ai_memories';

    protected $fillable = [
        'user_id',
        'personality_type',
        'weakness',
        'strongest_time',
        'distraction_pattern',
        'interests',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
