<?php

namespace App\Http\Controllers\Tag\Artist;

use App\Models\Tag;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;
use App\Http\Resources\Artist\ArtistIndexResource;

class ArtistIndexController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param Tag $tag
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(Request $request, Tag $tag)
    {
        $artists = QueryBuilder::for($tag->artists()->getQuery())
            ->allowedSorts('name_en', 'name_fa')
            ->allowedFilters([AllowedFilter::exact('id')])
            ->paginate();

        return ArtistIndexResource::collection($artists);
    }
}
