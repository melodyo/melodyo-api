<?php

namespace App\Http\Controllers\Admin\Validation\Artist;

use Lang;
use App\Models\Artist;
use App\Scopes\ActiveScope;
use Illuminate\Http\Request;
use App\Enums\Album\AlbumStatusEnum;
use App\Http\Controllers\Controller;

class ArtistHasAlbumController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     */
    public function __invoke(Request $request)
    {
        $artists = Artist::query()
            ->withoutGlobalScope(ActiveScope::class)
            ->where('active', 0)
            ->whereHas('albums', function ($query) {
                return $query->where('albums.status', AlbumStatusEnum::REVIEWED);
            });

        $count = $artists->count();
        $artists->update(['active' => 1]);

        return response()->json([
            'message' => Lang::get(
                'messages.validation.artists.hasAlbum',
                ['number' => $count]
            )
        ]);
    }
}
