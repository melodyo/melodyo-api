<?php

namespace App\Http\Controllers\Artist;

use App\Models\Artist;
use App\Http\Controllers\Controller;
use App\Http\Requests\Artist\ArtistReportRequest;
use Auth;
use Lang;

class ArtistReportController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param ArtistReportRequest $request
     * @param Artist $artist
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(ArtistReportRequest $request, Artist $artist)
    {
        $artist->reports()->updateOrCreate(
            [
                'user_id' => Auth::id(),
                'type'    => $request->type
            ],
            [
                'description' => $request->description
            ]
        );

        return response()->json([
            'message' => Lang::get('messages.artist.report')
        ]);
    }
}
