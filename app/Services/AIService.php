<?php

namespace App\Services;

use App\Services\AI\AIClient;
use App\Services\AI\PromptBuilder;
use App\Services\AI\AIParser;
use App\Services\AI\CacheLayer;
use Illuminate\Support\Facades\Log;

class AIService
{
    protected $client;
    protected $promptBuilder;
    protected $parser;
    protected $cache;
    protected $configService;

    public function __construct(
        AIClient $client,
        PromptBuilder $promptBuilder,
        AIParser $parser,
        CacheLayer $cache,
        \App\Services\AI\AIConfigService $configService
    ) {
        $this->client = $client;
        $this->promptBuilder = $promptBuilder;
        $this->parser = $parser;
        $this->cache = $cache;
        $this->configService = $configService;
    }

    /**
     * Breakdown a task using NVIDIA DeepSeek/Gemma.
     */
    public function breakdownTask(string $taskTitle)
    {
        $config = $this->configService->getConfig('breakdown');

        if (empty($config['api_key'])) {
            return $this->fallbackBreakdown($taskTitle, 'AI API Key missing');
        }

        return $this->cache->remember("breakdown:$taskTitle", function () use ($taskTitle, $config) {
            try {
                $messages = $this->promptBuilder->buildBreakdownPrompt($taskTitle);
                $data = $this->client->sendRequest($config, $messages, 0.7, 4096);

                $content = $data['choices'][0]['message']['content'] ?? '[]';
                $subtasks = $this->parser->parseJson($content, []);

                // Sanitize subtasks (ensure string and max length)
                $subtasks = array_filter((array) $subtasks, function ($item) {
                    return is_string($item) && strlen($item) < 450;
                });

                // Reset keys
                $subtasks = array_values($subtasks);

                if (!empty($subtasks)) {
                    return [
                        'subtasks' => $subtasks,
                        'usage' => $data['usage'] ?? null
                    ];
                }

                return $this->fallbackBreakdown($taskTitle, 'Empty AI response');

            } catch (\Exception $e) {
                return $this->fallbackBreakdown($taskTitle, $e->getMessage());
            }
        });
    }

    /**
     * Smart Input Parsing (NLP).
     */
    public function parseTaskContext(string $input)
    {
        $config = $this->configService->getConfig('smart_input');

        if (empty($config['api_key'])) {
            return array_merge($this->defaultParsedTask($input), ['is_mock' => true]);
        }

        try {
            $messages = $this->promptBuilder->buildParsingPrompt($input);
            $data = $this->client->sendRequest($config, $messages, 0.7, 300);

            $content = $data['choices'][0]['message']['content'] ?? '{}';
            $parsed = $this->parser->parseJson($content, []);

            if (!empty($parsed)) {
                return array_merge($this->defaultParsedTask($input), $parsed);
            }

        } catch (\Exception $e) {
            Log::error("Smart Input Error: " . $e->getMessage());
        }

        return array_merge($this->defaultParsedTask($input), ['error' => true]);
    }

    /**
     * Get a short motivational quote from AI.
     */
    public function getMotivationalQuote(string $mood = 'neutral', string $userName = 'User')
    {
        $cacheKey = "quote:$mood:$userName";

        return $this->cache->remember($cacheKey, function () use ($mood, $userName) {
            $config = $this->configService->getConfig('motivation');

            if (empty($config['api_key'])) {
                return "Tetap semangat, " . $userName . "! Kamu pasti bisa.";
            }

            try {
                $messages = $this->promptBuilder->buildMotivationPrompt($mood, $userName);
                $data = $this->client->sendRequest($config, $messages, 1.0, 50);

                $content = $data['choices'][0]['message']['content'] ?? '';
                return $this->parser->parseText($content) ?: "Gaspol!";
            } catch (\Exception $e) {
                return "Fokus adalah kunci, " . $userName . ". Gaspol! 🚀";
            }
        });
    }

