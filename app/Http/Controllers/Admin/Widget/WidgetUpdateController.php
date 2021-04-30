<?php

namespace App\Http\Controllers\Admin\Widget;

use Lang;
use App\Models\Widget;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Widget\WidgetUpdateRequest;
use App\Http\Resources\Admin\Widget\WidgetShowResource;

class WidgetUpdateController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param WidgetUpdateRequest $request
     * @param Widget $widget
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(WidgetUpdateRequest $request, Widget $widget)
    {
        $widget->update($request->validated());

        return response()->json([
            'data'    => WidgetShowResource::make($widget),
            'message' => Lang::get('messages.widget.updated'),
        ]);
    }
}
