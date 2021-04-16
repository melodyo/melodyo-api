<?php

namespace App\Http\Controllers\Album;

use App\Models\Album;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Requests\Album\AlbumShowRequest;
use App\Http\Resources\Album\AlbumShowResource;

class AlbumShowController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param AlbumShowRequest $request
     * @param int $album
     * @return AlbumShowResource
     */
    public function __invoke(AlbumShowRequest $request, int $album)
    {
        $album = QueryBuilder::for(Album::query()->withCount('likes'))
            ->allowedIncludes('artists', 'musics.sources', 'comments', 'albums', 'tags')
            ->findOrFail($album);

        return AlbumShowResource::make($album);
    }
}
