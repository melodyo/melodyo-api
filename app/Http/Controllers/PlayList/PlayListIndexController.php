<?php

namespace App\Http\Controllers\PlayList;

use Auth;
use App\Models\PlayList;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Database\Query\Builder;
use App\Enums\PlayList\PlayListGetEnum;
use App\Enums\PlayList\PlayListVisibilityEnum;
use App\Http\Requests\PlayList\PlayListIndexRequest;
use App\Http\Resources\PlayList\PlayListIndexResource;

class PlayListIndexController extends Controller
{
    /** @var Builder $query */
    private $query;

    public function __construct()
    {
        $this->query = PlayList::query()->with('likes');
    }

    /**
     * @param $request
     */
    protected function handleQueryParam($request)
    {
        if ($request->has('get') && $request->get === PlayListGetEnum::PRIVATE)
            return $this->query->where('user_id', Auth::id());
        if ($request->has('get') && $request->get === PlayListGetEnum::LIKED)
            return $this->query->whereHas('likes', function ($search) {
                return $search->where('user_id', Auth::id());
            });
        if ($request->has('get') && $request->get === PlayListGetEnum::PUBLIC)
            return $this->query->where('visibility', PlayListVisibilityEnum::PUBLIC);

        return $this->query
            ->where('user_id', Auth::id())
            ->orWhere('visibility', PlayListVisibilityEnum::PUBLIC);
    }

    /**
     * Handle the incoming request.
     * @param PlayListIndexRequest $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(PlayListIndexRequest $request)
    {
        $this->handleQueryParam($request);

        $playLists = QueryBuilder::for($this->query)
            ->allowedSorts('name', 'created_at')
            ->allowedIncludes('user.info', 'musics')
            ->paginate();

        return PlayListIndexResource::collection($playLists);
    }
}
