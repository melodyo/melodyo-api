<?php

namespace App\Http\Controllers\PlayList;

use Auth;
use Lang;
use App\Models\PlayList;
use App\Http\Controllers\Controller;
use App\Http\Requests\PlayList\PlayListUpdateRequest;
use App\Http\Resources\PlayList\PlayListShowResource;

class PlayListUpdateController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param PlayListUpdateRequest $request
     * @param PlayList $playList
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(PlayListUpdateRequest $request, PlayList $playList)
    {
        $playList->update($request->validated());

        if ($request->has('image'))
            $playList
                ->addMediaFromRequest('image')
                ->toMediaCollection('image');

        return response()->json([
            'data'    => PlayListShowResource::make($playList->load('media')),
            'message' => Lang::get('messages.playList.updated')
        ], 200);
    }
}
