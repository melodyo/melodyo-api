<?php

namespace App\Http\Controllers\Category;

use App\Models\Category;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Requests\Category\CategoryShowRequest;
use App\Http\Resources\Category\CategoryShowResource;

class CategoryShowController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param CategoryShowRequest $request
     * @param $category
     * @return CategoryShowResource
     */
    public function __invoke(CategoryShowRequest $request, $category)
    {
        $category = QueryBuilder::for(Category::class)
            ->allowedIncludes('tags')
            ->findOrFail($category);

        return new CategoryShowResource($category);
    }
}
