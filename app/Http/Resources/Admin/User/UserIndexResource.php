<?php

namespace App\Http\Resources\Admin\User;

use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class UserIndexResource
 * @package App\Http\Resources\Admin\User
 *
 * @mixin User
 */
class UserIndexResource extends JsonResource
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
            "email"             => $this->email,
            "provider"          => $this->provider,
            "email_verified_at" => $this->email_verified_at,
            "created_at"        => $this->created_at,
            "updated_at"        => $this->updated_at,
            "image"             => $this->getImage(),
        ];
    }
}
