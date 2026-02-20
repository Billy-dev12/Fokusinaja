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
                return $response->json();
            }

            Log::error("AI API Error: " . $response->body());
            throw new \Exception("API Error: " . $response->status());

        } catch (\Exception $e) {
            Log::error("AI Client Exception: " . $e->getMessage());
            throw $e;
        }
    }
}
