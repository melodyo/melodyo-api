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
    private \Illuminate\Database\Eloquent\Builder $query;

    /**
     * TagShowController constructor.
     */
    public function __construct()
    {
        $this->query = Tag::query()->withoutGlobalScope(ActiveScope::class);
    }

    /**
     * Handle the incoming request.
     * @param TagShowRequest $request
     * @param int $tag
     * @return TagShowResource
     */
    public function __invoke(TagShowRequest $request, int $tag)
    {
        $album = QueryBuilder::for($this->query)
            ->findOrFail($tag);

        return TagShowResource::make($album);
    }
}
