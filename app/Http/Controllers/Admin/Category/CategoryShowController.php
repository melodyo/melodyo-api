<?php

namespace App\Http\Controllers\Admin\Category;

use App\Models\Category;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Category\CategoryShowRequest;
use App\Http\Resources\Admin\Category\CategoryShowResource;

class CategoryShowController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param CategoryShowRequest $request
     * @param Category $category
     * @return CategoryShowResource
     */
    public function __invoke(CategoryShowRequest $request, Category $category)
    {
        return CategoryShowResource::make($category);
    }
}
