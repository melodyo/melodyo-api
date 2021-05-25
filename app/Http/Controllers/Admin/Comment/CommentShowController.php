<?php

namespace App\Http\Controllers\Admin\Comment;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Comment\CommentShowRequest;
use App\Http\Resources\Admin\Comment\CommentShowResource;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentShowController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param CommentShowRequest $request
     * @param Comment $comment
     * @return CommentShowResource
     */
    public function __invoke(CommentShowRequest $request, Comment $comment): CommentShowResource
    {
        return CommentShowResource::make($comment->load('user'));
    }
}
