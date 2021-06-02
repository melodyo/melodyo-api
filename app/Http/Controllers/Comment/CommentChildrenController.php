<?php

namespace App\Http\Controllers\Comment;

use Auth;
use App\Models\Comment;
use App\Http\Controllers\Controller;
use App\Enums\Comment\CommentStatusEnum;
use App\Http\Resources\Comment\CommentIndexResource;
use App\Http\Requests\Comment\CommentChildrenRequest;

class CommentChildrenController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param Comment $comment
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(CommentChildrenRequest $request, Comment $comment)
    {
        $comments = $comment->children()
            ->whereNested(function ($query) {
                $query
                    ->where('status', CommentStatusEnum::ACCEPTED)
                    ->orWhere('user_id', Auth::id());
            })
            ->with('user.info')
            ->withCount('likes', 'children')
            ->orderByDesc('id')
            ->paginate();

        return CommentIndexResource::collection($comments);
    }
}
