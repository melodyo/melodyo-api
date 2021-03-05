<?php

namespace App\Http\Controllers\Admin\Album\Scrapper;

use Lang;
use App\Models\Album;
use App\Enums\Album\AlbumStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Album\Scrapper\ScrapperStoreRequest;

class ScrapperStoreController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param ScrapperStoreRequest $request
     * @param Album $album
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(ScrapperStoreRequest $request, Album $album)
    {
        $album->update(['status' => AlbumStatusEnum::SCRAPPED]);
        $scrap = $album->scrapper()->create($request->validated());

        return response()->json([
            'data'    => $scrap,
            'message' => Lang::get('messages.album.scrapped')
        ], 201);
    }
}
