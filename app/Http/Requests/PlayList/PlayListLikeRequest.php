<?php

namespace App\Http\Requests\PlayList;

use Gate;
use App\Models\PlayList;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class PlayListLikeRequest
 * @package App\Http\Requests\PlayList
 *
 * @property boolean like
 */
class PlayListLikeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $playListId = request('playList')->id;
        return Gate::allows('like', PlayList::findOrFail($playListId));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'like' => 'required|boolean'
        ];
    }
}
