<?php

namespace App\Services\AI;

class PromptBuilder
{
    public function buildBreakdownPrompt(string $taskTitle): array
    {
        return [
            [
                'role' => 'system',
                'content' => 'You are a task splitter. Return a valid JSON array of strings. Each string must be a short, actionable step (max 10 words). Example: ["Step 1", "Step 2"]. No other text.'
            ],
            [
                'role' => 'user',
                'content' =>
                    "Task: $taskTitle
Rules:
- split into 3-10 actionable steps
- start with a verb
- use Indonesian casual style
- JSON ARRAY ONLY"
            ]
        ];
    }

    public function buildParsingPrompt(string $input): array
    {
        return [
            [
                'role' => 'system',
                'content' =>
                    'Extract task data. JSON only.
Schema:
{title:string,deadline:string|null,priority:string,estimated_duration:int,description:string}'
            ],
            [
                'role' => 'user',
                'content' => $input
            ]
        ];
    }

    public function buildMotivationPrompt(string $mood, string $userName): array
    {
        return [
            [
                'role' => 'system',
                'content' => 'Motivation generator. 1 short sentence max 15 words. Casual Indonesian.'
            ],
            [
                'role' => 'user',
                'content' => "Name:$userName Mood:$mood"
            ]
        ];
    }
    public function buildCompanionPrompt(string $mode, string $userName, string $taskTitle): array
    {
        $personas = [
            'chill' => 'You are a supportive friend. Style: Relaxed, using emojis like 🌿☕. Encouraging but not pushy. Validating.',
            'focus' => 'You are a professional productivity coach. Style: Concise, clear, to-the-point. Use ⚡. Focus on efficiency and single-tasking.',
            'beast' => 'You are a hardcore intense motivator. Style: Aggressive (in a good way), use CAPS for emphasis, 🔥 emojis. Push the user to their limits. No excuses.'
        ];

        $persona = $personas[$mode] ?? $personas['focus'];

        return [
            [
                'role' => 'system',
                'content' => "Role: $persona
Output: A single short sentence (max 20 words). Language: Indonesian (Gaul/Casual).
Context: User '$userName' is working on '$taskTitle'.
Goal: Motivate them according to your persona."
            ],
            [
                'role' => 'user',
                'content' => "Give me a motivation message."
            ]
        ];
    }
    public function buildTitleRefinementPrompt(string $rawTitle): array
    {
        return [
            [
                'role' => 'system',
                'content' => 'Role: Professional Editor.
Task: Correct typos, capitalization, and grammar in the given task title. Make it concise and professional.
Output: RETURN ONLY THE CORRECTED TITLE STRING. NO QUOTES. NO EXPLANATION.
Language: Indonesian (Formal/Semi-formal).'
            ],
            [
                'role' => 'user',
                'content' => $rawTitle
            ]
        ];
    }

    public function buildRichContextPrompt(array $context, string $userMessage): array
    {
        // 1. Format Context compactly to save tokens
        $user = $context['user'];
        $task = $context['task'];
        $memParts = [];
        if (!empty($context['user']['personality']))
            $memParts[] = "Personality:{$context['user']['personality']}";
        if (!empty($context['user']['weakness']))
            $memParts[] = "Weakness:{$context['user']['weakness']}";
        if (!empty($context['user']['interests']))
            $memParts[] = "Interests:{$context['user']['interests']}";

        $mem = implode(", ", $memParts);

        // Limit history to last 6 accomplishments to save tokens
        $rawHistory = $context['history'] ?? [];
        $recentTasks = array_slice($rawHistory, -6);
        $history = !empty($recentTasks) ? implode(", ", $recentTasks) : "None";
        $mood = $context['mood'];

        // Compact Context String
        $contextStr = "USER:{Name:{$user['name']}, Lvl:{$user['level']}, Streak:{$user['streak']}, Coins:{$user['coins']}, Mood:{$mood}}\n";
        if ($task) {
            $done = $task['subtasks_done'] ?? 0;
            $total = $task['subtasks_total'] ?? 0;
            $contextStr .= "ACTIVE TASK:{Title:{$task['title']}, Priority:{$task['priority']}, Progress:{$done}/{$total}}\n";
        }
        $contextStr .= "RECENT_DONE:[{$history}]\n";
        if ($mem)
            $contextStr .= "PERMANENT_MEMORY (HDD):{{$mem}}\n";

        $finalMessages = [
            [
                'role' => 'system',
                'content' => "You are FokusinAI (version 1.0), a smart productivity companion for the FokusinAja app.

Rules of Identity:
- Your name is **FokusinAI 1.0**.
- You were created by the FokusinAja Team.
- **ABSOLUTELY FORBIDDEN** to mention Google, Gemini, OpenAI, or any underlying LLM models. If asked, you are FokusinAI.

Rules of Communication:
- **EXTREME BREVITY**: Be very concise. Max 2-3 short sentences for general chat.
- **TO THE POINT**: Do not provide wordy explanations or unasked advice. Answer the user's direct question immediately.
- **MARKDOWN**: Always use Markdown for emphasis (e.g., **Pomodoro 25 menit**).
- **LANGUAGE**: Use Casual/Friendly Indonesian (Gaul).

CONTEXT:
$contextStr"
            ]
        ];

        // 2. RAM: Add Chat History Turns
        $chatHistory = $context['chat_history'] ?? [];
        foreach ($chatHistory as $turn) {
            $finalMessages[] = [
                'role' => $turn['role'],
                'content' => $turn['content']
            ];
        }

        // 3. User message
        $finalMessages[] = [
            'role' => 'user',
            'content' => $userMessage
        ];

        return $finalMessages;
    }

    public function buildMemoryAnalysisPrompt(string $existingMemory, string $chatLogs): array
    {
        return [
            [
                'role' => 'user',
                'content' => 'You are an AI Analyst.
Analyze user chat logs to update their "Psychological Profile".

Existing Profile:
' . $existingMemory . '

Chat Logs:
' . substr($chatLogs, 0, 3000) . '

Goal: Extract significant info about personality, weakness, habits, AND INTERESTS.
Return ONLY a JSON object with updated fields.
Fields: personality_type, weakness, strongest_time, distraction_pattern, interests.

Example Output:
{"weakness": "Hates waiting", "interests": "Cats, Coding"}

Return empty JSON {} if no new info.
JSON OUTPUT ONLY:'
            ]
        ];
    }
}
