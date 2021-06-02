<?php

namespace App\Http\Controllers\Comment;

use Auth;
use App\Models\Comment;
use App\Http\Controllers\Controller;
use App\Enums\Comment\CommentStatusEnum;
use App\Http\Requests\Comment\CommentShowRequest;
use App\Http\Resources\Comment\CommentShowResource;

class CommentShowController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param CommentShowRequest $request
     * @param Comment $comment
     * @return CommentShowResource
     */
    public function __invoke(CommentShowRequest $request, Comment $comment)
    {
        $comment
            ->loadCount('likes')
            ->load(['children' => function ($query) {
                $query
                    ->where('status', CommentStatusEnum::ACCEPTED)
                    ->orWhere('user_id', Auth::id());
            }]);

        return CommentShowResource::make($comment);
    }
}
