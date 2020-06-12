<?php

namespace App\Http\Controllers\Admin\Music;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\Music\MusicIndexResource;
use App\Models\Music;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class MusicIndexController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(Request $request)
    {
        $musics = QueryBuilder::for(Music::query())
            ->allowedIncludes('album.artists')
            ->allowedFilters([
                AllowedFilter::exact('id'),
            ])
            ->paginate();

        return MusicIndexResource::collection($musics);
    }
}
