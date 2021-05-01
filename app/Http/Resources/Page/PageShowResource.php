<?php

namespace App\Http\Resources\Page;

use App\Models\Page;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Widget\WidgetIndexResource;

/**
 * Class PageShowResource
 * @package App\Http\Resources\Page
 *
 * @mixin Page
 */
class PageShowResource extends JsonResource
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
            "id"         => $this->id,
            "slug"       => $this->slug,
            "title"      => $this->title,
            "content"    => $this->content,
            "created_at" => $this->created_at,
            "updated_at" => $this->updated_at,
            'widgets'    => WidgetIndexResource::collection($this->whenLoaded('widgets')),
        ];
    }
}
