<?php

namespace App\Http\Controllers\Admin\Artist;

use App\Models\Artist;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Lang;
use App\Http\Requests\Admin\Artist\ArtistUpdateRequest;
use App\Http\Resources\Admin\Artist\ArtistShowResource;

class ArtistUpdateController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param ArtistUpdateRequest $request
     * @param Artist $artist
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(ArtistUpdateRequest $request, Artist $artist)
    {
        $artist->update($request->validated());

        return response()->json([
            'data'    => ArtistShowResource::make($artist),
            'message' => Lang::get('messages.artist.updated')
        ], 200);
    }
}
