<?php

namespace App\Jobs\Music;

use Storage;
use App\Models\Music;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use ProtoneMedia\LaravelFFMpeg\MediaOpener;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use App\Enums\MusicSource\MusicSourceFormatEnum;
use Illuminate\Contracts\Queue\ShouldBeUnique;

/**
 * Class GenerateMusicSourcesJob
 * @package App\Jobs\Music
 */
class GenerateMusicSourcesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @var Music
     */
    private Music $music;
    private string $musicPath;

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
        $path = $this->saveMusic();
        $file = FFMpeg::fromDisk('local')->open($this->musicPath);
        $this->getMusicInfo($file);
        $this->generateOtherBitrate($file);
    }

    /**
     * @return bool|false|string
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    private function saveMusic()
    {
        $fileName = md5_file($this->musicFile->getRealPath()) . $this->musicFile->getClientOriginalExtension();
        $path = "musics/{$this->music->album_id}/{$fileName}";
        return Storage::disk('local')->put($path, Storage::disk('local')->get($this->musicPath));
    }

    /**
     * @param MediaOpener $file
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
