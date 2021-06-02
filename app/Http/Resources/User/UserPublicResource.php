<?php

namespace App\Http\Resources\User;

use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class UserPublicResource
 * @package App\Http\Resources\User
 *
 * @mixin User
 */
class UserPublicResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return array_merge(
            [
                "id"         => $this->id,
                "image"      => $this->getImage(),
                "first_name" => null,
                "last_name"  => null,
            ],
            $this->info
                ->whereIn('key', ['first_name', 'last_name'])
                ->mapWithKeys(function ($item) {
                    return [$item->key => $item->value];
                })->toArray()
        );
    }
}
