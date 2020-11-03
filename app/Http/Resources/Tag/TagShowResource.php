<?php

namespace App\Http\Resources\Tag;

use App\Http\Resources\Album\AlbumIndexResource;
use App\Models\Tag;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class TagShowResource
 * @package App\Http\Resources\Tag
 *
 * @mixin Tag
 */
class TagShowResource extends JsonResource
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
            "category_id" => $this->category_id,
            "image"       => $this->imageUrl('image'),
            "blurhash"    => 'U98E*$V?h|xF00n#X:Sgu5W-a1V?~Cjbxst7',
            "slug"        => $this->slug,
            "name"        => $this->name,
            "description" => $this->description,
            "albums"      => AlbumIndexResource::collection($this->whenLoaded('albums')),
        ];
    }
}
