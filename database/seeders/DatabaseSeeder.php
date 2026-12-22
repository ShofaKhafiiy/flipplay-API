<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        // Gunakan updateOrCreate agar aman dijalankan berulang (idempotent)
        User::updateOrCreate(
            ['email' => 'shofa@gmail.com'],
            [
                'name' => 'Shofa User',
                'password' => 'password123',
                'role' => 'user',
            ]
        );
        $creator = User::firstOrNew(['email' => 'creator@flipplay.test']);
        $creator->forceFill([
            'name' => 'FlipPlay Creator',
            'password' => 'password123',
            'role' => 'creator',
        ])->save();

        User::updateOrCreate(
            ['email' => 'admin@flipplay.test'],
            [
                'name' => 'FlipPlay Admin',
                'password' => 'password123',
                'role' => 'admin',
            ]
        );
    }
}
