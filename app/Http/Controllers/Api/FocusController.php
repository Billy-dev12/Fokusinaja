<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FocusSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class FocusController extends Controller
{
    /**
     * Start a focus session.
     */
    public function start(Request $request)
    {
        $user = Auth::user();
        if (!$user)
            return response()->json(['message' => 'Unauthorized'], 401);

        // Check if there is already an ongoing session
        $existing = FocusSession::where('user_id', $user->id)
            ->where('status', 'ongoing')
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'You already have an ongoing focus session.',
                'data' => $existing
            ], 400);
        }

        $session = FocusSession::create([
            'user_id' => $user->id,
            'task_id' => $request->task_id, // Optional
            'start_time' => now(),
            'status' => 'ongoing',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Focus session started! Good luck!',
            'data' => $session
        ]);
    }

    /**
     * Stop a focus session (Complete or Abandon).
     */
    public function stop(Request $request)
    {
        $user = Auth::user();
        if (!$user)
            return response()->json(['message' => 'Unauthorized'], 401);

        $session = FocusSession::where('user_id', $user->id)
            ->whereIn('status', ['ongoing', 'paused'])
            ->first();

        if (!$session) {
            return response()->json([
                'success' => false,
                'message' => 'No ongoing focus session found.',
            ], 404);
        }

        $endTime = now();
        $startTime = Carbon::parse($session->start_time);

        // If ongoing, add current session duration to accumulated minutes
        if ($session->status === 'ongoing') {
            $currentSessionMinutes = (int) $startTime->diffInMinutes($endTime);
            $totalMinutes = $session->minutes_focused + $currentSessionMinutes;
        } else {
            // If already paused (and stopping from pause), minutes_focused is already up to date
            $totalMinutes = $session->minutes_focused;
        }

        $minutes = $totalMinutes;

        $status = 'completed';
        // If session is less than 1 minute, maybe consider it abandoned?
        // Let's say user manually stops, if < 5 mins = abandoned (optional rule),
        // but for now let's trust the user or the request.
        // Or we can accept 'status' from request if they clicked "Give Up".
        if ($request->status === 'abandoned') {
            $status = 'abandoned';
        }

        $xpGained = 0;
        if ($status === 'completed') {
            // Reward: 1 XP per minute, max 120 XP per session?
            // Or simplified: 10 XP per 10 mins.
            $xpGained = floor($minutes);
            if ($xpGained > 0) {
                $user->addXp($xpGained);
            }
            // Update Streak & Badges
            $user->updateStreak();
            $user->refresh();
        }

        $session->update([
            'end_time' => $endTime,
            'status' => $status,
            'minutes_focused' => $minutes
        ]);

        return response()->json([
            'success' => true,
            'message' => $status === 'completed' ? 'Focus session completed!' : 'Focus session abandoned.',
            'data' => $session,
            'gamification' => [
                'minutes' => $minutes,
                'xp_gained' => $xpGained,
                'total_xp' => $user->xp
            ]
        ]);
    }

    /**
     * Pause the current focus session.
     */
    public function pause(Request $request)
    {
        $user = Auth::user();
        if (!$user)
            return response()->json(['message' => 'Unauthorized'], 401);

        $session = FocusSession::where('user_id', $user->id)
            ->where('status', 'ongoing')
            ->first();

        if (!$session) {
            return response()->json([
                'success' => false,
                'message' => 'No ongoing focus session found to pause.',
            ], 404);
        }

        // Calculate time spent so far
        $endTime = now();
        $startTime = Carbon::parse($session->start_time);
        $minutes = $startTime->diffInMinutes($endTime); // Keep decimal for precision internally? No, DB is int.
        // Let's stick to int minites for consistency or upgrade DB to float.
        // For pause resume, we probably want seconds precision effectively. 
        // But schema says minutes_focused is int.
        // Let's store accumulated minutes.

        // Wait, if I use diffInMinutes it returns int. 
        // If I focus for 30 sec, I get 0 min. Pause. Resume. Focus 30 sec. Stop. Total 1 min?
        // With int, I get 0 + 0 = 0.
        // Ideally we should store start_time and maybe last_pause_time?
        // Or just update minutes_focused and reset start_time on resume?
        // Yes: Update accumulated minutes.

        $newMinutes = $session->minutes_focused + $startTime->diffInMinutes($endTime);

        $session->update([
            'status' => 'paused',
            'minutes_focused' => $newMinutes,
            'start_time' => now(), // Placeholder, not used while paused
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Focus session paused.',
            'data' => $session
        ]);
    }

    /**
     * Resume the paused focus session.
     */
    public function resume(Request $request)
    {
        $user = Auth::user();
        if (!$user)
            return response()->json(['message' => 'Unauthorized'], 401);

        $session = FocusSession::where('user_id', $user->id)
            ->where('status', 'paused')
            ->first();

        if (!$session) {
            return response()->json([
                'success' => false,
                'message' => 'No paused focus session found to resume.',
            ], 404);
        }

        $session->update([
            'status' => 'ongoing',
            'start_time' => now(), // Reset start time to now
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Focus session resumed.',
            'data' => $session
        ]);
    }

    /**
     * Get current ongoing session (or paused).
     */
    public function current()
    {
        $user = Auth::user();
        $session = FocusSession::where('user_id', $user->id)
            ->whereIn('status', ['ongoing', 'paused'])
            ->with('task')
            ->first();

        return response()->json([
            'success' => true,
            'data' => $session
        ]);
    }
}
