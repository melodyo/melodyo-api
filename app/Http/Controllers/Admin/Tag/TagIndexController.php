<?php

namespace App\Http\Controllers\Admin\Tag;

use App\Models\Tag;
use App\Scopes\ActiveScope;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Requests\Admin\Tag\TagIndexRequest;
use App\Http\Resources\Admin\Tag\TagIndexResource;


class TagIndexController extends Controller
{
    /**
     * @var Builder
     */
    private Builder $query;

    /**
     * TagIndexController constructor.
     */
    public function __construct()
    {
        $this->query = Tag::query()->withoutGlobalScope(ActiveScope::class);
    }

    /**
     * Handle the incoming request.
     *
     * @param TagIndexRequest $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(TagIndexRequest $request)
    {
        $tags = QueryBuilder::for($this->query)
            ->allowedIncludes('category')
            ->paginate();

        return TagIndexResource::collection($tags);
    }
}
