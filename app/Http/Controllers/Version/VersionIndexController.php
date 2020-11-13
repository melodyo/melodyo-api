<?php

namespace App\Http\Controllers\Version;

use App\Enums\Version\VersionTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Version\VersionIndexRequest;
use App\Http\Resources\Version\VersionIndexResource;
use App\Models\Version;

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
        $last_mandatory = Version::all()->where('type', VersionTypeEnum::MANDATORY)->last();
        if ($last_mandatory && $request->code < $last_mandatory->code)
            return VersionIndexResource::make(VersionTypeEnum::MANDATORY);

        $last_recommended = Version::all()->where('type', VersionTypeEnum::RECOMMENDED)->last();
        if ($last_recommended && $request->code < $last_recommended->code)
            return VersionIndexResource::make(VersionTypeEnum::RECOMMENDED);

        return VersionIndexResource::make(VersionTypeEnum::NORMAL);
    }
}
