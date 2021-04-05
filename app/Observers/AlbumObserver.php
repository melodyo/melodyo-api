<?php

namespace App\Observers;

use Storage;
use App\Models\Album;

class AlbumObserver
{
    /**
     * Handle the Album "created" event.
     *
     * @param  \App\Models\Album  $album
     * @return void
     */
    public function created(Album $album)
    {
        //
    }

    /**
     * Handle the Album "updated" event.
     *
     * @param  \App\Models\Album  $album
     * @return void
     */
    public function updated(Album $album)
    {
        //
    }

    /**
     * Handle the Album "deleted" event.
     *
     * @param  \App\Models\Album  $album
     * @return void
     */
    public function deleted(Album $album)
    {
        if (Storage::disk('musics')->exists("musics/{$album->id}"))
            Storage::disk('musics')->deleteDir("musics/{$album->id}");
    }

    /**
     * Handle the Album "restored" event.
     *
     * @param  \App\Models\Album  $album
     * @return void
     */
    public function restored(Album $album)
    {
        //
    }

    /**
     * Handle the Album "force deleted" event.
     *
     * @param  \App\Models\Album  $album
     * @return void
     */
    public function forceDeleted(Album $album)
    {
        if (Storage::disk('musics')->exists("musics/{$album->id}"))
            Storage::disk('musics')->deleteDir("musics/{$album->id}");
    }
}
