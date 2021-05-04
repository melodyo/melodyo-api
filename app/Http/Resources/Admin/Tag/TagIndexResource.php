<?php

namespace App\Http\Resources\Admin\Tag;

use App\Models\Tag;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Admin\Category\CategoryIndexResource;

/**
 * Class TagIndexResource
 * @package App\Http\Resources\Admin\Tag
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
     */
    public function toArray($request)
    {
        return [
            "id"          => $this->id,
            "category_id" => $this->category_id,
            "slug"        => $this->slug,
            "name_fa"     => $this->name_fa,
            "name_en"     => $this->name_en,
            "active"      => $this->active,
            "famous"      => $this->famous,
            "image"       => $this->getImage(),
            "created_at"  => $this->created_at,
            "updated_at"  => $this->updated_at,
            "category"    => CategoryIndexResource::make($this->whenLoaded('category')),
        ];
    }
}
