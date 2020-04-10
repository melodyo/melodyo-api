<?php

namespace App\Http\Controllers\Artist;

use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Requests\Artist\ArtistShowRequest;
use App\Http\Resources\Category\CategoryShowResource;

class ArtistShowController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param ArtistShowRequest $request
     * @param $category
     * @return CategoryShowResource
     */
    public function __invoke(ArtistShowRequest $request, $category)
    {
        $category = QueryBuilder::for(Category::class)
            ->allowedIncludes('tags')
            ->find($category);

        return CategoryShowResource::make($category);
    }
}
