<?php

namespace App\Http\Controllers\Admin\Version;

use App\Models\Version;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Version\VersionShowRequest;
use App\Http\Resources\Admin\Version\VersionShowResource;

class VersionShowController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param VersionShowRequest $request
     * @param Version $version
     * @return VersionShowResource
     */
    public function __invoke(VersionShowRequest $request, Version $version)
    {
        return VersionShowResource::make($version);
    }
}
