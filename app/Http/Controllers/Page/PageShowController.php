<?php

namespace App\Http\Controllers\Page;

use App\Models\Page;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Requests\Page\PageShowRequest;
use App\Http\Resources\Page\PageShowResource;

class PageShowController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param PageShowRequest $request
     * @param string $pageSlug
     * @return PageShowResource
     */
    public function __invoke(PageShowRequest $request, string $pageSlug)
    {
        $page = QueryBuilder::for(Page::query())
            ->allowedIncludes('widgets')
            ->where('slug', $pageSlug)
            ->firstOrFail();

        return PageShowResource::make($page);
    }
}
