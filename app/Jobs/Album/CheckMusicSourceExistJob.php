<?php

namespace App\Jobs\Album;

use Storage;
use App\Models\Album;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class CheckMusicSourceExistJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of seconds the job can run before timing out.
     *
     * @var int
     */
    public $timeout = 180;

    /**
     * @var Album
     */
    private Album $album;

    /**
     * Create a new job instance.
     *
     * @param Album $album
     */
    public function __construct(Album $album)
    {
        $this->album = $album;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $sources = $this->album->musicSources()
            ->where('size', 0)
            ->get();

        foreach ($sources as $source) {
            if (!Storage::disk('musics')->exists($source->path)) continue;
            $size = Storage::disk('musics')->size($source->path);
            $source->update(['size' => $size]);
        }
    }
}
