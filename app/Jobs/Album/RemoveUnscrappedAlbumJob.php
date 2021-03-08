<?php

namespace App\Jobs\Album;

use Storage;
use Carbon\Carbon;
use App\Models\Album;
use Illuminate\Bus\Queueable;
use App\Enums\Album\AlbumStatusEnum;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldQueue;

class RemoveUnscrappedAlbumJob implements ShouldQueue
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
        $albums = Album::query()->withoutGlobalScopes()
            ->where('status', AlbumStatusEnum::NEW)
            ->where('created_at', '<=', Carbon::now()->subDay())
            ->get();

        foreach ($albums as $album) {
            if (Storage::disk('musics')->exists("musics/{$album->id}"))
                Storage::disk('musics')->deleteDir("musics/{$album->id}");
            $album->forceDelete();
        }
    }
}
