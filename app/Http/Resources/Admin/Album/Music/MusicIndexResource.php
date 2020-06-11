<?php

namespace App\Http\Resources\Admin\Album\Music;

use Illuminate\Http\Resources\Json\JsonResource;

class MusicIndexResource extends JsonResource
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
            "id"           => $this->id,
            "title"        => $this->title,
            'track_number' => $this->musics_number,
            'length'       => $this->length,
            'size'         => $this->size,
            'path'         => $this->fileUrl('path'),
            'active'       => $this->active,
        ];
    }
}
