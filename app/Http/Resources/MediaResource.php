<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class MediaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {


        $coverUrl = null;
        if ($this->cover_image) {
            $coverUrl = str_starts_with($this->cover_image, 'http')
                ? $this->cover_image
                : Storage::disk('public')->url($this->cover_image);
        }

        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type,
            'format' => $this->format,
            'genre' => $this->genre,
            'year' => $this->year,
            'average_score' => $this->average_score,
            'episodes' => $this->episodes,
            'chapters' => $this->chapters,
            'cover_image' => $this->cover_image,
            'cover_url' => $coverUrl,
            'site_url' => $this->site_url,
            'synopsis' => $this->synopsis,
            'saved_at' => $this->whenPivotLoaded('media_user', fn() => $this->pivot->created_at?->toISOString()),
            'collected_count' => $this->whenCounted("users"),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
