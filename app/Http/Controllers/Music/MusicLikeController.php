<?php

namespace App\Http\Controllers\Music;

use Auth;
use Lang;
use App\Models\Music;
use App\Http\Controllers\Controller;
use App\Http\Requests\Music\MusicLikeRequest;

class MusicLikeController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param MusicLikeRequest $request
     * @param Music $music
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(MusicLikeRequest $request, Music $music)
    {
        $request->like
            ? $music->likes()->firstOrCreate(['user_id' => Auth::id()])
            : $music->likes()->where('user_id', Auth::id())->delete();

        return response()->json([
            'message' => Lang::get('messages.music.' . ($request->like ? 'like' : 'dislike'))
        ]);
    }
}
