<?php

namespace App\Http\Resources\Admin\Slide;

use Illuminate\Http\Resources\Json\JsonResource;

class SlideShowResource extends JsonResource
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
            "image"      => $this->getImage(),
            "link"       => $this->link,
            "order"      => $this->order,
            "updated_at" => $this->updated_at,
            "created_at" => $this->created_at,
        ];
    }
}
