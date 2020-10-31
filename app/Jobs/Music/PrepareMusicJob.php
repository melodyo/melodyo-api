<?php

namespace App\Jobs\Music;

use ProtoneMedia\LaravelFFMpeg\MediaOpener;
use Storage;
use App\Models\Music;
use FFMpeg\Format\Audio\Mp3;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;

class PrepareMusicJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @var Music
     */
    private $music;

    /**
     * Create a new job instance.
     *
     * @param Music $music
     */
    public function __construct(Music $music)
    {
        $this->music = $music;
    }

    /**
     * Execute the job.
     *
     * @return void
     * @throws \League\Flysystem\FileNotFoundException
     */
    public function handle()
    {
        if (!Storage::disk('public')->exists($this->music->path)) return;
        $file = FFMpeg::fromDisk('public')->open($this->music->path);
        $this->getMusicInfo($file);

        $format = new Mp3();
        $format->setAudioKiloBitrate(128);
        $file->save($format, $this->music->path . '-128.mp3');
    }

    /**
     * @param MediaOpener $file
     * @throws \League\Flysystem\FileNotFoundException
     */
    private function getMusicInfo(MediaOpener $file): void
    {
        $size = Storage::disk('public')->getSize($this->music->path);
        $duration = $file->getDurationInMiliseconds();
        $this->music->update(['size' => $size, 'duration' => $duration]);
    }
}
