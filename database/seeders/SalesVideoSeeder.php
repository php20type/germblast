<?php

namespace Database\Seeders;

use App\Models\SalesVideo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class SalesVideoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(database_path('data/sales_videos.json'));
        $videos = json_decode($json, true);

        foreach ($videos as $video) {
            SalesVideo::updateOrCreate(
                ['id' => $video['id']],
                [
                    'title' => $video['title'],
                    'type' => $video['type'],
                    'video_url' => $video['video_url'],
                    'file_path' => $video['file_path'],
                    'sort_order' => $video['sort_order'],
                ]
            );
        }
    }
}
