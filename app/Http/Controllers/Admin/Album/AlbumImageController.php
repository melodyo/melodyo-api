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
     * @throws \Spatie\MediaLibrary\MediaCollections\Exceptions\FileDoesNotExist
     * @throws \Spatie\MediaLibrary\MediaCollections\Exceptions\FileIsTooBig
     */
    public function __invoke(AlbumImageRequest $request, Album $album)
    {
        try {
            $album
                ->addMediaFromRequest('image')
                ->toMediaCollection('image');
        } catch (\RuntimeException $e) {
        }

        return response()->json([
            'data'    => $album->getFirstMediaUrl('image'),
            'message' => Lang::get('messages.album.image')
        ], 200);
    }
}
