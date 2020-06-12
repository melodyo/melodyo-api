<?php

namespace App\Http\Controllers\Admin\Music;

use Lang;
use App\Models\Music;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MusicDeleteController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param Music $music
     */
    public function __invoke(Request $request, Music $music)
    {
        $music->delete();
        return response()->json([
            'message' => Lang::get('messages.music.deleted')
        ]);
    }
}
