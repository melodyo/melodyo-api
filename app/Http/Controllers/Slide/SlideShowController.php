<?php

namespace App\Http\Controllers\Slide;

use App\Models\Slide;
use App\Http\Controllers\Controller;
use App\Http\Requests\Slide\SlideShowRequest;
use App\Http\Resources\Slide\SlideShowResource;

class SlideShowController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param SlideShowRequest $request
     * @param Slide $slide
     * @return SlideShowResource
     */
    public function __invoke(SlideShowRequest $request, Slide $slide)
    {
        return SlideShowResource::make($slide);
    }
}
