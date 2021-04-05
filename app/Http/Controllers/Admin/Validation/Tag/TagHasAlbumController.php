<?php

namespace App\Http\Controllers\Admin\Validation\Tag;

use Lang;
use App\Models\Tag;
use App\Scopes\ActiveScope;
use Illuminate\Http\Request;
use App\Enums\Album\AlbumStatusEnum;
use App\Http\Controllers\Controller;

class TagHasAlbumController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(Request $request)
    {
        $tags = Tag::query()
            ->withoutGlobalScope(ActiveScope::class)
            ->where('active', 0)
            ->whereHas('albums', function ($query) {
                return $query->where('albums.status', AlbumStatusEnum::REVIEWED);
            });


        $count = $tags->count();
        $tags->update(['active' => 1]);

        return response()->json([
            'message' => Lang::get(
                'messages.validation.artists.hasAlbum',
                ['number' => $count]
            )
        ]);
    }
}
