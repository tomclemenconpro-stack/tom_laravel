<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class JetonController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $identifiants = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'appareil' => ['required', 'string', 'max:255'],
        ]);

        $user = User::where('email', $identifiants['email'])->first();
        if (! $user || ! Hash::check($identifiants['password'], $user->password)) {
            return response()->json(['message' => 'Identifiants invalides.'], 422);
        }

        return response()->json([
            'jeton' => $user->createToken($identifiants['appareil'])->plainTextToken,
        ], 201);
    }
}
