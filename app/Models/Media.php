<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Media extends Model
{
    use HasFactory;

    protected $table = 'media';

    protected $fillable = [
        'title',
        'type',
        'format',
        'genre',
        'year',
        'average_score',
        'episodes',
        'chapters',
        'cover_image',
        'site_url',
        'synopsis',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'average_score' => 'integer',
            'episodes' => 'integer',
            'chapters' => 'integer',
        ];
    }

    /**
     * Pengguna yang menyimpan media ini ke dalam koleksi pribadi mereka.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'media_user')
            ->withTimestamps();
    }
}
