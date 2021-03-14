<?php

namespace App\Http\Controllers\Admin\Version;

use Lang;
use Storage;
use App\Models\Version;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Version\VersionUpdateRequest;
use App\Http\Resources\Admin\Version\VersionShowResource;

class VersionUpdateController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param VersionUpdateRequest $request
     * @param Version $version
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(VersionUpdateRequest $request, Version $version)
    {
        $version->update($request->validated());

        if ($request->has('file'))
            Storage::disk('versions')->putFileAs('./', $request->file, "melodyo-{$request->name}.apk");

        return response()->json([
            'data'    => VersionShowResource::make($version),
            'message' => Lang::get('messages.version.updated')
        ], 200);
    }
}
