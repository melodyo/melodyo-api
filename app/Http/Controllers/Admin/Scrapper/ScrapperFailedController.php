<?php

namespace App\Http\Controllers\Admin\Scrapper;

use Lang;
use App\Models\Scrapper;
use App\Http\Controllers\Controller;
use App\Enums\Scrapper\ScrapperStatusEnum;
use App\Http\Requests\Admin\Scrapper\ScrapperFailedRequest;

class ScrapperFailedController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(ScrapperFailedRequest $request)
    {
        $scrapper = Scrapper::create([
            'url'    => $request->url,
            'status' => ScrapperStatusEnum::FIELD
        ]);

        return response()->json([
            'data'    => $scrapper,
            'message' => Lang::get('messages.scrapper.not_exists')
        ]);
    }
}
