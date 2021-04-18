<?php

namespace App\Http\Resources\Tag;

use App\Models\Tag;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class TagIndexResource
 * @package App\Http\Resources\Tag
 *
 * @mixin Tag
 */
class TagIndexResource extends JsonResource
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
            'id'          => $this->id,
            'category_id' => $this->category_id,
            'name'        => $this->name,
            'famous'      => $this->famous,
            'is_liked'    => $this->isLiked(),
            'image'       => $this->getImage(),
        ];
    }
}
