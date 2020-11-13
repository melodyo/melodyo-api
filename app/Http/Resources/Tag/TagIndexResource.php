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
            'id'       => $this->id,
            'image'    => $this->imageUrl('image'),
            "blurhash" => 'U98E*$V?h|xF00n#X:Sgu5W-a1V?~Cjbxst7',
            'slug'     => $this->slug,
            'name'     => $this->name,
        ];
    }
}
