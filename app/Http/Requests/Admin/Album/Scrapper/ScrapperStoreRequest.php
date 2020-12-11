<?php

namespace App\Http\Requests\Admin\Album\Scrapper;

use App\Enums\Scrapper\ScrapperSourceEnum;
use App\Enums\Scrapper\ScrapperStatusEnum;
use Illuminate\Foundation\Http\FormRequest;

class ScrapperStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'url'    => 'required|url',
            'source' => 'required|in:' . ScrapperSourceEnum::implode(),
            'status' => 'required|in:' . ScrapperStatusEnum::implode(),
        ];
    }
}
