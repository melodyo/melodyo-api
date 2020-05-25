<?php

namespace App\Http\Resources\Artist;

use App\Models\Artist;
use App\Http\Resources\Album\AlbumIndexResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class ArtistShowResource
 * @package App\Http\Resources\Artist
 *
 * @mixin Artist
 */
class ArtistShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     * @throws \QCod\ImageUp\Exceptions\InvalidUploadFieldException
     */
    public function toArray($request)
    {
        return [
            "id"          => $this->id,
            "avatar"      => $this->imageUrl('avatar'),
            'name'        => $this->name,
            'bio'         => $this->bio,
            'is_favorite' => $this->checkExistsLike(),
            'albums'      => AlbumIndexResource::collection($this->whenLoaded('albums'))
        ];
    }
}
