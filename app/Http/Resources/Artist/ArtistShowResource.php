<?php

namespace App\Http\Resources\Artist;

use App\Models\Artist;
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
            'name_fa'     => $this->name_fa,
            'name_en'     => $this->name_en,
            'bio'         => $this->bio,
            'is_favorite' => $this->checkExistsFavorite(),
            'albums'      => AlbumIndexResource::collection($this->whenLoaded('albums'))
        ];
    }
}
