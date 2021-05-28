<?php

namespace App\Http\Resources\PlayList;

use App\Models\PlayList;
use App\Http\Resources\User\UserPublicResource;
use App\Http\Resources\Music\MusicIndexResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class PlayListIndexResource
 * @package App\Http\Resources\PlayList
 *
 * @mixin PlayList
 */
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
            "image"      => $this->getImage(),
            "visibility" => $this->visibility,
            "updated_at" => $this->updated_at,
            "created_at" => $this->created_at,
            "is_liked"   => $this->isLiked(),
            "user"       => UserPublicResource::make($this->whenLoaded('user')),
            "musics"     => MusicIndexResource::collection($this->whenLoaded('musics')),
        ];
    }
}
