<?php

namespace App\Http\Controllers\Version;

use App\Http\Resources\Version\VersionLastResource;
use App\Models\Version;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class VersionLastController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(Request $request)
    {
        $version = Version::all()->last();
        return response()->json([
            'data' => VersionLastResource::make($version),
        ]);
    }
}
