<?php

namespace App\Http\Requests\Admin\Tag;

use Illuminate\Foundation\Http\FormRequest;

class TagUpdateRequest extends FormRequest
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
            'slug'        => 'string|max:255|unique:tags,slug,' . request('any_tag')->id,
            'name_en'     => 'string|max:255',
            'name_fa'     => 'string|max:255',
            'active'      => 'boolean|max:255',
            'description' => 'string|max:1023',
        ];
    }
}
