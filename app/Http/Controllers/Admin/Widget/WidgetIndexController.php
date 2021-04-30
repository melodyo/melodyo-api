<?php

namespace App\Http\Controllers\Admin\Widget;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Widget\WidgetIndexRequest;
use App\Http\Resources\Admin\Widget\WidgetIndexResource;
use App\Models\Widget;
use Illuminate\Http\Request;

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
        $widgets = Widget::query()->paginate();
        return WidgetIndexResource::collection($widgets);
    }
}
