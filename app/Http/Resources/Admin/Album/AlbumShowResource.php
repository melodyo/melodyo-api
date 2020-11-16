<?php

namespace App\Http\Resources\Admin\Album;

use App\Models\Album;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class AlbumShowResource
 *
 * @property int musics_count
 * @package App\Http\Resources\Admin\Album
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
            'slug'         => $this->slug,
            'name_en'      => $this->name_en,
            'name_fa'      => $this->name_fa,
            'subtitle'     => $this->subtitle,
            'tracks_count' => $this->musics_count,
            'star'         => $this->star,
            'active'       => $this->active,
            'description'  => $this->description,
            'released_at'  => $this->released_at ? $this->released_at->format('Y-m-d') : null,
            "tags_id"      => $this->tags->pluck('id'),
            "artists_id"   => $this->artists->pluck('id'),
        ];
    }
}
