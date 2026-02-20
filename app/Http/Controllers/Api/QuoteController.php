<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuoteController extends Controller
{
    protected $aiService;

    public function __construct(AIService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function daily(Request $request)
    {
        $user = Auth::user();
        $user->load('currentMood');

        $moodName = $user->currentMood ? $user->currentMood->name : 'neutral';

        $quote = $this->aiService->getMotivationalQuote($moodName, $user->name);

        return response()->json([
            'success' => true,
            'data' => [
                'quote' => $quote,
                'author' => 'AI Motivator 🤖'
            ]
        ]);
    }
}
