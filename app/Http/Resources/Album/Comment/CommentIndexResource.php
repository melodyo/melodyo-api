<?php

namespace App\Http\Resources\Album\Comment;

use App\Models\Comment;
use App\Http\Resources\User\UserShowResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class CommentIndexResource
 * @package App\Http\Resources\Album\Comment
 *
 * @mixin Comment
 */
class CommentIndexResource extends JsonResource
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
            "id"          => $this->id,
            "user_id"     => $this->user_id,
            "description" => $this->description,
            "created_at"  => $this->created_at,
            "updated_at"  => $this->updated_at,
            "user"        => UserShowResource::make($this->whenLoaded('user')),
        ];
    }
}
