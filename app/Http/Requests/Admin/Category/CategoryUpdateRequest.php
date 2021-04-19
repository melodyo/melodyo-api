<?php

namespace App\Http\Requests\Admin\Category;

use Illuminate\Foundation\Http\FormRequest;

class CategoryUpdateRequest extends FormRequest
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
        $categoryId = request('any_category')->id;
        return [
            'slug'    => 'max:255|regex:/^[a-z0-9-]+$/|unique:categories,slug,' . $categoryId,
            'name_en' => 'max:255|unique:categories,name_en,' . $categoryId,
            'name_fa' => 'string|max:255|unique:categories,name_fa,' . $categoryId,
            'color'   => 'string|regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/',
            'active'  => 'boolean',
        ];
    }
}
