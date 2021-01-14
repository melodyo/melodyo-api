<?php

namespace App\Http\Controllers\Artist;

use App\Models\Artist;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Resources\Album\AlbumIndexResource;
use App\Http\Requests\Artist\ArtistAlbumsRequest;

class ArtistAlbumsController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param ArtistAlbumsRequest $request
     * @param Artist $artist
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(ArtistAlbumsRequest $request, Artist $artist)
    {
        $albums = QueryBuilder::for($artist->albums()->with('likes'))
            ->allowedSorts('name_en', 'name_fa', 'star', 'released_at')
            ->defaultSort('-released_at')
            ->allowedFilters('id')
            ->paginate();

        return AlbumIndexResource::collection($albums);
    }
}
