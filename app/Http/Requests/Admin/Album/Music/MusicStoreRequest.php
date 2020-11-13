<?php

namespace App\Http\Requests\Admin\Album\Music;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MusicStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'title'        => [
                'required',
                'string',
                Rule::unique('musics')->where(function ($query) {
                    return $query->where('album_id', request()->album->id)
                        ->where('title', request()->title);
                })
            ],
            'track_number' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('musics')->where(function ($query) {
                    return $query->where('album_id', request()->album->id)
                        ->where('track_number', request()->track_number);
                })
            ],
            'path'         => 'required|file|mimes:mpga,mp3|max:51200' // 50 * 1024
        ];
    }
}
