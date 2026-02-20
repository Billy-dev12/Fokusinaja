<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;

class TestAIService
{
    protected string $apiKey;
    protected string $baseUrl = 'https://openrouter.ai/api/v1';

    public function __construct()
    {
        $this->apiKey = env('OPENROUTER_API_KEY', '');
    }

    public function testConnection($prompt = "How many r's are in the word 'strawberry'?")
    {
        $startTime = microtime(true);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
                // 'HTTP-Referer' => env('APP_URL'), // Recommended by OpenRouter
                // 'X-Title' => env('APP_NAME'),
            ])->post($this->baseUrl . '/chat/completions', [
                        'model' => 'arcee-ai/trinity-large-preview:free', // As requested by user
                        'messages' => [
                            [
                                'role' => 'user',
                                'content' => $prompt
                            ]
                        ],
                        // 'stream' => false // keeping it false for simple stats, unless simple stream parsing implemented
                    ]);

            $endTime = microtime(true);
            $duration = round(($endTime - $startTime) * 1000, 2); // ms

            if ($response->failed()) {
                return [
                    'status' => 'error',
                    'message' => $response->body(),
                    'duration_ms' => $duration
                ];
            }

            $data = $response->json();
            $content = $data['choices'][0]['message']['content'] ?? '';
            $usage = $data['usage'] ?? [];

            return [
                'status' => 'success',
                'duration_ms' => $duration,
                'model' => $data['model'] ?? 'unknown',
                'response_text' => $content,
                'usage' => [
                    'prompt_tokens' => $usage['prompt_tokens'] ?? 0,
                    'completion_tokens' => $usage['completion_tokens'] ?? 0,
                    'total_tokens' => $usage['total_tokens'] ?? 0,
                    // 'reasoning_tokens' => not standard in all responses, but if present in usage
                ]
            ];

        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage(),
                'duration_ms' => round((microtime(true) - $startTime) * 1000, 2)
            ];
        }
    }
}
