<?php

namespace App\Http\Resources\Widget;

use App\Models\Widget;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class WidgetIndexResource
 * @package App\Http\Resources\Widget
 *
 * @mixin Widget
 */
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
        return [
            'id'         => $this->id,
            'title'      => $this->title,
            'page_id'    => $this->page_id,
            'order'      => $this->order,
            'type'       => $this->type,
            'style'      => $this->style,
            'query'      => $this->query,
            'updated_at' => $this->updated_at,
        ];
    }
}
