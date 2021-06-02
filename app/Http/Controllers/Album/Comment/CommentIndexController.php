<?php

namespace App\Http\Controllers\Album\Comment;

use App\Models\Album;
use App\Http\Controllers\Controller;
use App\Http\Requests\Album\Comment\CommentIndexRequest;
use App\Http\Resources\Album\Comment\CommentIndexResource;

class CommentIndexController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param CommentIndexRequest $request
     * @param Album $album
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(CommentIndexRequest $request, Album $album)
    {
        $comments = $album
            ->comments()
            ->whereNull('parent_id')
            ->with('user.info')
            ->withCount('likes')
            ->orderByDesc('id')
            ->paginate();

        return CommentIndexResource::collection($comments);
    }
}
