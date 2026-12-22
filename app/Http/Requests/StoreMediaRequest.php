<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255', 'unique:media,title'],
            'type' => ['required', Rule::in(['Anime', 'Manga', 'Drama', 'Light Novel'])],
            'format' => ['sometimes', 'string', 'max:50'],
            'genre' => ['required', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:1950', 'max:2100'],
            'average_score' => ['nullable', 'integer', 'min:0', 'max:100'],
            'episodes' => ['nullable', 'integer', 'min:1'],
            'chapters' => ['nullable', 'integer', 'min:1'],
            'cover_image' => ['nullable', 'image', 'max:2048', 'mimes:jpg,jpeg,png,webp'],
            'site_url' => ['nullable', 'url:http,https', 'max:2048'],
            'synopsis' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi.',
            'title.unique' => 'Judul media sudah terdaftar di FlipPlay.',
            'type.required' => 'Jenis media wajib dipilih (Anime, Manga, Drama, Light Novel).',
            'type.in' => 'Jenis media harus salah satu dari: Anime, Manga, Drama, Light Novel.',
            'genre.required' => 'Genre media wajib diisi.',
            'cover_image.image' => 'Cover harus berupa file gambar.',
            'cover_image.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'cover_image.max' => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}
