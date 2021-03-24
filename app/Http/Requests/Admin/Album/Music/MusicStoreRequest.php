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
            'title'  => [
                'required',
                'string',
                'max:255',
                Rule::unique('musics')->where(function ($query) {
                    return $query->where('album_id', request()->any_album->id)
                        ->where('title', request()->title);
                })
            ],
            'number' => [
                'required',
                'integer',
                'min:1',
                'max:255',
                Rule::unique('musics')->where(function ($query) {
                    return $query->where('album_id', request()->any_album->id)
                        ->where('number', request()->number);
                })
            ],
            'file'   => 'required|file'
        ];
    }
}
