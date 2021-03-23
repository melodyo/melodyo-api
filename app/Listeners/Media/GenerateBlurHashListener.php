<?php

namespace App\Listeners\Media;

use Storage;
use Bepsvpt\Blurhash\Facades\BlurHash;

class GenerateBlurHashListener
{

    /**
     * Handle the event.
     *
     * @param object $event
     * @return void
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function handle($event)
    {
        if (!Storage::disk($event->media->disk)->exists($event->media->getPath())) return;
        $image = Storage::disk($event->media->disk)->get($event->media->getPath());
        $blurhash = BlurHash::encode($image);
        $event->media->update(['blurhash' => $blurhash]);
    }
}
