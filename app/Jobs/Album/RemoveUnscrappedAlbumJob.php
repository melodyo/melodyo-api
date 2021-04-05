<?php

namespace App\Jobs\Album;

use Carbon\Carbon;
use App\Models\Album;
use Illuminate\Bus\Queueable;
use App\Scopes\Album\StatusScope;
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
        $albums = Album::query()
            ->withoutGlobalScope(StatusScope::class)
            ->where('status', AlbumStatusEnum::NEW)
            ->where('created_at', '<=', Carbon::now()->subHours(3))
            ->get();

        foreach ($albums as $album) {
            $album->forceDelete();
        }
    }
}
