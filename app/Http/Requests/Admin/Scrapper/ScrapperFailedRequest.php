<?php

namespace App\Http\Requests\Admin\Scrapper;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class ScrapperFailedRequest
 * @package App\Http\Requests\Admin\Scrapper
 *
 * @property string url
 */
class ScrapperFailedRequest extends FormRequest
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
            'url' => 'required|url|unique:scrappers,url'
        ];
    }
}
