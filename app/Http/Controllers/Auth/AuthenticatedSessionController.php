<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): JsonResponse
    {
     
        $request->authenticate();

    
        $user = Auth::user();

   
        $user->tokens()->delete(); 
        $token = $user->createToken('react-native-app')->plainTextToken;

        // 4. Kembalikan response JSON berisi Token
        return response()->json([
            'message' => 'Login berhasil',
            'user' => $user,
            'token' => $token 
        ]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): JsonResponse
    {
        // 1. Hapus token milik user yang sedang login
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil'
        ]);
    }
}