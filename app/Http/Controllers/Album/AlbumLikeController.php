<?php

namespace App\Http\Controllers\Album;

use Auth;
use App\Models\Album;
use App\Http\Controllers\Controller;
use App\Http\Requests\Album\AlbumLikeRequest;

class AlbumLikeController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param AlbumLikeRequest $request
     * @param Album $album
     * @return void
     */
    public function __invoke(AlbumLikeRequest $request, Album $album)
    {
        return $album->favorites()->create(['user_id' => Auth::id()]);
    }
}
