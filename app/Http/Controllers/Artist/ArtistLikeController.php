<?php

namespace App\Http\Controllers\Artist;

use Auth;
use Lang;
use App\Models\Artist;
use App\Http\Controllers\Controller;
use App\Http\Requests\Artist\ArtistLikeRequest;

class ArtistLikeController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param ArtistLikeRequest $request
     * @param Artist $artist
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(ArtistLikeRequest $request, Artist $artist)
    {
        $request->like
            ? $artist->likes()->firstOrCreate(['user_id' => Auth::id()])
            : $artist->likes()->where('user_id', Auth::id())->delete();

        return response()->json([
            'message' => Lang::get('messages.artist.' . ($request->like ? 'like' : 'dislike'))
        ]);
    }
}
