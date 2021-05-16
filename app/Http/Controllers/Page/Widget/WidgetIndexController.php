<?php

namespace App\Http\Controllers\Page\Widget;

use Lang;
use App\Models\Page;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Widget\WidgetIndexResource;

class WidgetIndexController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param Page $page
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(Request $request, Page $page)
    {
        $widgets = $page->widgets()
            ->where('lang', Lang::locale())
            ->orderBy('order')
            ->paginate();
        return WidgetIndexResource::collection($widgets);
    }
}
