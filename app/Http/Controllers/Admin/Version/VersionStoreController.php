<?php

namespace App\Http\Controllers\Admin\Version;

use Lang;
use Storage;
use App\Models\Version;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Version\VersionStoreRequest;
use App\Http\Resources\Admin\Version\VersionShowResource;

class VersionStoreController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(VersionStoreRequest $request)
    {
        $version = Version::create($request->validated());

        Storage::disk('versions')->putFileAs('./', $request->file, "melodyo-{$request->name}.apk");

        return response()->json([
            'data'    => VersionShowResource::make($version),
            'message' => Lang::get('messages.version.created')
        ], 201);
    }
}
