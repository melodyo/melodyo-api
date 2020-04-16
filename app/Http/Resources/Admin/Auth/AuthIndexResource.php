<?php

namespace App\Http\Resources\Admin\Auth;

use App\Models\Admin;
use Illuminate\Http\Resources\Json\JsonResource;


/**
 * Class AuthIndexResource
 * @package App\Http\Resources\Admin\Auth
 *
 * @mixin Admin
 */
class AuthIndexResource extends JsonResource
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
            "id"    => $this->id,
            "name"  => $this->name,
            "email" => $this->email,
        ];
    }
}
