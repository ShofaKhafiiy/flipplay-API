<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $mediaId = $this->route('media')?->id ?? $this->route('media');

        return [
            'title' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('media', 'title')->ignore($mediaId),
            ],
            'type' => ['sometimes', 'required', Rule::in(['Anime', 'Manga', 'Drama', 'Light Novel'])],
            'format' => ['sometimes', 'string', 'max:50'],
            'genre' => ['sometimes', 'required', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:1950', 'max:2100'],
            'average_score' => ['nullable', 'integer', 'min:0', 'max:100'],
            'episodes' => ['nullable', 'integer', 'min:1'],
            'chapters' => ['nullable', 'integer', 'min:1'],
            'cover_image' => ['nullable', 'image', 'max:2048', 'mimes:jpg,jpeg,png,webp'],
            'site_url' => ['nullable', 'url:http,https', 'max:2048'],

            'synopsis' => ['nullable', 'string'],
        ];
    }
}
