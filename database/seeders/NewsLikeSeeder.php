<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\News;
use App\Models\User;
use App\Models\NewsLike;

class NewsLikeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all published news
        $publishedNews = News::where('status', 'published')->get();

        // Get all users
        $users = User::all();

        // Add some random likes
        foreach ($publishedNews as $news) {
            // Randomly select 1-3 users to like each news
            $randomUsers = $users->random(rand(1, min(3, $users->count())));

            foreach ($randomUsers as $user) {
                // Check if like doesn't exist already
                if (!NewsLike::where('id_news', $news->id_news)->where('id_user', $user->id_user)->exists()) {
                    NewsLike::create([
                        'id_news' => $news->id_news,
                        'id_user' => $user->id_user
                    ]);
                }
            }
        }

        $this->command->info('Sample news likes created successfully!');
    }
}
