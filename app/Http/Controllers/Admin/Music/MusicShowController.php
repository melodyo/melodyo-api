<?php

namespace App\Http\Controllers\Admin\Music;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\Music\MusicShowResource;
use App\Models\Music;
use App\Scopes\ActiveScope;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

class MusicShowController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $music
     * @return MusicShowResource
     */
    public function __invoke(Request $request, int $music)
    {
        $music = QueryBuilder::for( Music::query()->withoutGlobalScope(ActiveScope::class))
            ->allowedIncludes('album.artists')
            ->findOrFail($music);

        return MusicShowResource::make($music);
    }
}
