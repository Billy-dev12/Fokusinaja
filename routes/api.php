<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MoodController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\QuoteController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public Routes with Throttle
Route::middleware('throttle:40,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/google-login', [AuthController::class, 'googleLogin']);
    Route::post('/public/breakdown', [TaskController::class, 'publicBreakdown']);
    Route::get('/public/moods', [MoodController::class, 'index']);

    // AI Test Endpoint
    Route::post('/testai', [App\Http\Controllers\Api\TestAIController::class, 'index']);
});
Route::middleware(['auth:sanctum', 'throttle:40,1'])->get('/user', function (Request $request) {
    return $request->user()->load(['currentMood', 'shopItems.item', 'aiMemory']);
});

// Mood Routes
Route::middleware(['auth:sanctum', 'throttle:40,1'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/moods', [MoodController::class, 'index']);
    Route::post('/moods', [MoodController::class, 'store']);
});

// Task Routes and the rest
Route::middleware(['auth:sanctum', 'throttle:40,1'])->group(function () {
    Route::post('/tasks/smart', [TaskController::class, 'storeSmart']);
    Route::post('/tasks/companion', [TaskController::class, 'companion']);
    Route::post('/tasks/{id}/breakdown', [TaskController::class, 'breakdown']);
    Route::patch('/subtasks/{id}', [TaskController::class, 'updateSubtask']);
    Route::apiResource('tasks', TaskController::class);

    // Focus Mode Routes
    Route::post('/focus/start', [\App\Http\Controllers\Api\FocusController::class, 'start']);
    Route::post('/focus/stop', [\App\Http\Controllers\Api\FocusController::class, 'stop']);
    Route::post('/focus/pause', [\App\Http\Controllers\Api\FocusController::class, 'pause']);
    Route::post('/focus/resume', [\App\Http\Controllers\Api\FocusController::class, 'resume']);
    Route::get('/focus/current', [\App\Http\Controllers\Api\FocusController::class, 'current']);

    // Streaks
    Route::get('/streaks', [\App\Http\Controllers\Api\StreakController::class, 'index']);

    // Quotes
    Route::get('/quotes/daily', [QuoteController::class, 'daily']);

    // XP Shop
    Route::get('/shop', [\App\Http\Controllers\Api\ShopController::class, 'index']);
    Route::post('/shop/buy', [\App\Http\Controllers\Api\ShopController::class, 'buy']);



    // AI Chat (Pay-Per-Chat)
    Route::post('/ai/chat', [\App\Http\Controllers\Api\AIChatController::class, 'chat']);


    // Analytics
    Route::get('/analytics/dashboard', [\App\Http\Controllers\Api\AnalyticsController::class, 'dashboard']);

    // Badges (Optional: To view available and earned badges)
    Route::get('/badges', function (Request $request) {
        $user = $request->user();
        $allBadges = \App\Models\Badge::all();
        $userBadges = $user->badges()->pluck('badge_id')->toArray();

        $result = $allBadges->map(function ($badge) use ($userBadges) {
            $badge->is_owned = in_array($badge->id, $userBadges);
            return $badge;
        });

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    });

    // User Profile Update (Custom Theme Color & Mode)
    Route::put('/user/profile', function (Request $request) {
        $user = $request->user();
        if ($request->has('custom_theme_color')) {
            $user->custom_theme_color = $request->input('custom_theme_color');
        }
        if ($request->has('current_mode')) {
            $user->current_mode = $request->input('current_mode');
        }
        $user->save();
        return response()->json(['success' => true, 'data' => $user]);
    });
});
