<?php

namespace App\Http\Resources\Category;

use App\Http\Resources\Tag\TagIndexResource;
use App\Models\Category;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class CategoryIndexResource
 * @package App\Http\Resources\Category
 *
 * @mixin Category
 */
class CategoryIndexResource extends JsonResource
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
            'slug'    => $this->slug,
            'name_fa' => $this->name_fa,
            'name_en' => $this->name_en,
            'tags'    => TagIndexResource::collection($this->whenLoaded('tags'))
        ];
    }
}
