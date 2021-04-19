<?php

namespace App\Http\Resources\Admin\Category;

use App\Http\Resources\Admin\Tag\TagIndexResource;
use App\Models\Category;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class CategoryShowResource
 * @package App\Http\Resources\Admin\Category
 *
 * @mixin Category
 */
class CategoryShowResource extends JsonResource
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
            'id'         => $this->id,
            'name_en'    => $this->name_en,
            'name_fa'    => $this->name_fa,
            'active'     => $this->active,
            'color'      => $this->color,
            'image'      => $this->getImage(),
            'tags'       => TagIndexResource::collection($this->whenLoaded('tags')),
            'updated_at' => $this->updated_at,
            'created_at' => $this->created_at,
        ];
    }
}
