<?php

namespace App\Http\Resources\Slide;

use Illuminate\Http\Resources\Json\JsonResource;

class SlideIndexResource extends JsonResource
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
            'link'     => $this->link,
            'image'    => $this->image,
            'blurhash' => $this->blurhash,
        ];
    }
}
