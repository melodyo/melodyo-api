<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Resources\Json\JsonResource;

class UserShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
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
