<?php

namespace App\Http\Controllers\Admin\Scrapper;

use Lang;
use App\Models\Scrapper;
use App\Http\Controllers\Controller;
use App\Enums\Scrapper\ScrapperStatusEnum;
use App\Http\Requests\Admin\Scrapper\ScrapperStoreRequest;

class ScrapperStoreController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(ScrapperStoreRequest $request)
    {
        $scrapper = Scrapper::create($request->validated());

        return response()->json([
            'data'    => $scrapper,
            'message' => Lang::get('messages.scrapper.not_exists')
        ]);
    }
}
