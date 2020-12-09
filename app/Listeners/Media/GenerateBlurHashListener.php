<?php

namespace App\Listeners\Media;

use Intervention\Image\Facades\Image;
use Bepsvpt\Blurhash\Facades\BlurHash;

class GenerateBlurHashListener
{

    /**
     * Handle the event.
     *
     * @param object $event
     * @return void
     */
    public function handle($event)
    {
        logger($event->media->getPath());
        $blurhash = BlurHash::encode($event->media->getPath());
        $event->media->update(['blurhash' => $blurhash]);
    }
}
