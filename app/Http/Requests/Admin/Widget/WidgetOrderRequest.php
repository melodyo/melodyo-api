<?php

namespace App\Http\Requests\Admin\Widget;

use Illuminate\Foundation\Http\FormRequest;

class WidgetOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'widgets'         => 'required|array',
            'widgets.*.id'    => 'required|integer|exists:widgets,id',
            'widgets.*.order' => 'required|integer|min:1',
        ];
    }
}
