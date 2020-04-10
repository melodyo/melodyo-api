<?php

namespace App\Http\Resources\Tag;

use Illuminate\Http\Resources\Json\JsonResource;

class TagIndexResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id'      => $this->id,
            'cover'   => $this->imageUrl('cover'),
            'slug'    => $this->slug,
            'name_fa' => $this->name_fa,
            'name_en' => $this->name_en,
        ];
    }
}
