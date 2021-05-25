<?php

namespace App\Http\Controllers\Admin\Comment;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Comment\CommentUpdateRequest;
use App\Http\Resources\Admin\Comment\CommentShowResource;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentUpdateController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param CommentUpdateRequest $request
     * @param Comment $comment
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(CommentUpdateRequest $request, Comment $comment)
    {
        $comment->update($request->validated());

        return response()->json([
            'data' => CommentShowResource::make($comment),
            'message' => \Lang::get('messages.comment.update')
        ]);
    }
}
