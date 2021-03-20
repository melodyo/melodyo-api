<?php

namespace App\Jobs\Music;

use App\Enums\MusicSource\MusicSourceFormatEnum;
use File;
use Illuminate\Http\UploadedFile;
use Storage;
use App\Models\Music;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use ProtoneMedia\LaravelFFMpeg\MediaOpener;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use Illuminate\Contracts\Queue\ShouldBeUnique;

class GenerateMusicSourcesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @var Music
     */
    private Music $music;
    private UploadedFile $musicFile;

    /**
     * Create a new job instance.
     *
     * @param Music $music
     * @param $musicFile
     */
    public function __construct(Music $music, UploadedFile $musicFile)
    {
        $this->music = $music;
        $this->musicFile = $musicFile;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $path = $this->saveMusic();
        $file = FFMpeg::fromFilesystem($this->musicFile);
        $this->getMusicInfo(getMusicInfo);
        $this->generateOtherBitrate($file);
    }

    private function saveMusic()
    {
        $fileName = md5_file($this->musicFile->getRealPath()) . $this->musicFile->getClientOriginalExtension();
        return Storage::disk('musics')->put("musics/{$this->music->album_id}/{$fileName}", $this->musicFile);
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
     * @param int $bit_rate
     * @param $path
     */
    private function saveOriginalMusicData(int $bit_rate, $path): void
    {
        $size = 0;
        $this->music->sources()->firstOrCreate([
            'path'    => $path,
            'size'    => $size,
            'bitrate' => $bit_rate / 1000,
            'format'  => MusicSourceFormatEnum::MP3,
        ]);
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
            $this->saveOriginalMusicData($base_bitrate);

        foreach ($bitrateList as $bitrate) {
            if ($base_bitrate <= $bitrate * 1000) continue;

            $filename = basename(str_replace('.mp3', "-{$bitrate}.mp3", $this->music->path));
            $path = "/musics/{$this->music->album_id}/{$filename}";

            $this->music->sources()->firstOrCreate([
                'path'    => $path,
                'bitrate' => $bitrate,
                'format'  => MusicSourceFormatEnum::MP3,
            ]);
        }
    }
}
