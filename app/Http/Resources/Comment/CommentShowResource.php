<?php

namespace App\Http\Resources\Comment;

use App\Models\Comment;
use App\Http\Resources\User\UserPublicResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class CommentShowResource
 * @package App\Http\Resources\Comment
 *
 * @mixin Comment
 */
class CommentShowResource extends JsonResource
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
            "id"             => $this->id,
            "user_id"        => $this->user_id,
            "parent_id"      => $this->parent_id,
            "status"         => $this->status,
            "message"        => $this->message,
            "updated_at"     => $this->updated_at,
            "created_at"     => $this->created_at,
            "is_liked"       => $this->isLiked(),
            "likes_count"    => $this->likes_count ?? 0,
            "children_count" => $this->children_count ?? 0,
            "user"           => UserPublicResource::make($this->whenLoaded('user')),
        ];
    }
}
