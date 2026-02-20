<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'deadline',
        'priority',
        'prioritas',
        'status',
        'xp_reward',
        'parent_id',
        'is_generated',
    ];

    protected $casts = [
        'deadline' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subtasks()
    {
        return $this->hasMany(SubTask::class);
    }

    public function parent()
    {
        return $this->belongsTo(Task::class, 'parent_id');
    }
}
