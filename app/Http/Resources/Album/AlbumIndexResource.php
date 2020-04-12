<?php

namespace App\Http\Resources\Album;

use App\Models\Album;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Music\MusicIndexResource;
use App\Http\Resources\Artist\ArtistIndexResource;

/**
 * Class AlbumIndexResource
 * @property integer musics_count
 * @package App\Http\Resources\Album
 *
 * @mixin Album
 */
class AlbumIndexResource extends JsonResource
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
            "cover"       => $this->imageUrl('cover'),
            'slug'        => $this->slug,
            'name_en'     => $this->name_en,
            'name_fa'     => $this->name_fa,
            'track_count' => $this->musics_count,
            'star'        => $this->star,
            'is_favorite' => $this->checkExistsFavorite(),
            "artists"     => ArtistIndexResource::collection($this->whenLoaded('artists')),
            "musics"      => MusicIndexResource::collection($this->whenLoaded('musics')),
        ];
    }
}
