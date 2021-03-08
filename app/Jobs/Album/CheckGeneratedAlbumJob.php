<?php

namespace App\Jobs\Album;

use App\Enums\Album\AlbumStatusEnum;
use App\Models\Album;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CheckGeneratedAlbumJob implements ShouldQueue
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
        $albums = Album::query()->withoutGlobalScopes()->where('status', AlbumStatusEnum::SCRAPPED)->get();
        foreach ($albums as $album) {
            $musics = $album->musics()->withoutGlobalScopes()->get();
            if ($musics->where('active', 1)->count() === $musics->count()) {
                $album->update(['status' => AlbumStatusEnum::GENERATED]);
            }
        }
    }
}
