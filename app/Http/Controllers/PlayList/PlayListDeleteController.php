<?php

namespace App\Http\Controllers\PlayList;

use Auth;
use App\Models\PlayList;
use App\Http\Controllers\Controller;
use App\Http\Requests\PlayList\PlayListDeleteRequest;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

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
        if ($playList->owner_id !== Auth::id())
            throw new NotFoundHttpException;

        $playList->delete();
        return response()->json([], 204);
    }
}
