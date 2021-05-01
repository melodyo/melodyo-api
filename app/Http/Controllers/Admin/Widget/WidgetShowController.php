<?php

namespace App\Http\Controllers\Admin\Widget;

use App\Models\Widget;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Widget\WidgetShowRequest;
use App\Http\Resources\Admin\Widget\WidgetShowResource;

class WidgetShowController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param WidgetShowRequest $request
     * @param Widget $widget
     * @return WidgetShowResource
     */
    public function __invoke(WidgetShowRequest $request, Widget $widget)
    {
        return WidgetShowResource::make($widget);
    }
}
