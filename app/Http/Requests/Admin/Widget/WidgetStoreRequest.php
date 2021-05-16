<?php

namespace App\Http\Requests\Admin\Widget;

use App\Enums\Widget\WidgetLangEnum;
use Illuminate\Validation\Rule;
use App\Enums\Widget\WidgetTypeEnum;
use Illuminate\Foundation\Http\FormRequest;

class WidgetStoreRequest extends FormRequest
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
            'title'   => 'string|max:255',
            'page_id' => 'required|integer|exists:pages,id',
            'type'    => 'required|string|in:' . WidgetTypeEnum::implode(),
            'style'   => 'string|max:255',
            'query'   => 'string|max:255',
            'lang'    => 'string|in:' . WidgetLangEnum::implode(),
            'order'   => [
                'required',
                'integer',
                Rule::unique('widgets')
                    ->where('lang', request('lang'))
                    ->where('order', request('order'))
                    ->where('page_id', request('page_id'))
            ],
        ];
    }
}
