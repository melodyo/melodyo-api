<?php

namespace App\Http\Requests\Admin\Slide;

use App\Enums\Slide\SlideLangEnum;
use Illuminate\Foundation\Http\FormRequest;

class SlideUpdateRequest extends FormRequest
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
            'link'  => 'sometimes|url|max:128',
            'image' => 'sometimes|image|max:2048',
            'order' => 'sometimes|integer|min:1|unique:slides,order,' . request('slide')->id,
            'group' => 'sometimes|string|max:64',
            'lang'  => 'sometimes|string|in:' . SlideLangEnum::implode(),
        ];
    }
}
