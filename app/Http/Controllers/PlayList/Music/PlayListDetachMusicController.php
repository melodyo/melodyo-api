<?php

namespace App\Http\Controllers\PlayList\Music;

use Lang;
use App\Models\Music;
use App\Models\PlayList;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PlayListDetachMusicController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param PlayList $playList
     * @param Music $music
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(Request $request, PlayList $playList, Music $music)
    {
        $playList->musics()->detach($music->id);

        return response()->json([
            'message' => Lang::get('messages.playList.music.detach')
        ]);
    }
}
