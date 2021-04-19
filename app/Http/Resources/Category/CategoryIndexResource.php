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
            'id'    => $this->id,
            'name'  => $this->name,
            'color' => $this->color,
            'image' => $this->getImage(),
            'tags'  => TagIndexResource::collection($this->whenLoaded('tags'))
        ];
    }
}
