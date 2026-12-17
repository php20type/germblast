<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesVideo extends Model
{
    protected $table = 'sales_videos';

    protected $fillable = [
        'title',
        'type',
        'video_url',
        'file_path',
        'sort_order',
    ];

    // Turns normal YouTube / Vimeo links into embeddable player links
    public function getEmbedUrlAttribute()
    {
        $url = $this->video_url;

        if (preg_match('~(?:youtube\.com/watch\?v=|youtu\.be/)([\w-]+)~', $url, $match)) {
            return 'https://www.youtube.com/embed/' . $match[1] . '?rel=0&modestbranding=1';
        }

        if (preg_match('~^https?://vimeo\.com/(\d+)~', $url, $match)) {
            return 'https://player.vimeo.com/video/' . $match[1];
        }

        return $url;
    }
}
