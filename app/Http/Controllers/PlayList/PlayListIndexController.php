<?php

namespace App\Http\Controllers\PlayList;

use Auth;
use App\Models\PlayList;
use App\Http\Controllers\Controller;
use Illuminate\Database\Query\Builder;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Requests\PlayList\PlayListIndexRequest;
use App\Http\Resources\PlayList\PlayListIndexResource;

class PlayListIndexController extends Controller
{
    /** @var Builder $query */
    private $query;

    public function __construct()
    {
        $this->query = PlayList::query();
    }

    /**
     * Handle the incoming request.
     * @param PlayListIndexRequest $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(PlayListIndexRequest $request)
    {
        $this->query
            ->where('user_id', Auth::id())
            ->orWhere('shareable', true);

        $playLists = QueryBuilder::for($this->query)
            ->allowedSorts('name', 'created_at')
            ->paginate();

        return PlayListIndexResource::collection($playLists);
    }
}
