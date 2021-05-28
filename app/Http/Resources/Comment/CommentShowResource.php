<?php

namespace App\Http\Resources\Comment;

use App\Models\Comment;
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
            "id"         => $this->id,
            "parent_id"  => $this->parent_id,
            "status"     => $this->status,
            "message"    => $this->message,
            "updated_at" => $this->updated_at,
            "created_at" => $this->created_at,
            'children' => CommentShowResource::collection($this->whenLoaded('children'))
        ];
    }
}
