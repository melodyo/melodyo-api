<?php

namespace App\Http\Controllers\Music;

use App\Models\Music;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Requests\Music\MusicShowRequest;
use App\Http\Resources\Music\MusicShowResource;

class MusicShowController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param MusicShowRequest $request
     * @param int $music
     * @return MusicShowResource
     */
    public function __invoke(MusicShowRequest $request, int $music)
    {
        $music = QueryBuilder::for( Music::query()->active())
            ->allowedIncludes('album.artists', 'sources')
            ->findOrFail($music);

        return MusicShowResource::make($music);
    }
}
