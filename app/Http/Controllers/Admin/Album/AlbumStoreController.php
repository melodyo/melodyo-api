<?php

namespace App\Http\Controllers\Admin\Album;

use App\Models\Album;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Lang;
use App\Http\Requests\Admin\Album\AlbumStoreRequest;
use App\Http\Resources\Admin\Album\AlbumShowResource;

class AlbumStoreController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param AlbumStoreRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(AlbumStoreRequest $request)
    {
        $album = Album::create($request->validated());

        return response()->json([
            'data'    => AlbumShowResource::make($album),
            'message' => Lang::get('messages.album.created')
        ], 201);
    }
}
