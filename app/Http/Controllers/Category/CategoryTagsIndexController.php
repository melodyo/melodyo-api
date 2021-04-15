<?php

namespace App\Http\Controllers\Category;

use App\Models\Category;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Resources\Tag\TagIndexResource;
use App\Http\Requests\Category\CategoryTagsIndexRequest;

class CategoryTagsIndexController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param CategoryTagsIndexRequest $request
     * @param Category $category
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(CategoryTagsIndexRequest $request, Category $category)
    {
        $tags = QueryBuilder::for($category->tags()->with('likes'))
            ->allowedSorts('name_en', 'name_fa', 'popular')
            ->allowedFilters('popular')
            ->defaultSort('name_en')
            ->paginate();

        return TagIndexResource::collection($tags);
    }
}
