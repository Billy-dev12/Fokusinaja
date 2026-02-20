<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StreakController extends Controller
{
    /**
     * Get user streak statistics.
     */
    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Calculate potential loss
        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        // Warning if last activity was NOT today
        $warning = $user->last_activity_date !== $today;

        // Specifically warn if last activity was NOT today AND streak > 0
        $showWarning = $warning && $user->streak_count > 0;

        return response()->json([
            'success' => true,
            'data' => [
                'streak_days' => $user->streak_count,
                'character' => $user->streak_character,
                'message' => $user->streak_message,
                'warning' => $showWarning,
                'last_activity' => $user->last_activity_date,
            ]
        ]);
    }
}
