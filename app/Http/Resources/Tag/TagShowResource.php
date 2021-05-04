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
            "name"        => $this->name,
            'famous'      => $this->famous,
            'is_liked'    => $this->isLiked(),
            'image'       => $this->getImage(),
            'description' => $this->description,
            "albums"      => AlbumIndexResource::collection($this->whenLoaded('albums')),
        ];
    }
}
