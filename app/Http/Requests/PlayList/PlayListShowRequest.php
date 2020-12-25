<?php

namespace App\Http\Requests\PlayList;

use Gate;
use App\Models\PlayList;
use Illuminate\Foundation\Http\FormRequest;

class PlayListShowRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $playListId = request('playList');
        return Gate::allows('show', PlayList::findOrFail($playListId));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            //
        ];
    }
}
