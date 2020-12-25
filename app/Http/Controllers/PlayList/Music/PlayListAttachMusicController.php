<?php

namespace App\Http\Controllers\PlayList\Music;

use Lang;
use App\Models\PlayList;
use App\Http\Controllers\Controller;
use App\Http\Requests\PlayList\Music\PlayListAttachMusicRequest;

class PlayListAttachMusicController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param PlayListAttachMusicRequest $request
     * @param PlayList $playList
     * @param int $musicId
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(PlayListAttachMusicRequest $request, PlayList $playList, int $musicId)
    {
        $playList->musics()->attach($musicId);

        return response()->json([
            'message' => Lang::get('messages.playList.music.attach')
        ]);
    }
}
