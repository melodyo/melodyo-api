<?php

namespace App\Http\Controllers\Admin\Comment;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Comment\CommentIndexRequest;
use App\Http\Resources\Admin\Comment\CommentIndexResource;
use App\Models\Comment;
use App\Scopes\Comment\StatusScope;
use Illuminate\Http\Request;

class CommentIndexController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param CommentIndexRequest $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(CommentIndexRequest $request)
    {
        $comments = Comment::query()
            ->withoutGlobalScope(StatusScope::class)
            ->with('user')
            ->paginate();
        return CommentIndexResource::collection($comments);
    }
}
