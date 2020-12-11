<?php

namespace App\Http\Controllers\Admin\Scrapper;

use Lang;
use App\Models\Scrapper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Scrapper\ScrapperCheckRequest;

class ScrapperCheckController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param ScrapperCheckRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(ScrapperCheckRequest $request)
    {
        $exist = Scrapper::query()->where('url', $request->url)->exists();

        return response()->json([
            'message' => Lang::get($exist ? 'messages.scrapper.exists' : 'messages.scrapper.not_exists')
        ], $exist ? 409 : 200);
    }
}
