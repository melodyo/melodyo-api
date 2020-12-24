<?php

namespace App\Http\Controllers\PlayList;

use Auth;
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
     * @param int $playList
     * @return PlayListShowResource
     */
    public function __invoke(PlayListShowRequest $request, int $playList)
    {
        $playList = QueryBuilder::for($this->query->where('user_id', Auth::id()))
            ->allowedIncludes('musics')
            ->allowedSorts('name', 'created_at')
            ->findOrFail($playList);

        return PlayListShowResource::make($playList);
    }
}
