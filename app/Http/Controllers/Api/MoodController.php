<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mood;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MoodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Return all available moods
        return response()->json([
            'success' => true,
            'data' => Mood::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * In this case, "storing" a mood means updating the user's current mood.
     */
    public function store(Request $request)
    {
        $request->validate([
            'mood_id' => 'required|exists:moods,id',
        ]);

        $user = Auth::user();
        if (!$user) {
            // Fallback for testing without auth, though in real app we need auth
            // For now return error if not auth
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $user->current_mood_id = $request->mood_id;
        $user->save();

        // Load the mood details to return
        $user->load('currentMood');

        return response()->json([
            'success' => true,
            'message' => 'Mood updated successfully',
            'data' => [
                'user_mood' => $user->currentMood,
                'theme_color' => $user->currentMood->color_hex,
                'suggestion' => $user->currentMood->suggestion_text,
            ]
        ]);
    }
}
