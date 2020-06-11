<?php

namespace App\Http\Controllers\Admin\Album\Music;

use App\Models\Album;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Album\Music\MusicStoreRequest;
use Illuminate\Support\Facades\Lang;

class MusicStoreController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param MusicStoreRequest $request
     * @param Album $album
     */
    public function __invoke(MusicStoreRequest $request, Album $album)
    {
        $music = $album->musics()->create($request->validated());
        return response()->json(['message' => Lang::get('messages.music.created'), 'data' => $music]);
    }
}
