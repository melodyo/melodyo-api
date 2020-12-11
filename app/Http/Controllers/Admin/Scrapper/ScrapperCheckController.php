<?php

namespace App\Http\Controllers\Admin\Scrapper;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Scrapper\ScrapperCheckRequest;
use App\Models\Scrapper;
use Illuminate\Http\Request;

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
        return response()->json(null, $exist ? 409 : 200);
    }
}
