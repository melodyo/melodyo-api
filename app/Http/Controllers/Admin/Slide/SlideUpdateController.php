<?php

namespace App\Http\Controllers\Admin\Slide;

use Lang;
use App\Models\Slide;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Slide\SlideUpdateRequest;
use App\Http\Resources\Admin\Slide\SlideShowResource;

class SlideUpdateController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param SlideUpdateRequest $request
     * @param Slide $slide
     * @return \Illuminate\Http\JsonResponse
     * @throws \Spatie\MediaLibrary\MediaCollections\Exceptions\FileDoesNotExist
     * @throws \Spatie\MediaLibrary\MediaCollections\Exceptions\FileIsTooBig
     */
    public function __invoke(SlideUpdateRequest $request, Slide $slide)
    {
        $slide->update($request->validated());

        if ($request->has('image')) {
            try {
                $slide
                    ->addMediaFromRequest('image')
                    ->toMediaCollection('image');
            } catch (\RuntimeException $e) {
            }
        }

        return response()->json([
            'data'    => SlideShowResource::make($slide),
            'message' => Lang::get('messages.slide.updated')
        ], 200);
    }
}
