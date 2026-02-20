<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\AIChatLog;
use App\Models\UserAIMemory;
use App\Services\AIService;
use Illuminate\Support\Facades\Log;

class ProcessAIMemory extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ai:process-memory';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Analyze recent chat logs to update user AI memory (personality, weakness, etc)';

    /**
     * Execute the console command.
     */
    public function handle(AIService $aiService)
    {
        $this->info('Starting AI Memory Processing...');

        // 1. Fetch unprocessed logs (limit batch size)
        $logs = AIChatLog::where('processed', false)
            ->with('user')
            ->orderBy('id', 'asc')
            ->limit(100)
            ->get();

        if ($logs->isEmpty()) {
            $this->info('No new chat logs found.');
            return;
        }

        // 2. Group by User
        $logsByUser = $logs->groupBy('user_id');

        $this->info("Found " . $logs->count() . " logs for " . $logsByUser->count() . " users.");

        foreach ($logsByUser as $userId => $userLogs) {
            $user = $userLogs->first()->user;
            if (!$user)
                continue;

            $this->info("Processing User ID: $userId ({$user->name})...");

            // Get or Create Memory
            $memory = UserAIMemory::firstOrCreate(['user_id' => $userId]);

            // Prepare Chat Context
            $chatContext = "";
            foreach ($userLogs as $log) {
                $chatContext .= "User: {$log->message}\nAI: {$log->response}\n---\n";
            }

            // Existing Memory String
            // Existing Memory String
            $existingMemoryStr = "Personality: {$memory->personality_type}\n" .
                "Weakness: {$memory->weakness}\n" .
                "Strongest Time: {$memory->strongest_time}\n" .
                "Distraction: {$memory->distraction_pattern}\n" .
                "Interests: {$memory->interests}";

            // Call AI Service
            $updates = $aiService->analyzeChatLogs($existingMemoryStr, $chatContext);

            if (!empty($updates)) {
                $this->info("Updating memory for user $userId...");

                // Only update fields that exist and are not empty
                if (!empty($updates['personality_type']))
                    $memory->personality_type = $updates['personality_type'];
                if (!empty($updates['weakness']))
                    $memory->weakness = $updates['weakness'];
                if (!empty($updates['strongest_time']))
                    $memory->strongest_time = $updates['strongest_time'];
                if (!empty($updates['distraction_pattern']))
                    $memory->distraction_pattern = $updates['distraction_pattern'];
                if (!empty($updates['interests']))
                    $memory->interests = $updates['interests'];

                $memory->save();
            } else {
                $this->info("No updates found for user $userId.");
            }

            // Mark logs as processed
            AIChatLog::whereIn('id', $userLogs->pluck('id'))->update(['processed' => true]);
        }

        $this->info('Memory processing completed.');
    }
}
