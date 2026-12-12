<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Media;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $user = User::factory()->create([
            'name' => 'Shofa',
            'email' => 'shofa@gmail.com',
            'password' => 'password123',
            'role' => 'user'
        ]);

        $admin = User::factory()->create([
            'name' => 'Admin FlipPlay',
            'email' => 'admin@flipplay.test',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $frieren = Media::create([
            'title' => 'Frieren: Beyond Journey\'s End',
            'type' => 'Anime',
            'format' => 'TV',
            'genre' => 'Adventure, Drama, Fantasy',
            'year' => 2023,
            'average_score' => 91,
            'episodes' => 28,
            'cover_image' => 'https://media.kitsu.app/anime/poster_images/46474/medium.jpg',
            'site_url' => 'https://kitsu.io/anime/sousou-no-frieren',
            'synopsis' => 'Kisah penyihir elf setelah mengalahkan Raja Iblis.',
        ]);

        Media::create([
            'title' => 'Berserk',
            'type' => 'Manga',
            'format' => 'Manga',
            'genre' => 'Action, Dark Fantasy',
            'year' => 1989,
            'average_score' => 94,
            'chapters' => 375,
            'cover_image' => 'https://media.kitsu.app/manga/poster_images/8/medium.jpg',
            'site_url' => 'https://kitsu.io/manga/berserk',
            'synopsis' => 'Perjalanan Guts di dunia dark fantasy.',
        ]);

        $user->mediaCollection()->attach($frieren->id);
    }
}
