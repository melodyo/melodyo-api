<?php

namespace App\Http\Resources\Album;

use App\Models\Album;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Music\MusicIndexResource;
use App\Http\Resources\Artist\ArtistIndexResource;

/**
 * Class AlbumShowResource
 * @property integer musics_count
 * @package App\Http\Resources\Album
 *
 * @mixin Album
 */
class AlbumShowResource extends JsonResource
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
            "id"           => $this->id,
            "image"        => $this->getFirstMediaUrl('albums'),
            "blurhash"     => 'U98E*$V?h|xF00n#X:Sgu5W-a1V?~Cjbxst7',
            'slug'         => $this->slug,
            'name'         => $this->name,
            'subtitle'     => $this->subtitle,
            'tracks_count' => $this->musics_count,
            'star'         => $this->star,
            'length'       => $this->length,
            'description'  => $this->description,
            'released_at'  => $this->released_at ? $this->released_at->format('Y-m-d') : null,
            'is_favorite'  => $this->checkExistsLike(),
            "artists"      => ArtistIndexResource::collection($this->whenLoaded('artists')),
            "musics"       => MusicIndexResource::collection($this->whenLoaded('musics')),
        ];
    }
}
