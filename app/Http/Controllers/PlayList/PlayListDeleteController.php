<?php

namespace App\Http\Controllers\PlayList;

use Lang;
use App\Models\PlayList;
use App\Http\Controllers\Controller;
use App\Http\Requests\PlayList\PlayListDeleteRequest;

class PlayListDeleteController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param PlayListDeleteRequest $request
     * @param PlayList $playList
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function __invoke(PlayListDeleteRequest $request, PlayList $playList)
    {
        $playList->delete();

        return response()->json([
            'message' => Lang::get('messages.playList.deleted')
        ], 202);
    }
}
