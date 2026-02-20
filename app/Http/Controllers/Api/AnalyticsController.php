<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FocusSession;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    /**
     * Get user productivity dashboard stats.
     */
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        if (!$user)
            return response()->json(['message' => 'Unauthorized'], 401);

        // Date Range: Default last 7 days
        $startDate = Carbon::now()->subDays(6)->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        // 1. Task Completion Stats
        $tasksCompleted = Task::where('user_id', $user->id)
            ->where('status', 'completed')
            ->whereBetween('updated_at', [$startDate, $endDate])
            ->count();

        $tasksPending = Task::where('user_id', $user->id)
            ->where('status', '!=', 'completed')
            ->count();

        // 2. Focus Stats
        $focusSessions = FocusSession::where('user_id', $user->id)
            ->where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $totalFocusMinutes = $focusSessions->sum('minutes_focused');
        $totalSessions = $focusSessions->count();

        // 3. Activity Chart Data (last 7 days)
        $chartData = [];
        $current = clone $startDate;
        while ($current <= $endDate) {
            $dateStr = $current->toDateString();

            // Count tasks completed on this day
            $dailyTasks = Task::where('user_id', $user->id)
                ->where('status', 'completed')
                ->whereDate('updated_at', $dateStr)
                ->count();

            // Count focus minutes on this day
            $dailyFocus = FocusSession::where('user_id', $user->id)
                ->where('status', 'completed')
                ->whereDate('created_at', $dateStr)
                ->sum('minutes_focused');

            $chartData[] = [
                'date' => $current->format('D, d M'), // e.g. "Mon, 15 Feb"
                'tasks_completed' => $dailyTasks,
                'minutes_focused' => (int) $dailyFocus,
            ];
            $current->addDay();
        }

        // 4. Productivity by Mood (Correlation)
        // Find tasks completed and group by the mood USER HAD at that time?
        // Limitation: We only track `current_mood_id` on User, we don't have history of moods.
        // For now, let's just show current mood's average productivity (mock logic or simple stats if we had history).
        // Since we don't have mood history table yet, we'll skip complex correlation.
        // Instead, we can return just the User's current level info.

        return response()->json([
            'success' => true,
            'data' => [
                'overview' => [
                    'tasks_completed_7days' => $tasksCompleted,
                    'tasks_pending' => $tasksPending,
                    'total_focus_minutes_7days' => (int) $totalFocusMinutes,
                    'total_focus_sessions_7days' => $totalSessions,
                ],
                'chart' => $chartData,
                'user_stats' => [
                    'level' => $user->level,
                    'xp' => $user->xp,
                    'current_mood' => $user->currentMood->name ?? 'Neutral', // relationships need to be loaded
                    'next_level_xp' => ($user->level * 100) // Simple formula: level * 100 XP to level up
                ]
            ]
        ]);
    }
}
