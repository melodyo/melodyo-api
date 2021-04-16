<?php

namespace App\Http\Controllers\Tag;

use App\Models\Tag;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Requests\Tag\TagIndexRequest;
use App\Http\Resources\Tag\TagIndexResource;

class TagIndexController extends Controller
{
    /** @var Tag $query */
    protected $query;

    /**
     * TagIndexController constructor.
     */
    public function __construct()
    {
        $this->query = Tag::query();
    }

    /**
     * @param $request
     */
    protected function handleQueryParam($request): void
    {
        if ($request->has('random'))
            $this->query->inRandomOrder();

        if ($request->has('limit'))
            $this->query->limit($request->get('limit'));
    }

    /**
     *
     * @param TagIndexRequest $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(TagIndexRequest $request)
    {
        $this->handleQueryParam($request);

        $tags = QueryBuilder::for($this->query)
            ->allowedSorts('name_en', 'name_fa', 'popular')
            ->allowedFilters('popular')
            ->defaultSort('name_en')
            ->paginate();

        return TagIndexResource::collection($tags);
    }
}
