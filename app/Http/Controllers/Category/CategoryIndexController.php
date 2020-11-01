<?php

namespace App\Http\Controllers\Category;

use App\Models\Category;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Requests\Category\CategoryIndexRequest;
use App\Http\Resources\Category\CategoryIndexResource;

class CategoryIndexController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param CategoryIndexRequest $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(CategoryIndexRequest $request)
    {
        $categories = QueryBuilder::for(Category::class)
            ->allowedIncludes('tags')
            ->paginate();

        return CategoryIndexResource::collection($categories);
    }
}
