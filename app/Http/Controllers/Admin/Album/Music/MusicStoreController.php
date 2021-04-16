<?php

namespace App\Http\Controllers\Admin\Album\Music;

use Lang;
use Storage;
use App\Models\Album;
use App\Http\Controllers\Controller;
use App\Jobs\Music\GenerateMusicSourcesJob;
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

        $path = $this->storeMusicFile($request, $album);

        GenerateMusicSourcesJob::dispatch($music, $path)->onQueue('high');

        return response()->json([
            'data'    => MusicShowResource::make($music),
            'message' => Lang::get('messages.music.created')
        ]);
    }

    /**
     * @param MusicStoreRequest $request
     * @param Album $album
     * @return bool|string
     */
    private function storeMusicFile(MusicStoreRequest $request, Album $album)
    {
        $fileName = md5_file($request->file('file')->getRealPath());
        $baseName = "{$fileName}.{$request->file('file')->getClientOriginalExtension()}";

        return Storage::disk('local')->putFileAs(
            "musics/{$album->id}",
            $request->file('file'),
            $baseName
        );
    }
}
