<?php

namespace App\Http\Controllers\Admin\Tag;

use Lang;
use App\Models\Tag;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Tag\TagImageRequest;

class TagImageController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param TagImageRequest $request
     * @param Tag $tag
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(TagImageRequest $request, Tag $tag)
    {
        $tag
            ->addMediaFromRequest('image')
            ->toMediaCollection('image');

        return response()->json([
            'data'    => $tag->getFirstMediaUrl('image'),
            'message' => Lang::get('messages.tag.image')
        ], 200);
    }
}
