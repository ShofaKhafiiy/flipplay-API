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

class MediaController extends Controller
{
    /**
     * Menampilkan daftar media dengan dukungan filter ?title=... dan ?type=...
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Media::query();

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

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $media = Media::create($data);

        return (new MediaResource($media))
            ->additional(['message' => 'Media berhasil ditambahkan ke FlipPlay.'])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Menampilkan detail satu media beserta pengguna yang menyimpannya.
     */
    public function show(Media $media): MediaResource
    {
        $media->load('users');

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

        if ($request->hasFile('cover_image')) {
            if ($media->cover_image && ! str_starts_with($media->cover_image, 'http')) {
                Storage::disk('public')->delete($media->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }



        $media->update($data);

        return (new MediaResource($media))->additional([
            'message' => 'Data media berhasil diperbarui.',
        ]);
    }

    /**
     * Menghapus media dari sistem.
     */
    public function destroy(Media $media): JsonResponse
    {


        if ($media->cover_image && ! str_starts_with($media->cover_image, 'http')) {
            Storage::disk('public')->delete($media->cover_image);
        }

        $media->delete();

        return response()->json([
            'message' => 'Media berhasil dihapus dari FlipPlay.',
        ]);
    }
}
