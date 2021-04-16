<?php

namespace App\Http\Controllers\Admin\Artist;

use Lang;
use App\Models\Artist;
use App\Scopes\ActiveScope;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Artist\ArtistExplodeRequest;

class ArtistExplodeController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param ArtistExplodeRequest $request
     * @param Artist $artist
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(ArtistExplodeRequest $request, Artist $artist)
    {
        $separator = $request->separator ?? $this->getSeparator($artist->name_en);
        $artists = explode($separator, $artist->name_en);

        $artistsId = [];

        foreach ($artists as $item) {
            $slug = Str::slug($item);
            $name = Str::of($item)->title()->replace('-', ' ')->trim();
            $newArtist = Artist::withoutGlobalScope(ActiveScope::class)
                ->firstOrCreate(['slug' => $slug], ['name_en' => $name]);
            $artistsId[] = $newArtist->id;
        }

        $artist->albums()->withoutGlobalScopes()->each(function ($query) use ($artist, $artistsId) {
            $query->artists()->detach($artist->id);
            $query->artists()->syncWithoutDetaching($artistsId);
        });

        $artist->forceDelete();

        return response()->json([
            'data'    => $artistsId,
            'message' => Lang::get('messages.artist.explode'),
        ]);
    }

    /**
     * @param string $name
     * @return string
     */
    private function getSeparator(string $name): string
    {
        if (str_contains($name, ',')) return ',';
        if (str_contains($name, '&')) return '&';
        return '|';
    }
}
