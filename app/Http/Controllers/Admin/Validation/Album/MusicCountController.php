<?php

namespace App\Http\Controllers\Admin\Validation\Album;

use Lang;
use App\Models\Album;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Enums\Album\AlbumStatusEnum;

class MusicCountController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(Request $request)
    {
        $albumIds = Album::query()->withoutGlobalScopes()
            ->withCount(['musics' => function($query) { $query->withoutGlobalScopes(); }])
            ->get()
            ->where('musics_count', 0)
            ->where('status', '<>', AlbumStatusEnum::NEW)
            ->pluck('id');

        Album::query()->withoutGlobalScopes()
            ->whereIn('id', $albumIds)
            ->update(['status' => AlbumStatusEnum::NEW]);

        return response()->json([
            'message' => Lang::get('messages.validation.albums.musicCount', ['number' => count($albumIds)])
        ]);
    }
}
