<?php

namespace App\Services\MediaLibrary;

use Spatie\MediaLibrary\InteractsWithMedia;

trait MediaTrait
{
    use InteractsWithMedia;

    public function getImage()
    {
        $media = $this->getFirstMedia('image');
        return $media
            ? [
                'src'      => $media->getUrl(),
                'blurhash' => $media->blurhash
            ]
            : null;
    }

    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('image')
            ->singleFile();
    }
}
