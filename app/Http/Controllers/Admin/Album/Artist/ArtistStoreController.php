<?php

namespace App\Http\Controllers\Admin\Album\Artist;

use Lang;
use App\Models\Album;
use App\Models\Artist;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Album\Artist\ArtistStoreRequest;

class ArtistStoreController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param ArtistStoreRequest $request
     * @param Album $album
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(ArtistStoreRequest $request, Album $album)
    {
        $artistsId = [];

        foreach (explode(',', $request->artist) as $item) {
            if (!$item) continue;
            $artist = Artist::firstOrCreate(['slug' => Str::slug($item)], ['name_en' => trim($item)]);
            $artistsId[] = $artist->id;
        }

        foreach ($request->artists ?? [] as $item) {
            if (!$item) continue;
            $artistName = Str::of($item)->title()->replace('-', ' ');
            $artist = Artist::firstOrCreate(['slug' => $item], ['name_en' => $artistName]);
            $artistsId[] = $artist->id;
        }

        $album->artists()->sync(array_unique($artistsId));

        return response()->json([
            'data'    => $artistsId,
            'message' => Lang::get('messages.album.artists.store')
        ]);
    }
}
