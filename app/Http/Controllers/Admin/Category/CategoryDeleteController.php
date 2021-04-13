<?php

namespace App\Http\Controllers\Admin\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Category\CategoryDeleteRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Lang;

class CategoryDeleteController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param CategoryDeleteRequest $request
     * @param Category $category
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function __invoke(CategoryDeleteRequest $request, Category $category)
    {
        if ($category->tags()->count())
            return response()->json([
                'message' => Lang::get('messages.category.deleted.not_accepted')
            ], 403);

        $category->delete();
        return response()->json(['message' => Lang::get('messages.category.deleted.accepted')]);
    }
}
