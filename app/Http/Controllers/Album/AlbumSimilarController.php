<?php

namespace App\Http\Controllers\Album;

use App\Http\Controllers\Controller;
use App\Http\Resources\Album\AlbumIndexResource;
use App\Models\Album;
use Illuminate\Http\Request;

class AlbumSimilarController extends Controller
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
        $albumTag = $album->tags()->first();
        $albums = $albumTag ? $albumTag->albums()->orderBy('created_at', 'desc')->limit(8)->get() : [];
        return AlbumIndexResource::collection($albums);
    }
}
