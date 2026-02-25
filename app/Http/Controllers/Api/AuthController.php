<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'level' => 1,
            'xp' => 0,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'User created successfully',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
            'mood_id' => 'nullable|exists:moods,id',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Invalid login details'
            ], 401);
        }

        $user = User::where('email', $request->email)->firstOrFail();

        // Update mood if provided
        if ($request->has('mood_id') && $request->mood_id) {
            $user->current_mood_id = $request->mood_id;
            $user->save();
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        // Load current mood relationship to return with user data
        $user->load(['currentMood', 'shopItems.item']);

        return response()->json([
            'message' => 'Login success',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ]);
    }

    public function googleLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'name' => 'required|string',
            'google_id' => 'required|string',
            'avatar' => 'nullable|string',
            'mood_id' => 'nullable|exists:moods,id',
        ]);

        // Find or create user
        $user = User::where('google_id', $request->google_id)
            ->orWhere('email', $request->email)
            ->first();

        if (!$user) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'google_id' => $request->google_id,
                'avatar' => $request->avatar,
                'password' => null, // No password for social login
                'level' => 1,
                'xp' => 0,
            ]);
        } else {
            // Update google_id and avatar if not set
            $user->google_id = $request->google_id;
            if ($request->avatar) {
                $user->avatar = $request->avatar;
            }
            $user->save();
        }

        // Update mood if provided
        if ($request->has('mood_id') && $request->mood_id) {
            $user->current_mood_id = $request->mood_id;
            $user->save();
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        $user->load(['currentMood', 'shopItems.item']);

        return response()->json([
            'message' => 'Google Login success',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Successfully logged out'
        ]);
    }
}
