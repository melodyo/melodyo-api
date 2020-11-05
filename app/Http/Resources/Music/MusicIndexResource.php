<?php

namespace App\Http\Resources\Music;

use App\Http\Resources\Music\Source\MusicSourceIndexResource;
use App\Models\Music;
use App\Http\Resources\Album\AlbumIndexResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class MusicIndexResource
 * @package App\Http\Resources\Music
 *
 * @mixin Music
 */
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
            'title'        => $this->title,
            'track_number' => $this->track_number,
            'duration'     => $this->duration,
            'is_favorite'  => $this->checkExistsLike(),
            'album'        => AlbumIndexResource::make($this->whenLoaded('album')),
            'sources'      => MusicSourceIndexResource::collection($this->whenLoaded('sources')),
        ];
    }
}
