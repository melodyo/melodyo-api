<?php

namespace App\Http\Controllers\Admin\Scrapper;

use App\Http\Controllers\Controller;
use App\Models\Scrapper;
use Illuminate\Http\Request;
use Lang;

class ScrapperDeleteController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param Scrapper $scrapper
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(Request $request, Scrapper $scrapper)
    {
        $scrapper->delete();

        return response()->json([
            'message' => Lang::get('messages.scrapper.delete')
        ], 202);
    }
}
