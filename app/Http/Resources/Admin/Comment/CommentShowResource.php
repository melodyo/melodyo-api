<?php

namespace App\Http\Resources\Admin\Comment;

use App\Http\Resources\User\UserShowResource;
use App\Models\Comment;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class CommentShowResource
 * @package App\Http\Resources\Admin\Comment
 *
 * @mixin Comment
 */
class CommentShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            "id"               => $this->id,
            "user_id"          => $this->user_id,
            "parent_id"        => $this->parent_id,
            "commentable_type" => $this->commentable_type,
            "commentable_id"   => $this->commentable_id,
            "description"      => $this->description,
            "status"           => $this->status,
            "created_at"       => $this->created_at,
            "updated_at"       => $this->updated_at,
            "user"             => UserShowResource::make($this->whenLoaded('user')),
        ];
    }
}
