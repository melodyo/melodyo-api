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
     * @return \Illuminate\Database\Eloquent\Model
     */
    public function __invoke(AlbumLikeRequest $request, Album $album)
    {
        return $request->like
            ? $album->likes()->firstOrCreate(['user_id' => Auth::id()])
            : $album->likes()->where('user_id', Auth::id())->delete();
    }
}
