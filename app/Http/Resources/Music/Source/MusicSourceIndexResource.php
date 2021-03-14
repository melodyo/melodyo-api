<?php

namespace App\Http\Resources\Music\Source;

use Storage;
use App\Models\MusicSource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class MusicSourceIndexResource
 * @package App\Http\Resources\Music\Source
 *
 * @mixin MusicSource
 */
class MusicSourceIndexResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'bitrate' => $this->bitrate,
            'size'    => $this->size,
            'format'  => $this->format,
            'path'    => Storage::disk('musics')->url($this->path),
        ];
    }
}
