<?php

namespace App\Http\Resources\Album;

use App\Models\Album;
use App\Http\Resources\Tag\TagIndexResource;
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
            "image"        => $this->getImage(),
            'name'         => $this->name,
            'subtitle'     => $this->subtitle,
            'musics_count' => $this->musics_count,
            'star'         => 5,
            'length'       => $this->length,
            'description'  => $this->description,
            'released_at'  => $this->released_at ? $this->released_at->format('Y-m-d') : null,
            'is_liked'     => $this->isLiked(),
            'likes_count'  => $this->likes_count ?? 0,
            "tags"         => TagIndexResource::collection($this->whenLoaded('tags')),
            "musics"       => MusicIndexResource::collection($this->whenLoaded('musics')),
            "artists"      => ArtistIndexResource::collection($this->whenLoaded('artists')),
        ];
    }
}
