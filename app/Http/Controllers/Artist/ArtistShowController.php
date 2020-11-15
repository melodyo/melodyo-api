<?php

namespace App\Http\Controllers\Artist;

use App\Models\Artist;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Requests\Artist\ArtistShowRequest;
use App\Http\Resources\Artist\ArtistShowResource;

class ArtistShowController extends Controller
{
    /** @var Builder $query */
    protected $query;

    /**
     * ArtistShowController constructor.
     */
    public function __construct()
    {
        $this->query = Artist::query()->withCount('albums', 'likes');
    }

    /**
     * Handle the incoming request.
     *
     * @param ArtistShowRequest $request
     * @param $artist
     * @return ArtistShowResource
     */
    public function __invoke(ArtistShowRequest $request, $artist)
    {
        $artist = QueryBuilder::for($this->query)
            ->allowedIncludes('tags', 'albums')
            ->findOrFail($artist);

        return ArtistShowResource::make($artist);
    }
}
