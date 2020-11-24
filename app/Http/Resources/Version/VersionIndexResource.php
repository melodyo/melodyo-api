<?php

namespace App\Http\Resources\Version;

use Lang;
use Illuminate\Http\Resources\Json\JsonResource;

class VersionIndexResource extends JsonResource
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
            'status' => $this->resource,
            'message' => Lang::get('messages.version.message.' . $this->resource)
        ];
    }
}
