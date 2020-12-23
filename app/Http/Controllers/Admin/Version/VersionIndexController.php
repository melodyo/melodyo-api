<?php

namespace App\Http\Controllers\Admin\Version;

use App\Models\Version;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Requests\Admin\Version\VersionIndexRequest;
use App\Http\Resources\Admin\Version\VersionIndexResource;

class VersionIndexController extends Controller
{
    /** @var Builder $query */
    protected Builder $query;

    /**
     * SlideIndexController constructor.
     */
    public function __construct()
    {
        $this->query = Version::query();
    }

    /**
     * Handle the incoming request.
     *
     * @param VersionIndexRequest $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(VersionIndexRequest $request)
    {
        $slides = QueryBuilder::for($this->query)
            ->paginate();

        return VersionIndexResource::collection($slides);
    }
}
