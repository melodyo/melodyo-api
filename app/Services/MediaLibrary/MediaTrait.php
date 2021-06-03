<?php

namespace App\Services\MediaLibrary;

use Spatie\Image\Manipulations;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

trait MediaTrait
{
    use InteractsWithMedia;

    protected $mediaConversionSizes = [
        'sm' => 100,
        'md' => 250,
        'lg' => 500,
    ];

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
        $this->addMediaConversion('sm')
            ->fit(Manipulations::FIT_MAX, $this->mediaConversionSizes['sm'], $this->mediaConversionSizes['sm'])
            ->keepOriginalImageFormat()
            ->queued();
        $this->addMediaConversion('md')
            ->fit(Manipulations::FIT_MAX, $this->mediaConversionSizes['md'], $this->mediaConversionSizes['md'])
            ->keepOriginalImageFormat()
            ->queued();
        $this->addMediaConversion('lg')
            ->fit(Manipulations::FIT_MAX, $this->mediaConversionSizes['lg'], $this->mediaConversionSizes['lg'])
            ->keepOriginalImageFormat()
            ->queued();
    }
}
