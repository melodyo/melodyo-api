<?php

namespace App\Http\Controllers\Admin\Artist;

use App\Models\Artist;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Lang;
use App\Http\Requests\Admin\Artist\ArtistStoreRequest;
use App\Http\Resources\Admin\Artist\ArtistShowResource;

class ArtistStoreController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param ArtistStoreRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(ArtistStoreRequest $request)
    {
        $artist = Artist::create($request->validated());
        return response()->json([
            'data'    => ArtistShowResource::make($artist),
            'message' => Lang::trans('messages.artist.created')
        ], 201);
    }
}
