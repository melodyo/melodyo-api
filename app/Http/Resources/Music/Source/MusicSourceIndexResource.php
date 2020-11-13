<?php

namespace App\Http\Resources\Music\Source;

use Illuminate\Http\Resources\Json\JsonResource;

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
            'bitrate'    => $this->bitrate,
            'size'       => $this->size,
            'format'     => $this->format,
            'path'       => 'http://dl.gerama.ir/gerama/albums' . $this->path,
        ];
    }
}
