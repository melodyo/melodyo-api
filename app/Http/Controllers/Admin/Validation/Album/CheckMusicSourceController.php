<?php

namespace App\Http\Controllers\Admin\Validation\Album;

use Lang;
use App\Models\Album;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Jobs\Album\CheckMusicSourceExistJob;

class CheckMusicSourceController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param Album $album
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(Request $request, Album $album)
    {
        CheckMusicSourceExistJob::dispatch($album)->onQueue('mid');

        return response()->json([
            'message' => Lang::get('messages.validation.albums.musicSource')
        ]);
    }
}
