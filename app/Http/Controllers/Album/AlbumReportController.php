<?php

namespace App\Http\Controllers\Album;

use App\Models\Album;
use App\Http\Controllers\Controller;
use App\Http\Requests\Album\AlbumReportRequest;
use Auth;
use Lang;

class AlbumReportController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param AlbumReportRequest $request
     * @param Album $album
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(AlbumReportRequest $request, Album $album)
    {
        $album->reports()->updateOrCreate(
            [
                'user_id' => Auth::id(),
                'type'    => $request->type
            ],
            [
                'description' => $request->description
            ]
        );

        return response()->json([
            'message' => Lang::get('messages.album.report')
        ]);
    }
}
