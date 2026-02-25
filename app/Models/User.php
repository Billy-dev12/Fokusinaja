<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'avatar',
        'current_mood_id',
        'level',
        'xp',
        'f_coins',
        'custom_theme_color',
        'inventory',
        'current_mode',
        'daily_ai_chats',
        'last_ai_chat_date',
        'is_ai_unlimited',
    ];

    public function currentMood()
    {
        return $this->belongsTo(Mood::class, 'current_mood_id');
    }

    public function aiMemory()
    {
        return $this->hasOne(UserAIMemory::class);
    }

    public function badges()
    {
        return $this->belongsToMany(Badge::class)->withPivot('awarded_at');
    }

    /**
     * Update streak based on activity.
     * Should be called when a task is completed or focus session finished.
     */
    public function updateStreak()
    {
        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        if ($this->last_activity_date === $today) {
            // Already active today, do nothing
            return;
        }

        if ($this->last_activity_date === $yesterday) {
            // Active yesterday, increment streak
            $this->streak_count++;
        } elseif ($this->last_activity_date === now()->subDays(2)->toDateString() && $this->streak_count > 0 && $this->hasItem('streak_freeze')) {
            // Missed 1 day but has Streak Freeze
            $this->useItem('streak_freeze');
            $this->streak_count++;
        } else {
            // Streak broken (unless it's the first ever activity)
            // If last_activity_date is null, start at 1.
            $this->streak_count = 1;
        }

        $this->last_activity_date = $today;
        $this->save();

        $this->checkBadges();
    }

    /**
     * Check and award badges based on stats.
     */
    public function checkBadges()
    {
        // Get all unowned badges
        $ownedBadgeIds = $this->badges()->pluck('id');
        $potentialBadges = Badge::whereNotIn('id', $ownedBadgeIds)->get();

        foreach ($potentialBadges as $badge) {
            $awarded = false;

            switch ($badge->condition_type) {
                case 'streak':
                    if ($this->streak_count >= $badge->condition_value) {
                        $awarded = true;
                    }
                    break;
                case 'xp':
                    if ($this->xp >= $badge->condition_value) {
                        $awarded = true;
                    }
                    break;
                // Add more conditions here (e.g. total_tasks, total_focus_minutes if we tracked them on User model or queried them)
            }

            if ($awarded) {
                $this->badges()->attach($badge->id);
                $this->addXp($badge->xp_bonus); // Bonus XP for badge!
                // Notify user? In a real app, maybe create a notification record.
            }
        }
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function shopItems()
    {
        return $this->hasMany(UserItem::class);
    }



    public function addXp(int $amount)
    {
        $this->xp += $amount;
        $this->checkLevelUp();
        $this->save();
    }

    protected function checkLevelUp()
    {
        // Simple linear or exponential curve.
        // Example: Level 2 needs 100 XP, Level 3 needs 200 XP, etc.
        // Formula: Required XP = Level * 100

        $requiredXp = $this->level * 100;

        while ($this->xp >= $requiredXp) {
            $this->xp -= $requiredXp;
            $this->level++;
            $requiredXp = $this->level * 100;
        }
    }

    public function removeXp(int $amount)
    {
        $this->xp -= $amount;
        while ($this->xp < 0) {
            if ($this->level <= 1) {
                $this->xp = 0;
                break;
            }
            $this->level--;
            $requiredPrev = $this->level * 100;
            $this->xp += $requiredPrev;
        }
        $this->save();
    }

    /**
     * Get the streak character emoji based on streak count.
     */
    public function getStreakCharacterAttribute()
    {
        $days = $this->streak_count;
        if ($days === 0)
            return '😴';
        if ($days <= 2)
            return '🙂'; // 1-2
        if ($days <= 4)
            return '😊'; // 3-4
        if ($days <= 6)
            return '🔥'; // 5-6
        if ($days <= 9)
            return '⚡'; // 7-9
        return '💀'; // 10+
    }

    /**
     * Get the motivational message based on streak count.
     */
    public function getStreakMessageAttribute()
    {
        $days = $this->streak_count;
        if ($days === 0)
            return 'Ayo mulai streak hari ini!';
        if ($days <= 2)
            return 'Bagus! Pertahankan konsistensi.';
        if ($days <= 4)
            return 'Kamu mulai panas! Terus gas!';
        if ($days <= 6)
            return 'On Fire! Jangan sampai putus!';
        if ($days <= 9)
            return 'God Mode! Kamu tak terhentikan!';
        return 'Hati-hati, streak panjang rawan putus!';
    }

    protected $appends = ['streak_character', 'streak_message'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'inventory' => 'array',
        ];
    }

    // ---- Inventory Helpers ----

    /**
     * Check if user has an item.
     */
    public function hasItem(string $itemCode): bool
    {
        $inventory = $this->inventory ?? [];
        return isset($inventory[$itemCode]) && $inventory[$itemCode] > 0;
    }

    /**
     * Add item to user inventory.
     */
    public function addItem(string $itemCode, int $quantity = 1)
    {
        $inventory = $this->inventory ?? [];
        if (!isset($inventory[$itemCode])) {
            $inventory[$itemCode] = 0;
        }
        $inventory[$itemCode] += $quantity;
        $this->inventory = $inventory;
        $this->save();
    }

    /**
     * Use an item from inventory.
     * Returns true if successful, false if not enough items.
     */
    public function useItem(string $itemCode): bool
    {
        $inventory = $this->inventory ?? [];
        if (!isset($inventory[$itemCode]) || $inventory[$itemCode] <= 0) {
            return false;
        }

        $inventory[$itemCode]--;
        if ($inventory[$itemCode] === 0) {
            unset($inventory[$itemCode]);
        }

        $this->inventory = $inventory;
        $this->save();
        return true;
    }
}
