<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserController extends Controller
{
    /**
     * Menampilkan semua user beserta jumlah koleksinya.
     */
    public function index(): AnonymousResourceCollection
    {
        $users = User::withCount('mediaCollection')->latest()->get();

        return UserResource::collection($users)->additional([
            'message' => 'Daftar pengguna berhasil diambil.',
        ]);
    }

    /**
     * Membuat user baru (password otomatis di-hash oleh cast 'hashed' di model User).
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = new User($request->validated());
        $user->role = 'user';
        $user->save();

        return (new UserResource($user))
            ->additional(['message' => 'Pengguna baru berhasil dibuat.'])
            ->response()
            ->setStatusCode(201);
    }
}
