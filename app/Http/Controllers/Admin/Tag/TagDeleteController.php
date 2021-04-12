<?php

namespace App\Http\Controllers\Admin\Tag;

use Lang;
use App\Models\Tag;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Tag\TagDeleteRequest;

class TagDeleteController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param TagDeleteRequest $request
     * @param Tag $tag
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function __invoke(TagDeleteRequest $request, Tag $tag)
    {
        if ($tag->albums()->count())
            return response()->json([
                'message' => Lang::get('messages.tag.deleted.not_accepted')
            ], 403);

        $tag->delete();
        return response()->json([
            'message' => Lang::get('messages.tag.deleted.accepted')
        ], 202);
    }
}
