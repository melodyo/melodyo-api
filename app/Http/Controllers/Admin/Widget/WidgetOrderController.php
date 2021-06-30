<?php

namespace App\Http\Controllers\Admin\Widget;

use Lang;
use App\Models\Widget;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Widget\WidgetOrderRequest;

class WidgetOrderController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param WidgetOrderRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(WidgetOrderRequest $request)
    {
        foreach ($request->widgets as $widget) {
            Widget::find($widget['id'])->update(['order' => $widget['order']]);
        }
        return response()->json(['message' => Lang::get('messages.widget.order')]);
    }
}