    /**
     * Get a context-aware companion message based on mode.
     */
    public function getCompanionMessage(string $mode, string $userName, string $taskTitle)
    {
        // Cache for 5 minutes per task/mode combo to avoid spamming
        $cacheKey = "companion:$mode:" . md5($userName . $taskTitle);

        return $this->cache->remember($cacheKey, function () use ($mode, $userName, $taskTitle) {
            $config = $this->configService->getConfig('companion');

            $fallbacks = [
                'chill' => "Santai aja $userName, pelan-pelan asal kelakon. 🌿",
                'focus' => "Fokus $userName. Selesaikan $taskTitle sekarang. ⚡",
                'beast' => "GAS $userName! JANGAN KASIH KENDOR! 🔥"
            ];

            $defaultMessage = $fallbacks[$mode] ?? $fallbacks['focus'];

            if (empty($config['api_key'])) {
                return $defaultMessage;
            }

            try {
                $messages = $this->promptBuilder->buildCompanionPrompt($mode, $userName, $taskTitle);
                // Use smaller model/tokens for speed
                $data = $this->client->sendRequest($config, $messages, 0.8, 60);

                $content = $data['choices'][0]['message']['content'] ?? '';
                $parsed = $this->parser->parseText($content);

                return $parsed ?: $defaultMessage;
            } catch (\Exception $e) {
                Log::error("Companion AI Error: " . $e->getMessage());
                return $defaultMessage;
            }
        });
    }

    /**
     * Refine task title using AI (Typo correction, etc.)
     */
    public function refineTitle(string $rawTitle)
    {
        $config = $this->configService->getConfig('title_refine');

        if (strlen($rawTitle) < 4 || empty($config['api_key'])) {
            return $rawTitle;
        }

        // Cache for 1 day to avoid re-correcting same inputs
        return $this->cache->remember("refine_title:" . md5($rawTitle), function () use ($rawTitle, $config) {
            try {
                $messages = $this->promptBuilder->buildTitleRefinementPrompt($rawTitle);

                // Use fast model
                $data = $this->client->sendRequest($config, $messages, 0.3, 30);

                Log::info("Refining Title: '$rawTitle'");

                $content = $data['choices'][0]['message']['content'] ?? $rawTitle;
                $cleaned = trim(str_replace(['"', "'", "."], "", $this->parser->parseText($content)));

                Log::info("Refined Result: '$cleaned'");

                return $cleaned ?: $rawTitle;
            } catch (\Exception $e) {
                Log::error("Title Refinement Error: " . $e->getMessage());
                return $rawTitle;
            }
        });
    }

    /**
     * Context-aware chat about a specific task.
     */
    /**
     * Context-aware chat with rich memory.
     */
    public function chatWithContext(array $context, string $userMessage)
    {
        $config = $this->configService->getConfig('chat');

        try {
            $messages = $this->promptBuilder->buildRichContextPrompt($context, $userMessage);
            // Increased from 500 to 2048 for more detailed responses
            $data = $this->client->sendRequest($config, $messages, 0.7, 2048);

            return $data['choices'][0]['message']['content'] ?? "Maaf, saya tidak bisa menjawab saat ini.";
        } catch (\Exception $e) {
            Log::error("Chat Context Error: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Analyze chat logs to update user memory.
     */
    public function analyzeChatLogs(string $existingMemory, string $chatLogs)
    {
        $config = $this->configService->getConfig('chat'); // Use default chat config

        try {
            $messages = $this->promptBuilder->buildMemoryAnalysisPrompt($existingMemory, $chatLogs);
            $data = $this->client->sendRequest($config, $messages, 0.5, 1500);

            Log::info("Memory Analysis FULL DATA: " . json_encode($data));

            $content = $data['choices'][0]['message']['content'] ?? '{}';
            Log::info("Memory Analysis Raw AI Response: " . $content);

            $parsed = $this->parser->parseJson($content, []);
            Log::info("Memory Analysis Parsed: " . json_encode($parsed));

            return $parsed;
        } catch (\Exception $e) {
            Log::error("Memory Analysis Error: " . $e->getMessage());
            return [];
        }
    }

    private function fallbackBreakdown(string $taskTitle, string $error)
    {
        Log::warning("Falling back to mock breakdown. Reason: $error");
        return [
            'subtasks' => $this->getSmartMock($taskTitle),
            'usage' => null,
            'error' => $error
        ];
    }

    private function defaultParsedTask(string $input)
    {
        return [
            'title' => $input,
            'deadline' => null,
            'priority' => 'medium',
            'estimated_duration' => 30
        ];
    }

    private function getSmartMock(string $title)
    {
        $title = strtolower($title);
        $base = [
            "Pahami dulu hasil akhir yang ingin kamu capai",
            "Siapkan semua perlengkapan di meja kerjamu",
            "Mulai kerjakan dari bagian yang paling familiar",
        ];

        if (str_contains($title, 'laporan') || str_contains($title, 'skripsi')) {
            $base = [
                "Santai sejenak dan kumpulkan minimal 3 referensi",
                "Buat kerangka tulisan sederhana",
                "Tulis bagian pembuka dulu",
            ];
        }

        return $base;
    }
}