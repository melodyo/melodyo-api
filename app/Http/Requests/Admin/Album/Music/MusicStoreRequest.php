<?php

namespace App\Http\Requests\Admin\Album\Music;

use Illuminate\Foundation\Http\FormRequest;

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
            'title'        => 'required|string',
            'track_number' => 'required|integer|min:1',
            'path'         => 'required|file|mimes:mpga|max:51200'
        ];
    }
}
