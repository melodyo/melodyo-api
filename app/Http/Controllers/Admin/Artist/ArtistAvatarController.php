<?php

namespace App\Http\Controllers\Admin\Artist;

use App\Models\Artist;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Lang;
use App\Http\Requests\Admin\Artist\ArtistAvatarRequest;

class ArtistAvatarController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param ArtistAvatarRequest $request
     * @param Artist $artist
     * @return \Illuminate\Http\JsonResponse
     * @throws \QCod\ImageUp\Exceptions\InvalidUploadFieldException
     */
    public function __invoke(ArtistAvatarRequest $request, Artist $artist)
    {
        $artist->update($request->validated());

        return response()->json([
            'data'    => $artist->imageUrl('avatar'),
            'message' => Lang::get('messages.artist.photo')
        ], 200);
    }
}
