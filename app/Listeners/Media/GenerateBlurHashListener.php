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
        $file = Image::make(file_get_contents($event->media->getPath()));
        $blurhash = BlurHash::encode($file);
        $event->media->update(['blurhash' => $blurhash]);
    }
}
