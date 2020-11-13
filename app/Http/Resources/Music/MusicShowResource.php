<?php

namespace App\Http\Resources\Music;

use App\Models\Music;
use App\Http\Resources\Album\AlbumShowResource;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Music\Source\MusicSourceIndexResource;

/**
 * Class MusicShowResource
 * @package App\Http\Resources\Music
 *
 * @mixin Music
 */
class MusicShowResource extends JsonResource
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
            'path'         => env('FTP_URL') . $this->path,
            'title'        => $this->title,
            'track_number' => $this->track_number,
            'duration'     => $this->duration,
            'size'         => $this->size,
            'is_favorite'  => $this->checkExistsLike(),
            'album'        => AlbumShowResource::make($this->whenLoaded('album')),
            'sources'      => MusicSourceIndexResource::collection($this->whenLoaded('sources')),
        ];
    }
}
