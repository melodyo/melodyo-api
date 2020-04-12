<?php

namespace App\Http\Resources\Artist;

use App\Models\Artist;
use App\Http\Resources\Album\AlbumIndexResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class ArtistIndexResource
 * @package App\Http\Resources\Artist
 *
 * @mixin Artist
 */
class ArtistIndexResource extends JsonResource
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
            'name_fa'     => $this->name_fa,
            'name_en'     => $this->name_en,
            'is_favorite' => $this->checkExistsFavorite(),
            'albums'      => AlbumIndexResource::collection($this->whenLoaded('albums'))
        ];
    }
}
