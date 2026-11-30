<?php

namespace Database\Seeders;

use App\Models\InstagramPost;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class InstagramPostSeeder extends Seeder
{
    public function run(): void
    {
        $jsonPath = database_path('seeders/data/ig_posts.json');
        if (! file_exists($jsonPath)) {
            return;
        }

        $decoded = json_decode((string) file_get_contents($jsonPath), true);
        $posts = $decoded['posts'] ?? [];

        foreach ($posts as $post) {
            $localFile = $post['local_files'][0] ?? null;
            if (! $localFile) {
                continue;
            }

            $filename = basename($localFile);
            $imagePath = 'images/ig/'.$filename;

            InstagramPost::query()->updateOrCreate(
                ['shortcode' => $post['shortcode']],
                [
                    'url' => $post['url'],
                    'typename' => $post['typename'] ?? 'GraphImage',
                    'caption' => $post['caption'] ?? '',
                    'image_path' => $imagePath,
                    'is_video' => (bool) ($post['is_video'] ?? false),
                    'likes' => (int) ($post['likes'] ?? 0),
                    'posted_at' => isset($post['timestamp']) ? Carbon::parse($post['timestamp']) : null,
                ]
            );
        }
    }
}
