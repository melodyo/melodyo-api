<?php

namespace App\Http\Resources\User\Info;

use Illuminate\Http\Resources\Json\JsonResource;

class UserInfoIndexResource extends JsonResource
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
