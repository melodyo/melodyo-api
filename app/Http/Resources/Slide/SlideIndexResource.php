<?php

namespace App\Http\Resources\Slide;

use App\Models\Slide;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class SlideIndexResource
 * @package App\Http\Resources\Slide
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
            'link'  => $this->link,
            'image' => $this->getImage(),
            'order' => $this->order,
            'group' => $this->group,
        ];
    }
}
