<?php

namespace App\Http\Requests\PlayList;

use App\Enums\PlayList\PlayListGetEnum;
use Illuminate\Foundation\Http\FormRequest;

class PlayListIndexRequest extends FormRequest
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
            'get' => 'sometimes|in:' . PlayListGetEnum::implode()
        ];
    }
}
