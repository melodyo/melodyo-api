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
    private Music $music;

    private string $externalDisk;
    private string $internalDisk;

    /**
     * Create a new job instance.
     *
     * @param Music $music
     */
    public function __construct(Music $music)
    {
        $this->music = $music;
        $this->externalDisk = 'musics';
        $this->internalDisk = Music::$fileFields['path']['disk'];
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
        if (!Storage::disk($this->internalDisk)->exists($this->music->path)) return;
        $file = FFMpeg::fromDisk($this->internalDisk)->open($this->music->path);
        $this->getMusicInfo($file);
        $this->generateOtherBitrate($file);
        $this->deleteSourceMusic();
        $this->activeMusic();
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

        if (in_array($base_bitrate / 1000, $bitrateList))
            $this->generateCurrentBitrate($base_bitrate);

        foreach ($bitrateList as $bitrate) {
            if ($base_bitrate <= $bitrate * 1000) continue;

            $filename = basename(str_replace('.mp3', "-{$bitrate}.mp3", $this->music->path));
            $path = "/musics/{$this->music->album_id}/{$filename}";

            if (Storage::disk($this->externalDisk)->exists($path))
                Storage::disk($this->externalDisk)->delete($path);

            $file->export()
                ->toDisk($this->externalDisk)
                ->inFormat((new Mp3)->setAudioKiloBitrate($bitrate))
                ->save($path);

            $size = Storage::disk($this->externalDisk)->getSize($path);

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
     * @throws \League\Flysystem\FileNotFoundException
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    private function generateCurrentBitrate(int $bit_rate): void
    {
        $filename = basename($this->music->path);
        $path = "/musics/{$this->music->album_id}/{$filename}";
        $size = Storage::disk($this->internalDisk)->getSize($this->music->path);
        Storage::disk($this->externalDisk)->put(
            $path,
            Storage::disk($this->internalDisk)->get($this->music->path)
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
        Storage::disk($this->internalDisk)->delete($this->music->path);
    }

    private function activeMusic()
    {
        $this->music->active = true;
        $this->music->save();
    }
}
