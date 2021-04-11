<?php

namespace App\Http\Controllers\Admin\Artist;

use DB;
use Lang;
use App\Models\Artist;
use App\Scopes\ActiveScope;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Artist\ArtistMergeRequest;

class ArtistMergeController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param ArtistMergeRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(ArtistMergeRequest $request)
    {
        $albums = DB::table('album_artist')
            ->whereIn('artist_id', $request->artists)
            ->get('album_id')
            ->pluck('album_id')
            ->unique()
            ->values();

        Artist::query()
            ->withoutGlobalScope(ActiveScope::class)
            ->find($request->validArtist)
            ->albums()
            ->syncWithoutDetaching($albums);

        $deletedArtists = array_diff($request->artists, [$request->validArtist]);
        foreach ($deletedArtists as $artistId) {
            Artist::query()
                ->withoutGlobalScope(ActiveScope::class)
                ->find($artistId)
                ->forceDelete();
        }

        return response()->json([
            'data'    => $albums,
            'message' => Lang::get('messages.artist.merge'),
        ]);
    }
}
