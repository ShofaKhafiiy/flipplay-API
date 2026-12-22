<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use League\CommonMark\Extension\SmartPunct\Quote;

class AuthController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = new User([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);
        $user->role = 'user';
        $user->save();

        return response()->json([
            'message' => 'User registered successfully',
            'user' => new UserResource($user),
        ], 201);
    }


    public function login(LoginRequest $request): JsonResponse
    {
        $credential = $request->only('email', 'password');

        if (! $token = auth('api')->attempt($credential)) {
            return response()->json([
                'message' => 'Invalid email or password',
            ], 401);
        }

        return response()->Json([
            'message' => 'Login successfully',
            'user' => new UserResource(auth("api")->user()),
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth("api")->factory()->getTTL() * 60
        ]);
    }

    public function me(): JsonResponse
    {
        return response()->Json([
            'user' => new UserResource(auth('api')->user()),
        ]);
    }

    public function logout(): JsonResponse
    {

        auth('api')->logout();
        return response()->Json([
            'message' => 'Successfully logged out'
        ]);
    }
}
