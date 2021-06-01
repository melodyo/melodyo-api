<?php

namespace App\Http\Requests\Admin\Scrapper;

use App\Enums\Scrapper\ScrapperStatusEnum;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class ScrapperFailedRequest
 * @package App\Http\Requests\Admin\Scrapper
 *
 * @property string url
 */
class ScrapperStoreRequest extends FormRequest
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
            'url'    => 'required|url|unique:scrappers,url',
            'status' => 'required|string|in:' . ScrapperStatusEnum::implode()
        ];
    }
}
