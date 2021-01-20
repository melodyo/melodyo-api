<?php

namespace App\Http\Controllers\Page;

use App\Http\Controllers\Controller;
use App\Http\Requests\Page\PageShowRequest;
use App\Http\Resources\Page\PageShowResource;
use App\Models\Page;
use Illuminate\Http\Request;

class PageShowController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param PageShowRequest $request
     * @param Page $page
     * @return PageShowResource
     */
    public function __invoke(PageShowRequest $request, Page $page)
    {
        return PageShowResource::make($page);
    }
}
