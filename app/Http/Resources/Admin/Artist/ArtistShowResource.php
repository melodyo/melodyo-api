<?php

namespace App\Http\Resources\Admin\Artist;

use App\Models\Artist;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class ArtistIndexResource
 *
 * @package App\Http\Resources\v1\Artist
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
            "id"         => $this->id,
            'slug'       => $this->slug,
            'active'     => $this->active,
            "image"      => $this->getImage(),
            'name_fa'    => $this->name_fa,
            'name_en'    => $this->name_en,
            'bio'        => $this->bio,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
