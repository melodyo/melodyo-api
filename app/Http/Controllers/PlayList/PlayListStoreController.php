<?php

namespace App\Http\Controllers\PlayList;

use Auth;
use Lang;
use App\Http\Controllers\Controller;
use App\Http\Requests\PlayList\PlayListStoreRequest;
use App\Http\Resources\PlayList\PlayListShowResource;

class PlayListStoreController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(PlayListStoreRequest $request)
    {
        $playList = Auth::user()->playLists()->create($request->validated());

        if ($request->has('image'))
            $playList
                ->addMediaFromRequest('image')
                ->toMediaCollection('image');

        return response()->json([
            'data'    => PlayListShowResource::make($playList),
            'message' => Lang::get('messages.playList.created')
        ], 201);
    }
}
