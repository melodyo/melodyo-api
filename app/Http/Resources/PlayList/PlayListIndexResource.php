<?php

namespace App\Http\Resources\PlayList;

use Illuminate\Http\Resources\Json\JsonResource;

class PlayListIndexResource extends JsonResource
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
            "name"       => $this->name,
            "user_id"    => $this->user_id,
            "shareable"  => $this->shareable,
            "updated_at" => $this->updated_at,
            "created_at" => $this->created_at,
        ];
    }
}
