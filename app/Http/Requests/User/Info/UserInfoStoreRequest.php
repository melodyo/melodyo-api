<?php

namespace App\Http\Requests\User\Info;

use Illuminate\Foundation\Http\FormRequest;

class UserInfoStoreRequest extends FormRequest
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
            'key'   => 'required|string|max:64|unique:user_info,key',
            'value' => 'required|string|max:512',
        ];
    }
}
