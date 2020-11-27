<?php

namespace App\Http\Controllers\Category;

use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Requests\Category\CategoryIndexRequest;
use App\Http\Resources\Category\CategoryIndexResource;

class CategoryIndexController extends Controller
{
    /** @var Builder $query */
    protected $query;

    /**
     * CategoryIndexController constructor.
     */
    public function __construct()
    {
        $this->query = Category::query()->active();
    }

    /**
     * Handle the incoming request.
     *
     * @param CategoryIndexRequest $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(CategoryIndexRequest $request)
    {
        $categories = QueryBuilder::for($this->query)
            ->allowedIncludes('tags')
            ->get();

        return CategoryIndexResource::collection($categories);
    }
}
