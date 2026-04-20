<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function __invoke(LoginRequest $request): JsonResponse
    {
        if (!Auth::attempt($request->only(['username', 'password']))) {
            return response()->json([
                'message' => 'Credentials did not match',
            ]);
        }

        $user = $request->user();
        $token = $user->createToken($request->token_name);

        return response()->json([
            'token' => $token->plainTextToken,
            'user' => $user,
        ]);
    }
}
