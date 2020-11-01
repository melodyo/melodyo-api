<?php

namespace App\Http\Controllers\Admin\Album;

use App\Models\Album;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Lang;
use App\Http\Requests\Admin\Album\AlbumCoverRequest;

class AlbumCoverController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param AlbumCoverRequest $request
     * @param Album $album
     * @return \Illuminate\Http\JsonResponse
     * @throws \QCod\ImageUp\Exceptions\InvalidUploadFieldException
     */
    public function __invoke(AlbumCoverRequest $request, Album $album)
    {
        $album->update($request->validated());

        return response()->json([
            'data'    => $album->imageUrl('image'),
            'message' => Lang::get('messages.album.image')
        ], 200);
    }
}
