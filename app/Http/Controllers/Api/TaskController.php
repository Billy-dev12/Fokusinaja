<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        if (!$user)
            return response()->json(['message' => 'Unauthorized'], 401);

        // Sort: Urgent > High > Medium > Low.
        // We can use raw SQL ordering or helper method.
        // For simplicity, let's just use standard orderBy if enum is alphabetical, but it's not.
        // Let's use a mapping or simple check.
        // Actually, let's just return them and let frontend sort, OR sort by deadline.
        // "Deadline mepet itu dulu prioritas" -> Sort by deadline ASC.

        $tasks = Task::where('user_id', $user->id)
            ->with('subtasks') // Eager load subtasks
            ->orderByRaw("FIELD(priority, 'urgent', 'high', 'medium', 'low')")
            ->orderBy('deadline', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $tasks,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, \App\Services\AIService $aiService)
    {
        $user = Auth::user();
        if (!$user)
            return response()->json(['message' => 'Unauthorized'], 401);

        $request->validate([
            'title' => 'required|string|max:255',
            'deadline' => 'nullable|date',
            'priority' => 'nullable|string|in:urgent,high,medium,low',
        ]);

        // Auto-calculate priority based on deadline (if no explicit priority)
        $priority = 'medium'; // default
        if ($request->priority) {
            // User explicitly set priority — use as-is
            $priority = $request->priority;
        } elseif ($request->deadline) {
            $deadline = Carbon::parse($request->deadline);
            $now = Carbon::now();
            $diffInHours = $now->diffInHours($deadline, false);

            if ($diffInHours < 24) {
                $priority = 'urgent';
            } elseif ($diffInHours < 72) { // 3 days
                $priority = 'high';
            }
        }

        // AI Title Refinement
        $finalTitle = $aiService->refineTitle($request->title);

        $description = $request->description;

        $task = Task::create([
            'user_id' => $user->id,
            'title' => $finalTitle,
            'description' => $description,
            'deadline' => $request->deadline,
            'priority' => $priority,
            'status' => 'pending',
            'xp_reward' => 50 + ($priority == 'urgent' ? 50 : 0),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Task created successfully',
            'data' => $task,
            'original_title' => $request->title // Debug
        ]);
    }

    /**
     * Store a resource using Smart Input (NLP).
     */
    public function storeSmart(Request $request, \App\Services\AIService $aiService)
    {
        $user = Auth::user();
        if (!$user)
            return response()->json(['message' => 'Unauthorized'], 401);

        $request->validate([
            'input' => 'required|string|max:1000',
        ]);

        // 1. Parse Input with AI
        $parsed = $aiService->parseTaskContext($request->input);

        // 2. Determine Priority (Logic Override if necessary)
        // If AI returns null deadline, we can't calc priority by time, so trust AI or default.
        $deadline = $parsed['deadline'] ?? null;
        $priority = $parsed['priority'] ?? 'medium';

        // Recalculate if deadline exists
        if ($deadline) {
            $deadlineDT = Carbon::parse($deadline);
            $diffInHours = now()->diffInHours($deadlineDT, false);
            if ($diffInHours < 24)
                $priority = 'urgent';
            elseif ($diffInHours < 72)
                $priority = 'high';
        }

        // 3. Create Task (Refine title here too? AI usually gives good titles, but let's be safe)
        // $finalTitle = $aiService->refineTitle($parsed['title']); 
        // Actually for smart input, the parsing prompt already asks for extraction, usually decent. 
        // Let's trust parsing prompt to minimize latency.

        $task = Task::create([
            'user_id' => $user->id,
            'title' => $parsed['title'],
            'description' => $parsed['description'] ?? "Smart Input: \"{$request->input}\"",
            'deadline' => $deadline,
            'priority' => $priority,
            'status' => 'pending',
            'xp_reward' => 50 + ($priority == 'urgent' ? 50 : 0),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Task created via Smart Input',
            'data' => $task,
            'ai_parsing' => $parsed // Debug info
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = Auth::user();
        if (!$user)
            return response()->json(['message' => 'Unauthorized'], 401);

        $task = Task::where('user_id', $user->id)->findOrFail($id);

        $originalStatus = $task->status;

        $task->update($request->only(['title', 'description', 'status', 'deadline']));

        // Gamification Logic
        $xpChange = 0;
        $coinChange = 0;

        if ($originalStatus !== 'completed' && $task->status === 'completed') {
            $xpChange = $task->xp_reward;

            // Calculate F-Coin Reward based on priority
            $coinChange = match ($task->priority) {
                'urgent' => 50,
                'high' => 20,
                'medium' => 10,
                default => 5,
            };

            // Apply Double XP (Coins usually not doubled unless specified)
            if ($user->hasItem('double_xp')) {
                $user->useItem('double_xp');
                $xpChange *= 2;
            }

            $user->addXp($xpChange);

            // Add Coins
            $user->f_coins += $coinChange;
            $user->save();

            $user->updateStreak();
        } elseif ($originalStatus === 'completed' && $task->status !== 'completed') {
            $xpChange = -$task->xp_reward;

            // Deduct coins if task un-completed?
            // To prevent abuse (complete -> uncomplete -> complete), yes.
            $coinChange = match ($task->priority) {
                'urgent' => -50,
                'high' => -20,
                'medium' => -10,
                default => -5,
            };

            $user->removeXp(abs($xpChange));
            $user->f_coins += $coinChange; // coinChange is negative
            if ($user->f_coins < 0)
                $user->f_coins = 0;
            $user->save();
        }

        if ($xpChange !== 0 || $coinChange !== 0) {
            // Reload user to get updated data (streak, badges, level, coins)
            $user->refresh();
        }

        return response()->json([
            'success' => true,
            'message' => 'Task updated',
            'data' => $task,
            'gamification' => [
                'xp_gained' => $xpChange,
                'total_xp' => $user->xp,
                'level' => $user->level,
                'level_up' => false,
            ]
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = Auth::user();
        if (!$user)
            return response()->json(['message' => 'Unauthorized'], 401);

        $task = Task::where('user_id', $user->id)
            ->with('subtasks')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $task,
        ]);
    }

    /**
     * Break down a task into subtasks using AI.
     */
    public function breakdown(string $id, \App\Services\AIService $aiService)
    {
        $user = Auth::user();
        if (!$user)
            return response()->json(['message' => 'Unauthorized'], 401);

        $task = Task::where('user_id', $user->id)->findOrFail($id);

        // Check if task already has subtasks to avoid spamming AI
        if ($task->subtasks()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Tugas ini sudah di-breakdown (sudah memiliki subtask).',
            ], 400);
        }

        $response = $aiService->breakdownTask($task->title);

        if (!isset($response['subtasks']) || empty($response['subtasks'])) {
            return response()->json([
                'success' => false,
                'message' => 'AI Generation Failed',
                'error' => $response['error'] ?? 'Unknown Error',
            ], 500);
        }

        // Warning if error exists but fallback used
        $warning = $response['error'] ?? null;

        $subtasksData = $response['subtasks'];
        $usage = $response['usage'] ?? null;

        $createdSubtasks = [];
        foreach ($subtasksData as $subtaskTitle) {
            // Ensure input is string
            if (is_array($subtaskTitle))
                $subtaskTitle = implode(" ", $subtaskTitle);

            $createdSubtasks[] = \App\Models\SubTask::create([
                'task_id' => $task->id,
                'title' => $subtaskTitle,
                'status' => 'pending',
                'xp_reward' => 20,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Task broken down successfully',
            'data' => $task->load('subtasks'),
        ]);
    }

    /**
     * Public breakdown for testing (No Auth).
     */
    public function publicBreakdown(Request $request, \App\Services\AIService $aiService)
    {
        $request->validate(['title' => 'required|string']);

        $response = $aiService->breakdownTask($request->title);

        if (isset($response['error'])) {
            return response()->json([
                'success' => false,
                'message' => 'AI Service Failed',
                'error' => $response['error'],
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Public AI Test',
            'data' => $response['subtasks'] ?? [],
            'usage' => $response['usage'] ?? null,
        ]);
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = Auth::user();
        if (!$user)
            return response()->json(['message' => 'Unauthorized'], 401);

        $task = Task::where('user_id', $user->id)->findOrFail($id);
        $task->delete();

        return response()->json([
            'success' => true,
            'message' => 'Task deleted',
        ]);
    }

    /**
     * Update subtask status.
     */
    public function updateSubtask(Request $request, string $id)
    {
        $user = Auth::user();
        if (!$user)
            return response()->json(['message' => 'Unauthorized'], 401);

        $subtask = \App\Models\SubTask::findOrFail($id);

        // specific check if task belongs to user
        if ($subtask->task->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $originalStatus = $subtask->status;
        $subtask->update($request->only(['status']));

        $xpChange = 0;
        $coinChange = 0;

        if ($originalStatus !== 'completed' && $subtask->status === 'completed') {
            $xpChange = $subtask->xp_reward ?? 20;
            $coinChange = 2; // Reward 2 coins per subtask

            // Apply Double XP
            if ($user->hasItem('double_xp')) {
                $user->useItem('double_xp');
                $xpChange *= 2;
            }

            $user->addXp($xpChange);
            $user->f_coins += $coinChange;
            $user->save();
        } elseif ($originalStatus === 'completed' && $subtask->status !== 'completed') {
            $xpChange = -($subtask->xp_reward ?? 20);
            $coinChange = -2;

            $user->removeXp(abs($xpChange));
            $user->f_coins += $coinChange;
            if ($user->f_coins < 0)
                $user->f_coins = 0;
            $user->save();
        }

        if ($xpChange !== 0 || $coinChange !== 0) {
            $user->refresh();
        }

        return response()->json([
            'success' => true,
            'message' => 'Subtask updated',
            'data' => $subtask,
            'gamification' => [
                'xp_gained' => $xpChange,
                'coins_gained' => $coinChange,
                'total_xp' => $user->xp,
                'level' => $user->level,
                'remaining_coins' => $user->f_coins
            ]
        ]);
    }
    /**
     * Get AI Companion Message.
     */
    public function companion(Request $request, \App\Services\AIService $aiService)
    {
        $user = Auth::user();
        if (!$user)
            return response()->json(['message' => 'Unauthorized'], 401);

        $request->validate(['mode' => 'required|string']);

        $taskTitle = "General productivity";

        // Try to find context
        if ($request->task_id) {
            $task = Task::find($request->task_id);
            if ($task && $task->user_id == $user->id)
                $taskTitle = $task->title;
        } else {
            $activeTask = Task::where('user_id', $user->id)
                ->where('status', '!=', 'completed')
                ->orderByRaw("FIELD(priority, 'urgent', 'high', 'medium', 'low')")
                ->first();
            if ($activeTask)
                $taskTitle = $activeTask->title;
        }

        $message = $aiService->getCompanionMessage($request->mode, $user->name, $taskTitle);

        return response()->json(['message' => $message]);
    }
}
