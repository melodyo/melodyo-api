<?php

namespace App\Http\Controllers\Comment;

use Auth;
use Lang;
use App\Models\Comment;
use App\Http\Controllers\Controller;
use App\Http\Requests\Comment\CommentLikeRequest;

class CommentLikeController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param Comment $comment
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(CommentLikeRequest $request, Comment $comment)
    {
        $request->like
            ? $comment->likes()->firstOrCreate(['user_id' => Auth::id()])
            : $comment->likes()->where('user_id', Auth::id())->delete();

        return response()->json([
            'message' => Lang::get('messages.comment.' . ($request->like ? 'like' : 'dislike'))
        ]);
    }
}
