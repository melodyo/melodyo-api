<?php

namespace App\Http\Controllers\Admin\Generator\Album;

use Lang;
use App\Models\Album;
use App\Http\Controllers\Controller;
use App\Jobs\Generator\Album\CheckAlbumGeneratedJob;
use App\Http\Requests\Admin\Generator\Album\AlbumStoreRequest;

class AlbumStoreController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param AlbumStoreRequest $request
     * @param Album $album
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(AlbumStoreRequest $request, Album $album)
    {
        CheckAlbumGeneratedJob::dispatch($album)->onQueue('mid');

        return response()->json([
            'message' => Lang::get('messages.validation.albums.musicSource')
        ]);
    }
}
