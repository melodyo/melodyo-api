<?php

namespace App\Http\Resources\User;

use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class UserIndexResource
 * @package App\Http\Resources\User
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
     * @throws \QCod\ImageUp\Exceptions\InvalidUploadFieldException
     */
    public function toArray($request)
    {

        return array_merge(
            [
                "id"                => $this->id,
                "email"             => $this->email,
                "image"             => $this->getImage(),
                "email_verified_at" => $this->email_verified_at,
            ],
            $this->info->mapWithKeys(function ($item) {
                return [
                    $item->key => $item->value
                ];
            })->toArray()
        );
    }
}
