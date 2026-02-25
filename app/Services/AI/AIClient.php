<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIClient
{
    public function isConfigured(): bool
    {
        return true; // Config is checked per request now
    }

    public function sendRequest(array $config, array $messages, float $temperature = 0.7, int $maxTokens = 1000)
    {
        $apiKey = $config['api_key'] ?? null;
        $baseUrl = $config['base_url'] ?? 'https://openrouter.ai/api/v1/chat/completions';
        $model = $config['model'] ?? 'openai/gpt-3.5-turbo';
        $timeout = $config['timeout'] ?? 30;

        if (empty($apiKey)) {
            throw new \Exception("AI API Key missing in config");
        }

        $provider = $config['provider'] ?? 'unknown';
        Log::info("AI Client Request: Url={$baseUrl}, Model={$model}, Ref={$provider}");
        if (strlen($apiKey) > 10) {
            Log::info("AI Client Key Prefix: " . substr($apiKey, 0, 15) . "...");
        } else {
            Log::info("AI Client Key (Short): " . $apiKey);
        }

        try {
            // Detect Gemini
            $isGemini = str_contains($baseUrl, 'generativelanguage.googleapis.com');

            if ($isGemini) {
                // Gemini Format
                $response = Http::withHeaders([
                    'Content-Type' => 'application/json',
                    'x-goog-api-key' => $apiKey,
                ])->timeout($timeout)->post($baseUrl, [
                            'contents' => $this->mapMessagesToGemini($messages),
                            'generationConfig' => [
                                'temperature' => $temperature,
                                'maxOutputTokens' => $maxTokens,
                            ],
                        ]);

                if ($response->successful()) {
                    return $this->mapGeminiToUnified($response->json());
                }
            } else {
                // OpenAI / Compatible Format
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'HTTP-Referer' => env('APP_URL', 'http://localhost'),
                    'Content-Type' => 'application/json',
                ])->timeout($timeout)->post($baseUrl, [
                            'model' => $model,
                            'messages' => $messages,
                            'temperature' => $temperature,
                            'max_tokens' => $maxTokens,
                        ]);

                if ($response->successful()) {
                    $data = $response->json();

                    // Extract reasoning if available
                    if (isset($data['choices'][0]['message']['reasoning_content'])) {
                        $data['reasoning_content'] = $data['choices'][0]['message']['reasoning_content'];
                    }

                    return $data;
                }
            }

            Log::error("AI API Error: " . $response->body());
            throw new \Exception("API Error: " . $response->status());

        } catch (\Exception $e) {
            Log::error("AI Client Exception: " . $e->getMessage());
            throw $e;
        }
    }

    private function mapMessagesToGemini(array $messages): array
    {
        $geminiMessages = [];
        foreach ($messages as $msg) {
            $role = ($msg['role'] === 'user' || $msg['role'] === 'system') ? 'user' : 'model';
            $geminiMessages[] = [
                'role' => $role,
                'parts' => [['text' => $msg['content']]],
            ];
        }
        return $geminiMessages;
    }

    private function mapGeminiToUnified(array $geminiData): array
    {
        $parts = $geminiData['candidates'][0]['content']['parts'] ?? [];
        $text = "";
        foreach ($parts as $part) {
            $text .= $part['text'] ?? "";
        }

        return [
            'choices' => [
                [
                    'message' => [
                        'content' => $text,
                    ],
                ],
            ],
            'usage' => [
                'total_tokens' => $geminiData['usageMetadata']['totalTokenCount'] ?? 0,
            ],
        ];
    }
}
