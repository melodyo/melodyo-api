<?php

namespace App\Http\Controllers\Comment;

use App\Models\Comment;
use App\Http\Controllers\Controller;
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
        $comment->loadCount('likes', 'children');

        return CommentShowResource::make($comment);
    }
}
