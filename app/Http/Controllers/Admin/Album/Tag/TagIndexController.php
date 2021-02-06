<?php

namespace App\Http\Controllers\Admin\Album\Tag;

use App\Models\Album;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Tag\TagIndexResource;

class TagIndexController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param Album $album
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(Request $request, Album $album)
    {
        return TagIndexResource::collection($album->tags()->withoutGlobalScopes()->get());
    }
}
