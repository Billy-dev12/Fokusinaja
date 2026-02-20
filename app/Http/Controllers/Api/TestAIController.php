<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TestAIController extends Controller
{
    protected $configService;
    protected $client;

    public function __construct(\App\Services\AI\AIConfigService $configService, \App\Services\AI\AIClient $client)
    {
        $this->configService = $configService;
        $this->client = $client;
    }

    public function index(Request $request)
    {
        $prompt = $request->input('prompt', "Hello from Laravel!");
        $config = $this->configService->getConfig('chat'); // Uses global override if set

        try {
            $messages = [
                ['role' => 'user', 'content' => $prompt]
            ];

            // Measure time
            $start = microtime(true);
            $response = $this->client->sendRequest($config, $messages);
            $duration = round(microtime(true) - $start, 2);

            return response()->json([
                'success' => true,
                'provider' => $config['provider'],
                'model' => $config['model'],
                'base_url' => $config['base_url'],
                'duration' => $duration . 's',
                'data' => $response
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // Removed testNvidia as it's deprecated
}
