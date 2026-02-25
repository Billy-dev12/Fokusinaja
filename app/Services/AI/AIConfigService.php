<?php

namespace App\Services\AI;

class AIConfigService
{
    public function getConfig(string $feature): array
    {
        // 1. Global Override (User Preference)
        $globalBaseUrl = env('AI_BASE_URL');
        $globalApiKey = env('AI_API_KEY');
        $globalModel = env('AI_MODEL');

        if (!empty($globalBaseUrl) && !empty($globalApiKey)) {
            // Ensure URL ends with v1/chat/completions if using OpenRouter or compatible
            if ((str_contains($globalBaseUrl, 'openrouter.ai') || str_contains($globalBaseUrl, 'nvidia.com')) && !str_ends_with($globalBaseUrl, '/chat/completions')) {
                $globalBaseUrl = rtrim($globalBaseUrl, '/') . '/chat/completions';
            }

            return [
                'provider' => 'custom',
                'model' => $globalModel ?: 'arcee-ai/trinity-large-preview:free',
                'base_url' => $globalBaseUrl,
                'api_key' => $globalApiKey,
                'timeout' => 120, // Increased global timeout
            ];
        }

        // 2. Default to OpenRouter (User Requested Migration)
        $openRouterKey = env('OPENROUTER_API_KEY');
        $openRouterUrl = 'https://openrouter.ai/api/v1/chat/completions';
        $defaultModel = 'arcee-ai/trinity-large-preview:free';

        $timeout = 60;

        // Adjust timeout based on feature
        switch ($feature) {
            case 'breakdown':
                $timeout = 120; // Breakdown can be slow
                break;
            case 'title_refine':
                $timeout = 30;
                break;
            default:
                $timeout = 60;
        }

        return [
            'provider' => 'openrouter',
            'model' => $defaultModel, // Defaulting to Arcee Trinity (Free)
            'base_url' => $openRouterUrl,
            'api_key' => $openRouterKey,
            'timeout' => $timeout,
        ];
    }
}
