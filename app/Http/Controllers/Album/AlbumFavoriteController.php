<?php

namespace App\Http\Controllers\Album;

use Auth;
use App\Models\Album;
use App\Http\Controllers\Controller;
use App\Http\Requests\Album\AlbumFavoriteRequest;

class AlbumFavoriteController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param AlbumFavoriteRequest $request
     * @param Album $album
     * @return void
     */
    public function __invoke(AlbumFavoriteRequest $request, Album $album)
    {
        return $album->favorites()->create(['user_id' => Auth::id()]);
    }
}
