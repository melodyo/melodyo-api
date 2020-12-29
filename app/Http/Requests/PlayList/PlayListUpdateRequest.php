<?php

namespace App\Http\Requests\PlayList;

use Gate;
use App\Models\PlayList;
use Illuminate\Foundation\Http\FormRequest;

class PlayListUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $playListId = request('playList')->id;
        return Gate::allows('update', PlayList::findOrFail($playListId));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name'      => 'required|string|max:128',
            'shareable' => 'sometimes|boolean',
            'image'     => 'sometimes|image|max:2048',
        ];
    }
}
