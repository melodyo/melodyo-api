<?php

namespace App\Http\Requests\Admin\Tag;

use Illuminate\Foundation\Http\FormRequest;

class TagStoreRequest extends FormRequest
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
            'category_id' => 'required|integer|exists:categories,id',
            'slug'        => 'required|string|max:255|unique:tags,slug',
            'name_en'     => 'required|string|max:255|unique:tags,name_en',
            'name_fa'     => 'string|max:255',
            'active'      => 'boolean|max:255',
            'description' => 'string|max:1023',
        ];
    }
}
