<?php

namespace App\Http\Controllers\Admin\Album;

use App\Models\Album;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Lang;
use App\Http\Requests\Admin\Album\AlbumUpdateRequest;
use App\Http\Resources\Admin\Album\AlbumShowResource;

class AlbumUpdateController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param AlbumUpdateRequest $request
     * @param Album $album
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(AlbumUpdateRequest $request, Album $album)
    {
        $album->update($request->validated());

        if ($request->has('tags_id'))
            $album->tags()->sync($request->get('tags_id'));
        if ($request->has('artists_id'))
            $album->artists()->sync($request->get('artists_id'));

        return response()->json([
            'data'    => AlbumShowResource::make($album),
            'message' => Lang::get('messages.album.updated')
        ], 200);
    }
}
