<?php

namespace App\Http\Controllers\Tag\Album;

use App\Models\Tag;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;
use App\Http\Requests\Tag\TagAlbumsIndexRequest;
use App\Http\Resources\Album\AlbumIndexResource;

class AlbumIndexController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param TagAlbumsIndexRequest $request
     * @param Tag $tag
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(TagAlbumsIndexRequest $request, Tag $tag)
    {
        $albums = QueryBuilder::for($tag->albums()->getQuery())
            ->allowedSorts('name_en', 'name_fa', 'star', 'released_at')
            ->defaultSort('-released_at')
            ->allowedFilters([AllowedFilter::exact('id')])
            ->paginate();

        return AlbumIndexResource::collection($albums);
    }
}
