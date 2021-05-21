<?php

namespace App\Http\Controllers\Album\Comment;

use Auth;
use Lang;
use App\Models\Album;
use App\Http\Controllers\Controller;
use App\Http\Requests\Album\Comment\CommentStoreRequest;
use App\Http\Resources\Album\Comment\CommentShowResource;

class CommentStoreController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param CommentStoreRequest $request
     * @param Album $album
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(CommentStoreRequest $request, Album $album)
    {
        $comment = $album->comments()->create(
            array_merge($request->validated(), ['user_id' => Auth::id()])
        );

        return response()->json([
            'data'    => CommentShowResource::make($comment),
            'message' => Lang::get('messages.album.comments.created'),
        ]);
    }
}
