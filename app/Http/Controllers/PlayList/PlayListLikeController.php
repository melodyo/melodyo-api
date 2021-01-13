<?php

namespace App\Http\Controllers\PlayList;

use Auth;
use Lang;
use App\Models\PlayList;
use App\Http\Controllers\Controller;
use App\Http\Requests\PlayList\PlayListLikeRequest;

class PlayListLikeController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param PlayListLikeRequest $request
     * @param PlayList $playList
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(PlayListLikeRequest $request, PlayList $playList)
    {
        $request->like
            ? $playList->likes()->firstOrCreate(['user_id' => Auth::id()])
            : $playList->likes()->where('user_id', Auth::id())->delete();

        return response()->json([
            'message' => Lang::get('messages.playList.' . ($request->like ? 'like' : 'dislike'))
        ]);
    }
}
