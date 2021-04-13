<?php

namespace App\Http\Controllers\Admin\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Category\CategoryStoreRequest;
use App\Http\Resources\Admin\Category\CategoryShowResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Lang;

class CategoryStoreController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(CategoryStoreRequest $request)
    {
        $category = Category::create($request->validated());

        return response()->json([
            'data' => CategoryShowResource::make($category),
            'message' => Lang::get('messages.category.created')
        ], 202);
    }
}
