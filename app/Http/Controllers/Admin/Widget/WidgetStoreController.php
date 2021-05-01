<?php

namespace App\Http\Controllers\Admin\Widget;

use Lang;
use App\Models\Widget;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Widget\WidgetStoreRequest;
use App\Http\Resources\Admin\Widget\WidgetShowResource;

class WidgetStoreController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(WidgetStoreRequest $request)
    {
        $widget = Widget::create($request->validated());

        return response()->json([
            'data'    => WidgetShowResource::make($widget),
            'message' => Lang::get('messages.widget.created'),
        ]);
    }
}
