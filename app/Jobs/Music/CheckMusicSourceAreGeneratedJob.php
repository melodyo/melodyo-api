<?php

namespace App\Jobs\Music;

use Storage;
use App\Models\Music;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldBeUnique;

class CheckMusicSourceAreGeneratedJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of seconds the job can run before timing out.
     *
     * @var int
     */
    public $timeout = 12000;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $musics = Music::query()->withoutGlobalScopes()
            ->where('active', 0)
            ->get('id')
            ->pluck('id');

        foreach ($musics as $musicId) {
            $music = Music::query()->withoutGlobalScopes()
                ->with('sources')
                ->find($musicId);

            foreach ($music->sources as $source) {
                if ($source->size !== 0) continue;
                if (!Storage::disk('musics')->exists($source->path)) continue 2;
                $size = Storage::disk('musics')->size($source->path);
                $source->update(['size' => $size]);
            }

            $music->active = 1;
            $music->save();
        }
    }
}
