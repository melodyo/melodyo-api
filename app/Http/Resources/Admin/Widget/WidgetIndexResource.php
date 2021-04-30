<?php

namespace App\Http\Resources\Admin\Widget;

use Illuminate\Http\Resources\Json\JsonResource;

class WidgetIndexResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return parent::toArray($request);
    }
}
