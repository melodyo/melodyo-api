<?php

namespace App\Http\Controllers\Admin\Category;

use Lang;
use App\Models\Category;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Category\CategoryUpdateRequest;
use App\Http\Resources\Admin\Category\CategoryShowResource;

class CategoryUpdateController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param CategoryUpdateRequest $request
     * @param Category $category
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(CategoryUpdateRequest $request, Category $category)
    {
        $category->update($request->validated());

        return response()->json([
            'data'    => CategoryShowResource::make($category),
            'message' => Lang::get('messages.category.updated'),
        ], 202);
    }
}
