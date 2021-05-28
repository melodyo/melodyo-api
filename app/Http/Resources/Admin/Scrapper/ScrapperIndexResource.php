<?php

namespace App\Http\Resources\Admin\Scrapper;

use App\Models\Scrapper;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class ScrapperIndexResource
 * @package App\Http\Resources\Admin\Scrapper
 *
 * @mixin Scrapper
 */
class ScrapperIndexResource extends JsonResource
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
            "id"                => $this->id,
            "scrapperable_type" => $this->scrapperable_type,
            "scrapperable_id"   => $this->scrapperable_id,
            "url"               => $this->url,
            "status"            => $this->status,
            "created_at"        => $this->created_at,
            "updated_at"        => $this->updated_at,
        ];
    }
}
