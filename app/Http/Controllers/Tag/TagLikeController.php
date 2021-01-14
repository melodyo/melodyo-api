<?php

namespace App\Http\Controllers\Tag;

use Auth;
use Lang;
use App\Models\Tag;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tag\TagLikeRequest;

class TagLikeController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param TagLikeRequest $request
     * @param Tag $tag
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(TagLikeRequest $request, Tag $tag)
    {
        $request->like
            ? $tag->likes()->firstOrCreate(['user_id' => Auth::id()])
            : $tag->likes()->where('user_id', Auth::id())->delete();

        return response()->json([
            'message' => Lang::get('messages.tag.' . ($request->like ? 'like' : 'dislike'))
        ]);
    }
}
