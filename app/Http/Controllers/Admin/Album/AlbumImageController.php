<?php

namespace App\Http\Controllers\Admin\Album;

use App\Models\Album;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Lang;
use App\Http\Requests\Admin\Album\AlbumImageRequest;

class AlbumImageController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param AlbumImageRequest $request
     * @param Album $album
     * @return \Illuminate\Http\JsonResponse
     * @throws \QCod\ImageUp\Exceptions\InvalidUploadFieldException
     */
    public function __invoke(AlbumImageRequest $request, Album $album)
    {
        $album
            ->addMediaFromRequest('image')
            ->toMediaCollection('albums');

        return response()->json([
            'data'    => $album->getFirstMediaUrl('albums'),
            'message' => Lang::get('messages.album.image')
        ], 200);
    }
}
