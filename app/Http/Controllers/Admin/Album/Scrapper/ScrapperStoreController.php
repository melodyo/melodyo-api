<?php

namespace App\Http\Controllers\Admin\Album\Scrapper;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Album\Scrapper\ScrapperStoreRequest;
use App\Models\Album;
use Illuminate\Http\Request;

class ScrapperStoreController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param ScrapperStoreRequest $request
     * @param Album $album
     * @return void
     */
    public function __invoke(ScrapperStoreRequest $request, Album $album)
    {
        $album->scrapper()->create($request->validate());
    }
}
