<?php

namespace App\Http\Controllers\Slide;

use App\Models\Slide;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Requests\Slide\SlideIndexRequest;
use App\Http\Resources\Slide\SlideIndexResource;

class SlideIndexController extends Controller
{
    /** @var Builder $query */
    protected $query;

    /** @var int $paginate */
    protected $paginate;

    /**
     * ArtistIndexController constructor.
     *
     */
    public function __construct()
    {
        $this->query = Slide::query();
    }

    /**
     * Handle the incoming request.
     *
     * @param SlideIndexRequest $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(SlideIndexRequest $request)
    {
        $slides = QueryBuilder::for($this->query)
            ->defaultSort('order')
            ->get();

        return SlideIndexResource::collection($slides);
    }
}
