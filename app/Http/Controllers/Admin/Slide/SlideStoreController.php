<?php

namespace App\Http\Controllers\Admin\Slide;

use Lang;
use App\Models\Slide;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Slide\SlideStoreRequest;
use App\Http\Resources\Admin\Slide\SlideShowResource;

class SlideStoreController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(SlideStoreRequest $request)
    {
        $slide = Slide::create($request->validated());

        $slide
            ->addMediaFromRequest('image')
            ->toMediaCollection('image');

        return response()->json([
            'data'    => SlideShowResource::make($slide),
            'message' => Lang::get('messages.slide.created')
        ], 201);
    }
}
