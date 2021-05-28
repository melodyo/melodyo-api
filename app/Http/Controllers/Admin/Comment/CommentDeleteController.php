<?php

namespace App\Http\Controllers\Admin\Comment;

use Lang;
use App\Models\Comment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CommentDeleteController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param Comment $comment
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(Request $request, Comment $comment)
    {
        $comment->delete();

        return response()->json([
            'message' => Lang::get('messages.comment.delete')
        ], 202);
    }
}
