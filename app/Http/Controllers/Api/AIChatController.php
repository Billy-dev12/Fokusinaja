<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AIService;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\AIChatLog;

class AIChatController extends Controller
{
    protected $aiService;

    public function __construct(AIService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function chat(Request $request)
    {
        $request->validate([
            'task_id' => 'nullable|exists:tasks,id',
            'message' => 'required|string|max:500'
        ]);

        $user = $request->user();
        $task = null;
        if ($request->task_id) {
            $task = Task::where('id', $request->task_id)->where('user_id', $user->id)->first();
        }
        $cost = 2;

        $today = now()->toDateString();

        // 1. Reset daily chats if it's a new day
        if ($user->last_ai_chat_date !== $today) {
            $user->daily_ai_chats = 0;
            $user->last_ai_chat_date = $today;
            $user->save();
        }

        // 2. Check Daily Limit (10 per day)
        // Bypass if user->is_ai_unlimited is 1
        $isUnlimited = ($user->is_ai_unlimited == 1);

        if (!$isUnlimited && $user->daily_ai_chats >= 10) {
            return response()->json([
                'success' => false,
                'message' => 'Limit harian AI Chat (10 pesan) sudah habis. Tunggu besok ya!',
                'remaining_coins' => $user->f_coins,
                'daily_limit_reached' => true
            ], 429); // Too Many Requests
        }

        if ($user->f_coins < $cost) {
            return response()->json([
                'success' => false,
                'message' => 'F-Coins tidak cukup! Butuh 2 koin per chat.',
                'remaining_coins' => $user->f_coins
            ], 402); // Payment Required
        }

        try {
            // Deduct coins upfront and increment daily limit
            $user->f_coins -= $cost;
            $user->daily_ai_chats += 1;
            $user->save();

            // ---- GATHER RICH CONTEXT ----

            // 1. User Memory & Stats
            $memory = $user->aiMemory;
            $userContext = [
                'name' => $user->name,
                'level' => $user->level,
                'xp' => $user->xp,
                'streak' => $user->streak_count,
                'coins' => $user->f_coins,
                'personality' => $memory?->personality_type,
                'weakness' => $memory?->weakness,
                'interests' => $memory?->interests,
            ];

            // 2. Active Task Context
            $taskContext = null;
            if ($task) {
                $taskContext = [
                    'title' => $task->title,
                    'priority' => $task->priority,
                    'deadline' => $task->deadline,
                    'subtasks_total' => $task->subtasks()->count(),
                    'subtasks_done' => $task->subtasks()->where('status', 'completed')->count(),
                ];
            } else {
                // If no specific task selected, try to find one in progress
                $activeTask = Task::where('user_id', $user->id)
                    ->where('status', 'pending')
                    ->orderBy('priority', 'desc') // Assume 'urgent' > 'high' > ... (needs mapping if enum string)
                    ->first();

                if ($activeTask) {
                    $taskContext = [
                        'title' => $activeTask->title . " (Active)",
                        'priority' => $activeTask->priority,
                        'subtasks_total' => $activeTask->subtasks()->count(),
                        'subtasks_done' => $activeTask->subtasks()->where('status', 'completed')->count(),
                    ];
                }
            }

            // 3. Recent History (Completed Tasks - HDD-ish)
            $recentTasks = Task::where('user_id', $user->id)
                ->where('status', 'completed')
                ->latest('updated_at')
                ->limit(3)
                ->pluck('title')
                ->toArray();

            // 4. RAM: Short-term Memory (Last 10 messages - 5 turns)
            $ramLogs = AIChatLog::where('user_id', $user->id)
                ->latest()
                ->limit(10)
                ->get()
                ->reverse();

            $chatHistory = [];
            foreach ($ramLogs as $log) {
                $chatHistory[] = ['role' => 'user', 'content' => $log->message];
                $chatHistory[] = ['role' => 'model', 'content' => $log->response];
            }

            // 4. Mood
            $mood = $user->currentMood?->name ?? 'Neutral';

            // Construct Full Context
            $context = [
                'user' => $userContext,
                'task' => $taskContext,
                'history' => $recentTasks, // Accomplishments
                'chat_history' => $chatHistory, // Conversations (RAM)
                'mood' => $mood
            ];

            // Call AI with Rich Context
            $response = $this->aiService->chatWithContext($context, $request->message);

            // LOG CHAT FOR MEMORY PROCESSING
            AIChatLog::create([
                'user_id' => $user->id,
                'message' => $request->message,
                'response' => $response,
            ]);

            return response()->json([
                'success' => true,
                'message' => $response,
                'remaining_coins' => $user->f_coins // Return updated balance
            ]);

        } catch (\Exception $e) {
            // Refund on error? Maybe not to avoid abuse, or yes for fairness.
            // Let's refund for fairness.
            $user->f_coins += $cost;
            $user->save();

            Log::error("AIChatController Error: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'AI sedang sibuk. Koin dikembalikan.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
