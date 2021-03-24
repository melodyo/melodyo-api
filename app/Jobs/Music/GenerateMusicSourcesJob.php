<?php

namespace App\Jobs\Music;

use Storage;
use App\Models\Music;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use ProtoneMedia\LaravelFFMpeg\MediaOpener;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use App\Enums\MusicSource\MusicSourceFormatEnum;

class GenerateMusicSourcesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @var Music
     */
    private Music $music;
    private string $musicPath;
    private string $externalDisk;
    private string $internalDisk;

    /**
     * Create a new job instance.
     *
     * @param Music $music
     * @param string $musicPath
     */
    public function __construct(Music $music, string $musicPath)
    {
        $this->music = $music;
        $this->musicPath = $musicPath;
        $this->internalDisk = 'local';
        $this->externalDisk = 'musics';
    }

    /**
     * Execute the job.
     *
     * @return void
     * @throws \League\Flysystem\FileNotFoundException
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function handle()
    {
        if (!Storage::disk($this->internalDisk)->exists($this->musicPath)) return;
        $file = FFMpeg::fromDisk($this->internalDisk)->open($this->musicPath);
        $this->getMusicInfo($file);
        $this->generateOtherBitrate($file);
        $this->deleteSourceMusic();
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
     * @throws \League\Flysystem\FileNotFoundException
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    private function generateOtherBitrate(MediaOpener $file): void
    {
        $bitrateList = [320, 128, 64];
        $base_bitrate = $file->getAudioStream()->get('bit_rate');

        $this->generateCurrentBitrate($base_bitrate);

        foreach ($bitrateList as $bitrate) {
            if ($base_bitrate <= $bitrate * 1000) continue;

            $filename = basename(str_replace('.mp3', "-{$bitrate}.mp3", $this->musicPath));
            $path = "/musics/{$this->music->album_id}/{$filename}";

            $this->music->sources()->firstOrCreate([
                'path'    => $path,
                'bitrate' => $bitrate,
                'format'  => MusicSourceFormatEnum::MP3,
            ]);
        }
    }

    /**
     * @param int $bit_rate
     * @return void
     * @throws \League\Flysystem\FileNotFoundException
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    private function generateCurrentBitrate(int $bit_rate): void
    {
        $filename = basename($this->musicPath);
        $path = "/musics/{$this->music->album_id}/{$filename}";
        $size = Storage::disk($this->internalDisk)->getSize($this->musicPath);
        Storage::disk($this->externalDisk)->put(
            $path,
            Storage::disk($this->internalDisk)->get($this->musicPath)
        );

        $this->music->sources()->firstOrCreate([
            'path'    => $path,
            'size'    => $size,
            'bitrate' => $bit_rate / 1000,
            'format'  => MusicSourceFormatEnum::MP3,
        ]);
    }

    private function deleteSourceMusic(): void
    {
        Storage::disk($this->internalDisk)->delete($this->musicPath);
    }
}
