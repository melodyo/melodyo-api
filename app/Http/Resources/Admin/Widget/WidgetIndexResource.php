<?php

namespace App\Http\Resources\Admin\Widget;

use App\Models\Widget;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class WidgetIndexResource
 * @package App\Http\Resources\Admin\Widget
 *
 * @mixin Widget
 */
class WidgetIndexResource extends JsonResource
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
            'title'      => $this->title,
            'page_id'    => $this->page_id,
            'type'       => $this->type,
            'style'      => $this->style,
            'query'      => $this->query,
            'order'      => $this->order,
            'lang'       => $this->lang,
            'updated_at' => $this->updated_at,
            'created_at' => $this->created_at,
        ];
    }
}
