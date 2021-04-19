<?php

namespace App\Http\Controllers\Album;

use App\Models\Album;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Requests\Album\AlbumIndexRequest;
use App\Http\Resources\Album\AlbumIndexResource;

class AlbumIndexController extends Controller
{
    /** @var Builder $query */
    protected $query;

    /**
     * AlbumIndexController constructor.
     *
     */
    public function __construct()
    {
        $this->query = Album::query()->with('likes');
    }

    /**
     * @param $request
     */
    protected function handleQueryParam($request)
    {
        if ($request->has('name'))
            $this->query->whereNested(function ($q) use ($request) {
                $q->where('name_en', 'like', '%' . $request->get('name') . '%')
                    ->orWhere('name_fa', 'like', '%' . $request->get('name') . '%');
            });

        if ($request->has('like'))
            $this->query->whereHas('likes', function ($search) {
                return $search->where('user_id', auth()->id());
            });

        if ($request->has('popular'))
            $this->query->withCount('likes')->orderBy('likes_count', 'desc');

        if ($request->has('random') || $request->has('suggested'))
            $this->query->inRandomOrder();
    }

    /**
     * @param AlbumIndexRequest $request
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(AlbumIndexRequest $request)
    {
        $this->handleQueryParam($request);
        $albums = QueryBuilder::for($this->query)
            ->allowedIncludes('artists')
            ->allowedSorts('name_en', 'name_fa', 'released_at', 'created_at')
            ->defaultSort('-created_at')
            ->allowedFilters('id')
            ->paginate();

        return AlbumIndexResource::collection($albums);
    }
}
