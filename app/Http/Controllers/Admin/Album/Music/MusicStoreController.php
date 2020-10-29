<?php

namespace App\Http\Controllers\Admin\Album\Music;

use App\Jobs\Music\PrepareMusicJob;
use App\Models\Album;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Lang;
use App\Http\Resources\Admin\Music\MusicShowResource;
use App\Http\Requests\Admin\Album\Music\MusicStoreRequest;

class MusicStoreController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param MusicStoreRequest $request
     * @param Album $album
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(MusicStoreRequest $request, Album $album)
    {
        $music = $album->musics()->create($request->validated());

        PrepareMusicJob::dispatch($music);

        return response()->json([
            'data'    => MusicShowResource::make($music),
            'message' => Lang::get('messages.music.created')
        ]);
    }
}
