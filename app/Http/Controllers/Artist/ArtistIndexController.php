<?php

namespace App\Http\Controllers\Artist;

use App\Models\Artist;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Requests\Artist\ArtistIndexRequest;
use App\Http\Resources\Artist\ArtistIndexResource;

class ArtistIndexController extends Controller
{
    /** @var Builder $query */
    protected Builder $query;

    /**
     * ArtistIndexController constructor.
     *
     */
    public function __construct()
    {
        $this->query = Artist::query()->with('likes');
    }

    /**
     * @param $request
     */
    protected function handleQueryParam(ArtistIndexRequest $request)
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

        if ($request->has('suggested'))
            $this->query->inRandomOrder();

        if ($request->has('filter'))
        {
            if (array_key_exists('id', $request->get('filter')))
                $this->query->whereIn('id', explode(',', $request->get('filter')['id']));
            if (array_key_exists('group', $request->get('filter')))
                $this->query->whereHas('tags', function ($search) use($request) {
                    return $search->where('slug', $request->get('filter')['group']);
                });
        }
    }

    /**
     * @param ArtistIndexRequest $request
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(ArtistIndexRequest $request)
    {
        $this->handleQueryParam($request);
        $artists = QueryBuilder::for($this->query)
            ->allowedSorts('name_en', 'name_fa')
            ->defaultSort('id')
            ->paginate();

        return ArtistIndexResource::collection($artists);
    }
}
