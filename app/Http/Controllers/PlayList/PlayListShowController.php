<?php

namespace App\Http\Controllers\PlayList;

use App\Models\PlayList;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Requests\PlayList\PlayListShowRequest;
use App\Http\Resources\PlayList\PlayListShowResource;

class PlayListShowController extends Controller
{
    /**
     * Handle the incoming request.
     * @param PlayListShowRequest $request
     * @param int $playListId
     * @return PlayListShowResource
     */
    public function __invoke(PlayListShowRequest $request, int $playListId)
    {
        $playList = QueryBuilder::for(PlayList::class)
            ->allowedIncludes('musics.album', 'musics.sources', 'user.info')
            ->findOrFail($playListId);

        return PlayListShowResource::make($playList);
    }
}
