<?php

namespace App\Http\Controllers\Version;

use Lang;
use App\Models\Version;
use App\Http\Controllers\Controller;
use App\Http\Requests\Version\VersionIndexRequest;
use App\Http\Resources\Version\VersionIndexResource;

class VersionIndexController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param VersionIndexRequest $request
     * @return VersionIndexResource|\Illuminate\Http\JsonResponse
     */
    public function __invoke(VersionIndexRequest $request)
    {
        $version = Version::where('code', $request->code)
            ->firstOrFail();

        return response()->json([
            'data'    => [
                'status' => $version->type,
                'link'   => 'https://myket.ir/app/com.melodyo'
            ],
            'message' => Lang::get('messages.version.type.' . $version->type),
        ]);
    }
}
