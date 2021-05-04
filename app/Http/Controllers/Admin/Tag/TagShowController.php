<?php

namespace App\Http\Controllers\Admin\Tag;

use App\Models\Tag;
use App\Scopes\ActiveScope;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Requests\Admin\Tag\TagShowRequest;
use App\Http\Resources\Admin\Tag\TagShowResource;

class TagShowController extends Controller
{
    /**
     * Handle the incoming request.
     * @param TagShowRequest $request
     * @param Tag $tag
     * @return TagShowResource
     */
    public function __invoke(TagShowRequest $request, Tag $tag)
    {
        return TagShowResource::make($tag);
    }
}
