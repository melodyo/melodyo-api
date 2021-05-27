<?php

namespace App\Http\Controllers\Admin\Artist;

use App\Models\Artist;
use App\Scopes\ActiveScope;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Requests\Admin\Artist\ArtistIndexRequest;
use App\Http\Resources\Admin\Artist\ArtistIndexResource;

class ArtistIndexController extends Controller
{
    /** @var Builder $query */
    protected $query;

    /**
     * ArtistIndexController constructor.
     *
     */
    public function __construct()
    {
        $this->query = Artist::query()->withoutGlobalScope(ActiveScope::class);
    }

    /**
     * @param $request
     */
    protected function handleQueryParam($request)
    {
        if ($request->has('name'))
            $this->query->where('name_en', 'like', '%' . $request->get('name') . '%')
                ->orWhere('name_fa', 'like', '%' . $request->get('name') . '%');
    }

    /**
     * @param ArtistIndexRequest $request
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(ArtistIndexRequest $request)
    {
        $this->handleQueryParam($request);
        $artist = QueryBuilder::for($this->query)
            ->allowedSorts('name_en', 'name_fa')
            ->allowedFilters([
                'name_en',
                AllowedFilter::exact('id'),
                AllowedFilter::exact('active'),
            ])
            ->paginate();

        return ArtistIndexResource::collection($artist);
    }
}
