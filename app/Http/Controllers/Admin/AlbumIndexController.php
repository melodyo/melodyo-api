<?php

namespace App\Http\Controllers\Admin\Album;

use App\Models\Album;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Support\Facades\Config;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Requests\Admin\Album\AlbumIndexRequest;
use App\Http\Resources\Admin\Album\AlbumIndexResource;

class AlbumIndexController extends Controller
{
    /** @var Builder $query */
    protected $query;

    /** @var int $paginate */
    protected $paginate;

    /**
     * AlbumIndexController constructor.
     *
     */
    public function __construct()
    {
        $this->query = Album::query();
        $this->paginate = Config::get('paginate.album');
    }

    /**
     * @param $request
     */
    protected function handleQueryParam($request)
    {
        if ($request->has('paginate'))
            $this->paginate = $request->get('paginate');

        if ($request->has('name'))
            $this->query->where('name_en', 'like', '%' . $request->get('name') . '%')
                ->orWhere('name_fa', 'like', '%' . $request->get('name') . '%');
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
            ->allowedSorts('id', 'name_en', 'name_fa', 'star', 'released_at')
            ->paginate($this->paginate);

        return AlbumIndexResource::collection($albums);
    }
}
