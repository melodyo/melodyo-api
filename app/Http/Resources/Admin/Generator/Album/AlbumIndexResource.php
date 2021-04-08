<?php

namespace App\Http\Resources\Admin\Generator\Album;

use Illuminate\Http\Resources\Json\JsonResource;

class AlbumIndexResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return parent::toArray($request);
    }
}
