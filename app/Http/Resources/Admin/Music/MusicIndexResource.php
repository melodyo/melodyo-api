<?php

namespace App\Http\Resources\Admin\Music;

use Illuminate\Http\Resources\Json\JsonResource;

class MusicIndexResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            "id"           => $this->id,
            'path'         => $this->imageUrl('path'),
            'title'        => $this->title,
            'track_number' => $this->track_number,
            'length'       => $this->length,
            'size'         => $this->size,
        ];
    }
}
