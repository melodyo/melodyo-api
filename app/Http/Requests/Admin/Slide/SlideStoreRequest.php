<?php

namespace App\Http\Requests\Admin\Slide;

use App\Enums\Slide\SlideLangEnum;
use Illuminate\Foundation\Http\FormRequest;

class SlideStoreRequest extends FormRequest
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
            'link'  => 'required|url|max:128',
            'image' => 'required|image|max:2048',
            'order' => 'required|integer|min:1|unique:slides,order',
            'group' => 'required|string|max:64',
            'lang'  => 'required|string|in:' . SlideLangEnum::implode(),
        ];
    }
}
