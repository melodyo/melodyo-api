<?php

namespace App\Http\Requests\Admin\Widget;

use App\Enums\Widget\WidgetTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WidgetUpdateRequest extends FormRequest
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
        $widget = request('widget');
        return [
            'title' => 'string|max:255',
            'type'  => 'string|in:' . WidgetTypeEnum::implode(),
            'style' => 'string|max:255',
            'query' => 'string|max:255',
            'order' => [
                'integer',
                Rule::unique('widgets')
                    ->whereNot('id', $widget->id)
                    ->where('page_id', $widget->page_id)
                    ->where('order', request('order'))
            ],
        ];
    }
}
