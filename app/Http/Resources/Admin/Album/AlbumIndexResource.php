<?php

namespace App\Http\Resources\Admin\Album;

use App\Models\Album;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class AlbumIndexResource
 *
 * @property int musics_count
 * @package App\Http\Resources\Admin\Album
 *
 * @mixin Album
 */
class AlbumIndexResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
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
            'tracks_count' => $this->musics_count,
            'star'         => $this->star,
            'active'       => $this->active,
        ];
    }

}
