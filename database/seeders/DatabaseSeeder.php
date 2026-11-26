<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(MediaSeeder::class);

        $alice = User::create([
            'name' => 'Alice', 'email' => 'alice@flipplay.test',
            'plan' => 'Premium', 'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Budi', 'email' => 'budi@flipplay.test',
            'plan' => 'Free', 'password' => Hash::make('password'),
        ]);

        // Koleksi awal Alice
        $alice->media()->attach(Media::whereIn('title', [
            'Attack on Titan', 'Crash Landing on You', 'One Piece',
        ])->pluck('id'));
    }
}
