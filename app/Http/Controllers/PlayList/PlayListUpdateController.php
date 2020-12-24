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
        if ($playList->user_id !== Auth::id())
            throw new NotFoundHttpException;

        $playList->update($request->validated());

        return response()->json([
            'data'    => PlayListShowResource::make($playList),
            'message' => Lang::get('messages.playList.updated')
        ], 200);
    }
}
