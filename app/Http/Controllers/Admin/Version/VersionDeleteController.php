<?php

namespace App\Http\Controllers\Admin\Version;

use Lang;
use App\Models\Version;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Version\VersionDeleteRequest;

class VersionDeleteController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param VersionDeleteRequest $request
     * @param Version $version
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function __invoke(VersionDeleteRequest $request, Version $version)
    {
        $version->delete();

        return response()->json([
            'message' => Lang::get('messages.version.deleted')
        ], 202);
    }
}
