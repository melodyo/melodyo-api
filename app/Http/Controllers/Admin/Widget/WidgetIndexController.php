<?php

namespace App\Http\Controllers\Admin\Widget;

use App\Models\Widget;
use App\Http\Controllers\Controller;
use Spatie\QueryBuilder\QueryBuilder;
use App\Http\Requests\Admin\Widget\WidgetIndexRequest;
use App\Http\Resources\Admin\Widget\WidgetIndexResource;

class WidgetIndexController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param WidgetIndexRequest $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(WidgetIndexRequest $request)
    {
        $widgets = QueryBuilder::for(Widget::query())
            ->allowedFilters('lang')
            ->defaultSort('order')
            ->get();
        return WidgetIndexResource::collection($widgets);
    }
}
