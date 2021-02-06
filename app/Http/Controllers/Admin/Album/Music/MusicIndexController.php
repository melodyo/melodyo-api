<?php

namespace App\Http\Controllers\Admin\Album\Music;

use App\Models\Album;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Requests\Admin\Album\Music\MusicIndexRequest;
use App\Http\Resources\Admin\Album\Music\MusicIndexResource;

class MusicIndexController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param MusicIndexRequest $request
     * @param Album $album
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(MusicIndexRequest $request, Album $album)
    {
        $albums = QueryBuilder::for($album->musics()->getQuery()->withoutGlobalScopes())
            ->allowedSorts('id', 'title', 'number')
            ->allowedIncludes('sources')
            ->paginate();

        return MusicIndexResource::collection($albums);
    }
}
