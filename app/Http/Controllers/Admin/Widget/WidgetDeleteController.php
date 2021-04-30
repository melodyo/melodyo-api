<?php

namespace App\Http\Controllers\Admin\Widget;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Widget\WidgetDeleteRequest;
use App\Models\Widget;
use Illuminate\Http\Request;
use Lang;

class WidgetDeleteController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param WidgetDeleteRequest $request
     * @param Widget $widget
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(WidgetDeleteRequest $request, Widget $widget)
    {
        $widget->delete();

        return response()->json([
            'message' => Lang::get('messages.widget.deleted')
        ], 202);
    }
}
