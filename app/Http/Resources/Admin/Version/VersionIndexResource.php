<?php

namespace App\Http\Resources\Admin\Version;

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
            "id"         => $this->id,
            "name"       => $this->name,
            "code"       => $this->code,
            "type"       => $this->type,
            "updated_at" => $this->updated_at,
            "created_at" => $this->created_at,
        ];
    }
}
