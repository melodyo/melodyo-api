<?php

namespace App\Http\Controllers\Album\Music;

use App\Http\Controllers\Controller;
use App\Http\Resources\Music\MusicIndexResource;
use App\Models\Album;
use Illuminate\Http\Request;

class AlbumMusicController extends Controller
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
        $musics = $album->musics()
            ->with('likes')
            ->paginate();

        return MusicIndexResource::collection($musics);
    }
}
