<?php

namespace App\Http\Controllers\PlayList;

use App\Models\PlayList;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Requests\PlayList\PlayListShowRequest;
use App\Http\Resources\PlayList\PlayListShowResource;

class PlayListShowController extends Controller
{
    /** @var Builder $query */
    private $query;

    public function __construct()
    {
        $this->query = PlayList::query();
    }

    /**
     * Handle the incoming request.
     * @param PlayListShowRequest $request
     * @param int $playListId
     * @return PlayListShowResource
     */
    public function __invoke(PlayListShowRequest $request, int $playListId)
    {
        $playList = QueryBuilder::for($this->query)
            ->allowedIncludes('musics', 'user')
            ->allowedSorts('name', 'created_at')
            ->findOrFail($playListId);

        return PlayListShowResource::make($playList);
    }
}
