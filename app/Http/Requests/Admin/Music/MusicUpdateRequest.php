<?php

namespace App\Http\Requests\Admin\Music;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MusicUpdateRequest extends FormRequest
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
                'sometimes',
                'string',
                Rule::unique('musics')->where(function ($query) {
                    return $query->where('id', '!=', request()->music->id)
                        ->where('album_id', request()->music->album_id)
                        ->where('title', request()->title);
                })
            ],
            'track_number' => [
                'sometimes',
                'integer',
                'min:1',
                Rule::unique('musics')->where(function ($query) {
                    return $query->where('id', '!=', request()->music->id)
                        ->where('album_id', request()->music->album_id)
                        ->where('track_number', request()->track_number);
                })
            ],
            'path'         => 'sometimes|file|mimes:mpga|max:51200'
        ];
    }
}
