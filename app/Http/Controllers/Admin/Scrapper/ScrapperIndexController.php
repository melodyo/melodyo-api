<?php

namespace App\Http\Controllers\Admin\Scrapper;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\Scrapper\ScrapperIndexResource;
use App\Models\Scrapper;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

class ScrapperIndexController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(Request $request)
    {
        $scrappers = QueryBuilder::for(Scrapper::query())
            ->allowedFilters(['url', 'status', 'commentable_type'])
            ->paginate();
        return ScrapperIndexResource::collection($scrappers);
    }
}
