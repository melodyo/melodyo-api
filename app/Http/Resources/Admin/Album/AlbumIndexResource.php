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
            "image"        => $this->getImage(),
            'name_en'      => $this->name_en,
            'name_fa'      => $this->name_fa,
            'musics_count' => $this->musics_count,
            'status'       => $this->status,
            'updated_at'   => $this->updated_at,
            'created_at'   => $this->created_at,
        ];
    }

}
