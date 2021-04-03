<?php

namespace App\Jobs\MusicSource;

use App\Models\Music;
use App\Models\MusicSource;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Storage;

class CheckMusicSourceExistJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $sources = MusicSource::query()->where('size', 0)->get();
        foreach ($sources as $source) {
            if (!Storage::disk('musics')->exists($source->path)) continue;
            $size = Storage::disk('musics')->size($source->path);
            $source->update(['size' => $size]);
        }
    }
}
