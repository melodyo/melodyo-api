<?php

namespace App\Listeners\Media;

use Bepsvpt\Blurhash\Facades\BlurHash;
use Illuminate\Contracts\Queue\ShouldQueue;

class GenerateBlurHashListener implements ShouldQueue
{

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
        $file = file_get_contents($event->media->getPath());
        $blurhash = BlurHash::encode($file);
        $event->media->update(['blurhash' => $blurhash]);
    }
}
