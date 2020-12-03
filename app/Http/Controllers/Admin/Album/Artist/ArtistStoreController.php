<?php

namespace App\Http\Controllers\Admin\Album\Artist;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Album\Artist\ArtistStoreRequest;
use App\Models\Album;
use App\Models\Artist;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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
            $artist = Artist::firstOrCreate(['name_en' => $item]);
            $artistsId[] = $artist->id;
        }

        foreach ($request->artists as $item) {
            $artistName = Str::of($item)->title()->replace('-', ' ');
            $artist = Artist::firstOrCreate(['name_en' => $artistName]);
            $artistsId[] = $artist->id;
        }

        $album->artists()->attach(array_unique($artistsId));

        return response()->json(['message' => '']);
    }
}
