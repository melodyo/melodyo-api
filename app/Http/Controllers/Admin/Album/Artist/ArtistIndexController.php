<?php

namespace App\Http\Controllers\Admin\Album\Artist;

use App\Models\Album;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\Artist\ArtistIndexResource;

class ArtistIndexController extends Controller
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
        return ArtistIndexResource::collection($album->artists);
    }
}
