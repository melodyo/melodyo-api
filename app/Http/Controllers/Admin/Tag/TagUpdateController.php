<?php

namespace App\Http\Controllers\Admin\Tag;

use Lang;
use App\Models\Tag;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Tag\TagUpdateRequest;

class TagUpdateController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param TagUpdateRequest $request
     * @param Tag $tag
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(TagUpdateRequest $request, Tag $tag)
    {
        $tag->update($request->validated());
        return response()->json(['message' => Lang::get('messages.tag.updated')]);
    }
}
