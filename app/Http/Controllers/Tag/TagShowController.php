<?php

namespace App\Http\Controllers\Tag;

use App\Models\Tag;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Resources\Tag\TagShowResource;

class TagShowController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $tag
     * @return TagShowResource
     */
    public function __invoke(Request $request, int $tag)
    {
        $tag = QueryBuilder::for(Tag::query()->active())
            ->allowedIncludes('albums')
            ->findOrFail($tag);

        return TagShowResource::make($tag);
    }
}
