<?php

namespace App\Http\Controllers\Admin\Slide;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Slide\SlideShowRequest;
use App\Http\Resources\Admin\Slide\SlideShowResource;
use App\Models\Slide;
use Illuminate\Http\Request;

class SlideShowController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param Slide $slide
     * @return SlideShowResource
     */
    public function __invoke(SlideShowRequest $request, Slide $slide)
    {
        return SlideShowResource::make($slide);
    }
}
