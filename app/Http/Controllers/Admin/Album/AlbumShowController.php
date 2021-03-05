<?php

namespace App\Http\Controllers\Admin\Album;

use App\Models\Album;
use App\Scopes\Album\StatusScope;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Requests\Admin\Album\AlbumShowRequest;
use App\Http\Resources\Admin\Album\AlbumShowResource;

class AlbumShowController extends Controller
{
    /** @var Builder $query */
    protected $query;

    /**
     * AlbumShowController constructor.
     *
     */
    public function __construct()
    {
        $this->query = Album::query()->withoutGlobalScope(StatusScope::class);
    }

    /**
     * @param AlbumShowRequest $request
     * @param int $album
     *
     * @return AlbumShowResource
     */
    public function __invoke(AlbumShowRequest $request, int $album)
    {
        $album = QueryBuilder::for($this->query)
            ->with('artists', 'tags')
            ->findOrFail($album);

        return AlbumShowResource::make($album);
    }
}
