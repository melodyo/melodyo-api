<?php

namespace App\Http\Resources\Admin\User;

use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class UserShowResource
 * @package App\Http\Resources\Admin\User
 *
 * @mixin User
 */
class UserShowResource extends JsonResource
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
            "provider_id"       => $this->provider_id,
            "email_verified_at" => $this->email_verified_at,
            "created_at"        => $this->created_at,
            "updated_at"        => $this->updated_at,
            "image"             => $this->getImage(),
            "info"              => $this->info,
        ];
    }
}
