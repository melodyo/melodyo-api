<?php

namespace App\Http\Controllers\Admin\Tag;

use App\Http\Resources\Admin\Tag\TagShowResource;
use Lang;
use App\Models\Tag;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Tag\TagStoreRequest;

class TagStoreController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(TagStoreRequest $request)
    {
        $tag = Tag::create($request->validated());
        return response()->json([
            'data'    => TagShowResource::make($tag),
            'message' => Lang::get(Lang::get('messages.tag.created'))
        ], 201);
    }
}
