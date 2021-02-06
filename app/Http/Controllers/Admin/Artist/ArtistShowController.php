<?php

namespace App\Http\Controllers\Admin\Artist;

use App\Models\Artist;
use App\Scopes\ActiveScope;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Requests\Admin\Artist\ArtistShowRequest;
use App\Http\Resources\Admin\Artist\ArtistShowResource;

class ArtistShowController extends Controller
{
    /** @var Builder $query */
    protected $query;

    /**
     * AlbumShowController constructor.
     *
     */
    public function __construct()
    {
        $this->query = Artist::query()->withoutGlobalScope(ActiveScope::class);
    }

    /**
     * @param ArtistShowRequest $request
     * @param int $album
     *
     * @return ArtistShowResource
     */
    public function __invoke(ArtistShowRequest $request, int $album)
    {
        $album = QueryBuilder::for($this->query)
            ->findOrFail($album);

        return ArtistShowResource::make($album);
    }
}
