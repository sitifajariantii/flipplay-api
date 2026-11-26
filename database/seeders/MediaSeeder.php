<?php

namespace Database\Seeders;

use App\Models\Media;
use Illuminate\Database\Seeder;

class MediaSeeder extends Seeder
{
    // Data yang sama dengan simulasi Modul 3
    public function run(): void
    {
        $items = [
            ['Attack on Titan', 'anime', ['Action', 'Drama', 'Supernatural'], 8.4, 25, null,
                'Humanity lives behind giant walls to survive the Titans.'],
            ['Fullmetal Alchemist: Brotherhood', 'anime', ['Action', 'Adventure', 'Fantasy'], 8.8, 64, null,
                'Two brothers search for the Philosopher\'s Stone.'],
            ['Your Lie in April', 'anime', ['Drama', 'Romance', 'Slice of Life'], 8.5, 22, null,
                'A former piano prodigy meets a free-spirited violinist.'],
            ['Haikyuu!!', 'anime', ['Sports', 'Comedy'], 8.4, 25, null,
                'A short but determined boy joins his school volleyball club.'],
            ['Crash Landing on You', 'drama', ['Romance', 'Comedy', 'Drama'], 8.7, 16, null,
                'A South Korean heiress paraglides into North Korea.'],
            ['Goblin', 'drama', ['Fantasy', 'Romance', 'Drama'], 8.6, 16, null,
                'An immortal goblin searches for a human bride.'],
            ['One Piece', 'manga', ['Action', 'Adventure'], 9.0, 1100, 'Eiichiro Oda',
                'Luffy sails the Grand Line in search of the legendary treasure.'],
            ['Monster', 'manga', ['Psychological', 'Thriller', 'Drama'], 9.0, 162, 'Naoki Urasawa',
                'A surgeon hunts the patient he once saved.'],
            ['Sword Art Online', 'novel', ['Action', 'Adventure', 'Romance'], 7.6, 25, 'Reki Kawahara',
                'Players are trapped in a virtual reality MMORPG.'],
        ];

        foreach ($items as [$title, $category, $genres, $rating, $units, $creator, $synopsis]) {
            Media::create([
                'title'       => $title,
                'category'    => $category,
                'genres'      => $genres,
                'rating'      => $rating,
                'total_units' => $units,
                'creator'     => $creator,
                'synopsis'    => $synopsis,
            ]);
        }
    }
}
