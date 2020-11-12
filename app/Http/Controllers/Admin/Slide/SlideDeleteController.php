<?php

namespace App\Http\Controllers\Admin\Slide;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Slide\SlideDeleteRequest;
use App\Models\Slide;
use Illuminate\Http\Request;

class SlideDeleteController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param SlideDeleteRequest $request
     * @param Slide $slide
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function __invoke(SlideDeleteRequest $request, Slide $slide)
    {
        $slide->delete();
        return response()->json(['message' => '']);
    }
}
