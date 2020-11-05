<?php

namespace App\Jobs\Music;

use Storage;
use App\Models\Music;
use FFMpeg\Format\Audio\Mp3;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use ProtoneMedia\LaravelFFMpeg\MediaOpener;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use App\Enums\MusicSource\MusicSourceFormatEnum;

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
        $this->generateOtherBitrate($file);
    }

    /**
     * @param MediaOpener $file
     * @throws \League\Flysystem\FileNotFoundException
     */
    private function getMusicInfo(MediaOpener $file): void
    {
        $duration = $file->getDurationInMiliseconds();
        $this->music->update(['duration' => $duration]);
    }

    /**
     * @param MediaOpener $file
     */
    private function generateOtherBitrate(MediaOpener $file): void
    {
        $bitrates = [320, 128, 64];
        $properties = $file->getAudioStream()->properties;

        if (in_array($properties['bit_rate'], $bitrates))
            $this->generateCurrentBitrate($properties['bit_rate']);

        foreach ($bitrates as $bitrate) {
            if ($properties['bit_rate'] <= $bitrate * 1000) continue;

            $path = str_replace('.mp3', "-{$bitrate}.mp3", $this->music->path);

            $file->export()
                ->toDisk('public')
                ->inFormat((new Mp3)->setAudioKiloBitrate($bitrate))
                ->save($path);

            $size = Storage::disk('public')->getSize($path);

            $this->music->sources()->firstOrCreate([
                'path'    => $path,
                'size'    => $size,
                'bitrate' => $bitrate,
                'format'  => MusicSourceFormatEnum::MP3,
            ]);
        }
    }

    /**
     * @param int $bit_rate
     * @return void
     */
    private function generateCurrentBitrate(int $bit_rate): void
    {
        $size = Storage::disk('public')->getSize($this->music->path);
        $this->music->sources()->firstOrCreate([
            'path'    => $this->music->path,
            'size'    => $size,
            'bitrate' => $bit_rate / 1000,
            'format'  => MusicSourceFormatEnum::MP3,
        ]);
    }
}
