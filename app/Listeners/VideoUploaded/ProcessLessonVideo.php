<?php

namespace App\Listeners\VideoUploaded;

use App\Events\VideoUploaded;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Http;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;

class ProcessLessonVideo implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(VideoUploaded $event): void
    {
        $lesson = $event->lesson;
        if ($lesson->platform === 1)
        {
            $media = FFMpeg::open($lesson->video_path);
            $lesson->duration = $media->getDurationInSeconds();
            $lesson->image_path = "courses/lessons/posters/{$lesson->slug}.jpg";
            $media->getFrameFromSeconds(5)->export()->save($lesson->image_path);
        }
        else
        {
//        $patron = "/^(https?:\/\/)?(www\.)?(youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]{11})(\S+)?$/";
            $patron = "#^(?:https?://)?(?:www\.)?(?:youtu\.be/|youtube\.com/(?:embed/|v/|watch\?v=))([\w-]{10,12})#";
            preg_match($patron, $lesson->video_original_name, $matches);
            $lesson->video_path = $matches[1];
            $youtube_api_key = config('services.youtube.key');
            $video_info = Http::get("https://www.googleapis.com/youtube/v3/videos?id={$lesson->video_path}&key={$youtube_api_key}&part=snippet,contentDetails,statistics,status")->json();
            $duration = $video_info['items'][0]['contentDetails']['duration'];
            $patron = "#^PT(\d+H)?(\d+M)?(\d+S)?$#";
            preg_match($patron, $duration, $matches);
            $horas = isset($matches[1]) ? intval($matches[1]) : 0;  //substr($matches[1],0,-1)
            $minutos = isset($matches[2]) ? intval($matches[2]) : 0;
            $segundos = isset($matches[3]) ? intval($matches[3]) : 0;
            $lesson->duration = $horas * 3600 + $minutos * 60 + $segundos;
            $lesson->image_path = "https://img.youtube.com/vi/{$lesson->video_path}/mqdefault.jpg";
        }
        $lesson->is_processed = true;
        $lesson->save();
    }
}
