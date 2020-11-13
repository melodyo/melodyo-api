<?php

namespace App\Http\Resources\Admin\Slide;

use App\Models\Slide;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class SlideIndexResource
 *
 * @package App\Http\Resources\Admin\Slide
 *
 * @mixin Slide
 */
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
            'id'         => $this->id,
            'link'       => $this->link,
            'image'      => $this->image,
            'blurhash'   => $this->blurhash,
            'order'      => $this->order,
            'updated_at' => $this->updated_at,
            'created_at' => $this->created_at,
        ];
    }
}
