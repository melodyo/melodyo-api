<?php

namespace App\Http\Controllers\Admin\Slide;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Slide\SlideUpdateRequest;
use App\Http\Resources\Admin\Slide\SlideShowResource;
use App\Models\Slide;
use Illuminate\Http\Request;
use Lang;

class SlideUpdateController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param SlideUpdateRequest $request
     * @param Slide $slide
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(SlideUpdateRequest $request, Slide $slide)
    {
        $slide->update($request->validated());

        return response()->json([
            'data'    => SlideShowResource::make($slide),
            'message' => Lang::get('messages.slide.updated')
        ], 200);
    }
}
