<?php

namespace App\Http\Controllers\Comment;

use Lang;
use App\Models\Comment;
use App\Http\Controllers\Controller;
use App\Http\Requests\Comment\CommentDeleteRequest;

class CommentDeleteController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param CommentDeleteRequest $request
     * @param Comment $comment
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(CommentDeleteRequest $request, Comment $comment)
    {
        $comment->delete();

        return response()->json([
            'message' => Lang::get('messages.comment.delete')
        ], 202);
    }
}
