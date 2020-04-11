<?php

namespace App\Http\Controllers\Artist;

use App\Models\Artist;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Requests\Artist\ArtistShowRequest;
use App\Http\Resources\Artist\ArtistShowResource;

class ArtistShowController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param ArtistShowRequest $request
     * @param $artist
     * @return ArtistShowResource
     */
    public function __invoke(ArtistShowRequest $request, $artist)
    {
        $artist = QueryBuilder::for(Artist::class)
            ->allowedIncludes('tags')
            ->findOrFail($artist);

        return ArtistShowResource::make($artist);
    }
}
