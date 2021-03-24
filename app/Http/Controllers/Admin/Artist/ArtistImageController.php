<?php

namespace App\Http\Controllers\Admin\Artist;

use Lang;
use App\Models\Artist;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Artist\ArtistImageRequest;

class ArtistImageController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param ArtistImageRequest $request
     * @param Artist $artist
     * @return \Illuminate\Http\JsonResponse
     * @throws \Spatie\MediaLibrary\MediaCollections\Exceptions\FileDoesNotExist
     * @throws \Spatie\MediaLibrary\MediaCollections\Exceptions\FileIsTooBig
     */
    public function __invoke(ArtistImageRequest $request, Artist $artist)
    {
        try {
            $artist
                ->addMediaFromRequest('image')
                ->toMediaCollection('image');
        } catch (\RuntimeException $e) {
        }

        return response()->json([
            'data'    => $artist->getImage(),
            'message' => Lang::get('messages.artist.photo')
        ], 200);
    }
}
