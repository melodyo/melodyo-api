<?php

namespace App\Services\MediaLibrary;

use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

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
        $this->addMediaCollection('image')->singleFile();
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('sm')->width(100)->queued();
        $this->addMediaConversion('md')->width(250)->queued();
        $this->addMediaConversion('lg')->width(500)->queued();
    }
}
