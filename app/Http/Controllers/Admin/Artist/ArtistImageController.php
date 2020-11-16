<?php

namespace App\Http\Controllers\Admin\Artist;

use App\Models\Artist;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Lang;
use App\Http\Requests\Admin\Artist\ArtistImageRequest;

class ArtistImageController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param ArtistImageRequest $request
     * @param Artist $artist
     * @return \Illuminate\Http\JsonResponse
     * @throws \QCod\ImageUp\Exceptions\InvalidUploadFieldException
     */
    public function __invoke(ArtistImageRequest $request, Artist $artist)
    {
        $artist
            ->addMediaFromRequest('image')
            ->toMediaCollection('image');

        return response()->json([
            'data'    => $artist->imageUrl('image'),
            'message' => Lang::get('messages.artist.photo')
        ], 200);
    }
}
