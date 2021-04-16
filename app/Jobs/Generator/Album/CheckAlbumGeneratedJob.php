<?php

namespace App\Jobs\Generator\Album;

use Storage;
use App\Models\Album;
use App\Scopes\ActiveScope;
use Illuminate\Bus\Queueable;
use App\Enums\Album\AlbumStatusEnum;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CheckAlbumGeneratedJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of seconds the job can run before timing out.
     *
     * @var int
     */
    public $timeout = 360;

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
        // TODO: Optimize this job
        $sources = $this->album->musicSources()
            ->where('size', 0)
            ->get();

        foreach ($sources as $source) {
            if (!Storage::disk('musics')->exists($source->path)) continue;
            $size = Storage::disk('musics')->size($source->path);
            $source->update(['size' => $size]);
        }

        $musics = $this->album->musics()
            ->withoutGlobalScope(ActiveScope::class)
            ->with('sources')
            ->get();

        if ($musics->count() === 0) return;

        foreach ($musics as $music) {
            if (!$music->sources()->where('size', 0)->exists())
                $music->update(['active' => 1]);
        }

        $isActiveAllMusics = $this->album->musics()
            ->withoutGlobalScope(ActiveScope::class)
            ->where('active', 0)
            ->exists();

        if (!$isActiveAllMusics)
            $this->album->update(['status' => AlbumStatusEnum::GENERATED]);
    }
}
