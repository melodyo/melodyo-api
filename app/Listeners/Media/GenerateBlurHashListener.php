<?php

namespace App\Listeners\Media;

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
        if (!file_exists($event->media->getPath())) return;
        $image = file_get_contents($event->media->getPath());
        $blurhash = BlurHash::encode($image);
        $event->media->update(['blurhash' => $blurhash]);
    }
}
