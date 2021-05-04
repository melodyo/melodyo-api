<?php

namespace App\Http\Controllers\Admin\Category;

use Lang;
use App\Models\Category;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Category\CategoryImageRequest;

class CategoryImageController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param CategoryImageRequest $request
     * @param Category $category
     * @return \Illuminate\Http\JsonResponse
     * @throws \Spatie\MediaLibrary\MediaCollections\Exceptions\FileDoesNotExist
     * @throws \Spatie\MediaLibrary\MediaCollections\Exceptions\FileIsTooBig
     */
    public function __invoke(CategoryImageRequest $request, Category $category)
    {
        $category
            ->addMediaFromRequest('image')
            ->toMediaCollection('image');

        return response()->json([
            'data'    => $category->getFirstMediaUrl('image'),
            'message' => Lang::get('messages.category.image')
        ], 200);
    }
}
