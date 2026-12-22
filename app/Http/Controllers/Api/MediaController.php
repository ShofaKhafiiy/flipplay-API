<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;
use Throwable;

class MediaController extends Controller
{
    /**
     * Menampilkan daftar media dengan dukungan filter ?title=... dan ?type=...
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Media::query()->withCount('users');

        if ($request->filled('title')) {
            $keyword = $request->string('title')->trim();
            $query->where('title', 'like', "%{$keyword}%");
        }

        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }

        $media = $query->latest()->get();

        return MediaResource::collection($media)->additional([
            'message' => 'Daftar media FlipPlay berhasil diambil.',
        ]);
    }

    /**
     * Menambahkan media baru ke katalog FlipPlay.
     */
    public function store(StoreMediaRequest $request): JsonResponse
    {
        $data = $request->validated();
        $uploadedPath = null;

        if ($request->hasFile('cover_image')) {
            $uploadedPath = $request->file('cover_image')->store('covers', 'public');
            $data['cover_image'] = $uploadedPath;
        }

        try {
            $media = Media::create($data);
        } catch (Throwable $e) {
            if ($uploadedPath) {
                Storage::disk('public')->delete($uploadedPath);
            }

            throw $e;
        }

        return (new MediaResource($media))
            ->additional(['message' => 'Media berhasil ditambahkan ke FlipPlay.'])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Menampilkan detail satu media beserta jumlah pengguna yang menyimpannya.
     */
    public function show(Media $media): MediaResource
    {
        $media->loadCount('users');

        return (new MediaResource($media))->additional([
            'message' => 'Detail media berhasil diambil.',
        ]);
    }

    /**
     * Memperbarui data media yang sudah ada.
     */
    public function update(UpdateMediaRequest $request, Media $media): MediaResource
    {
        $data = $request->validated();
        $oldCover = $media->cover_image;
        $newUploadedPath = null;
        $shouldDeleteOldCover = false;

        if ($request->hasFile('cover_image')) {
            $newUploadedPath = $request->file('cover_image')->store('covers', 'public');
            $data['cover_image'] = $newUploadedPath;
            $shouldDeleteOldCover = true;
        } elseif ($request->boolean('remove_cover')) {
            $data['cover_image'] = null;
            $shouldDeleteOldCover = true;
        }

        try {
            $media->update($data);
        } catch (Throwable $e) {
            if ($newUploadedPath) {
                Storage::disk('public')->delete($newUploadedPath);
            }

            throw $e;
        }

        if ($shouldDeleteOldCover && $oldCover && ! str_starts_with($oldCover, 'http')) {
            Storage::disk('public')->delete($oldCover);
        }

        $media->loadCount('users');

        return (new MediaResource($media))->additional([
            'message' => 'Data media berhasil diperbarui.',
        ]);
    }

    /**
     * Menghapus media dari sistem.
     */
    public function destroy(Media $media): JsonResponse
    {
        $oldCover = $media->cover_image;

        $media->delete();

        if ($oldCover && ! str_starts_with($oldCover, 'http')) {
            Storage::disk('public')->delete($oldCover);
        }

        return response()->json([
            'message' => 'Media berhasil dihapus dari FlipPlay.',
        ]);
    }
}
