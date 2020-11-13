<?php

namespace App\Http\Controllers\Admin\Music;

use Lang;
use App\Models\Music;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Music\MusicUpdateRequest;

class MusicUpdateController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param MusicUpdateRequest $request
     * @param Music $music
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(MusicUpdateRequest $request, Music $music)
    {
        $music->update($request->validated());
        return response()->json([
            'message' => Lang::get('messages.music.updated'),
        ]);
    }
}
