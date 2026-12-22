<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AttachMediaRequest;
use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\UniqueConstraintViolationException;

class UserCollectionController extends Controller
{

    private function ensureOwnerOrAdmin(User $user): ?JsonResponse
    {
        $authUser = auth('api')->user();

        if (!$authUser || ($authUser->id !== $user->id && $authUser->role !== 'admin')) {
            return response()->Json([
                'message' => 'Forbidden. Anda hanya dapat mengakses koleksi sendiri'
            ], 403);
        }
        return null;
    }

    /**
     * Menampilkan koleksi media pribadi milik seorang pengguna.
     */
    public function index(User $user): UserResource |JsonResponse
    {
        if ($deny = $this->ensureOwnerOrAdmin($user)) {
            return $deny;
        }
        $user->load('mediaCollection')->loadCount('mediaCollection');

        return (new UserResource($user))->additional([
            'message' => "Koleksi media milik {$user->name} berhasil diambil.",
        ]);
    }

    /**
     * Custom Action 1: Menambahkan media ke koleksi pribadi pengguna.
     * Menolak dengan HTTP 409 jika media sudah ada di koleksi (ekuivalen User::addMedia).
     */
    public function store(AttachMediaRequest $request, User $user): JsonResponse
    {
        if ($deny = $this->ensureOwnerOrAdmin($user)) {
            return $deny;
        }

        $mediaId = (int) $request->validated('media_id');

        $alreadyExists = $user->mediaCollection()
            ->where('media.id', $mediaId)
            ->exists();

        if ($alreadyExists) {
            return response()->json([
                'message' => 'Media ini sudah ada di dalam koleksi pengguna.',
            ], 409);
        }

        try {
            $user->mediaCollection()->attach($mediaId);
        } catch (UniqueConstraintViolationException) {
            return response()->json([
                'message' => 'Media ini sudah ada di dalam koleksi pengguna.',
            ], 409);
        }

        $user->load('mediaCollection')->loadCount('mediaCollection');

        return (new UserResource($user))
            ->additional(['message' => 'Media berhasil ditambahkan ke koleksi pengguna.'])
            ->response()
            ->setStatusCode(201);
    }
    /**
     * Custom Action 2: Menghapus media dari koleksi pribadi pengguna.
     */
    public function destroy(User $user, Media $media): JsonResponse
    {
        if ($deny = $this->ensureOwnerOrAdmin($user)) {
            return $deny;
        }

        $detached = $user->mediaCollection()->detach($media->id);

        if ($detached === 0) {
            return response()->json([
                'message' => 'Media tidak ditemukan di dalam koleksi pengguna ini.',
            ], 404);
        }

        return response()->json([
            'message' => 'Media berhasil dihapus dari koleksi pengguna.',
        ]);
    }
}
