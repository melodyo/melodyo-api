<?php

namespace App\Http\Controllers\Admin\Category;

use App\Models\Category;
use App\Scopes\ActiveScope;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Requests\Admin\Category\CategoryIndexRequest;
use App\Http\Resources\Admin\Category\CategoryIndexResource;

class CategoryIndexController extends Controller
{
    private Builder $query;

    /**
     * TagIndexController constructor.
     */
    public function __construct()
    {
        $this->query = Category::query()->withoutGlobalScope(ActiveScope::class);
    }

    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(CategoryIndexRequest $request)
    {
        $categories = QueryBuilder::for($this->query)->paginate();

        return CategoryIndexResource::collection($categories);
    }
}
