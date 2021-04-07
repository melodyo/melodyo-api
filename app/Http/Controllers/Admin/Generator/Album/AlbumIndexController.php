<?php

namespace App\Http\Controllers\Admin\Generator\Album;

use App\Models\Album;
use App\Scopes\Album\StatusScope;
use App\Enums\Album\AlbumStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Generator\Album\AlbumIndexRequest;
use App\Http\Resources\Admin\Generator\Album\AlbumIndexResource;

class AlbumIndexController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @return AlbumIndexResource
     */
    public function __invoke(AlbumIndexRequest $request)
    {
        $albums = Album::query()
            ->withoutGlobalScope(StatusScope::class)
            ->where('status', AlbumStatusEnum::SCRAPPED)
            ->get('id')
            ->pluck('id');

        return AlbumIndexResource::make($albums);
    }
}
