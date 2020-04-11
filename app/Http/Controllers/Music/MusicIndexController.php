<?php

namespace App\Http\Controllers\Music;

use App\Models\Music;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Requests\Music\MusicIndexRequest;
use App\Http\Resources\Music\MusicIndexResource;

class MusicIndexController extends Controller
{
    /** @var Builder $query */
    protected $query;

    /**
     * AlbumIndexController constructor.
     *
     */
    public function __construct()
    {
        $this->query = Music::query()->active();
    }

    /**
     * @param $request
     */
    protected function handleQueryParam($request)
    {
        if ($request->has('favorite'))
            $this->query->whereHas('favorites', function ($search) {
                return $search->where('user_id', auth()->id());
            });
    }

    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(MusicIndexRequest $request)
    {
        if (!$request->has('favorite') && !$request->has('filter'))
            return MusicIndexResource::collection(collect());

        $this->handleQueryParam($request);

        $musics = QueryBuilder::for($this->query)
            ->allowedIncludes('album.artists')
            ->allowedFilters([
                AllowedFilter::exact('id'),
            ])
            ->paginate();

        return MusicIndexResource::collection($musics);
    }
}
