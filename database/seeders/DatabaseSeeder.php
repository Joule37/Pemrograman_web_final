<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'vibeexplorer@flipplay.test'],
            ['name' => 'VibeExplorer', 'password' => 'password123', 'role' => 'user']
        );

        User::updateOrCreate(
            ['email' => 'creator@flipplay.test'],
            ['name' => 'FlipPlay Creator', 'password' => 'creator123', 'role' => 'creator']
        );

        $samples = [
            ['title' => 'Frieren: Beyond Journey’s End', 'type' => 'anime', 'synopsis' => 'Perjalanan Frieren memahami arti waktu, kenangan, dan hubungan manusia.', 'genres' => ['Adventure', 'Drama', 'Fantasy'], 'episodes' => 28, 'score' => 9.3, 'aura' => 'melancholy'],
            ['title' => 'Jujutsu Kaisen', 'type' => 'anime', 'synopsis' => 'Para penyihir bertarung melawan kutukan yang mengancam manusia.', 'genres' => ['Action', 'Fantasy'], 'episodes' => 24, 'score' => 8.6, 'aura' => 'energy'],
            ['title' => 'Haikyuu!!', 'type' => 'anime', 'synopsis' => 'Tim voli Karasuno berjuang untuk mencapai panggung nasional.', 'genres' => ['Sports', 'Comedy'], 'episodes' => 25, 'score' => 8.7, 'aura' => 'energy'],
            ['title' => 'Violet Evergarden', 'type' => 'anime', 'synopsis' => 'Seorang mantan tentara mencari makna emosi melalui surat-surat.', 'genres' => ['Drama', 'Slice of Life'], 'episodes' => 13, 'score' => 8.7, 'aura' => 'melancholy'],
        ];

        foreach ($samples as $sample) {
            Media::firstOrCreate(['title' => $sample['title']], $sample);
        }

        $user->collection()->syncWithoutDetaching(
            Media::whereIn('title', ['Frieren: Beyond Journey’s End', 'Haikyuu!!'])->pluck('id')
        );
    }
}
