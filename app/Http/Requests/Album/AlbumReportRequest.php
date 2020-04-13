<?php

namespace App\Http\Requests\Album;

use App\Enums\Report\ReportTypeEnum;
use Illuminate\Foundation\Http\FormRequest;

/**
 * @property string type
 * @property string description
 */
class AlbumReportRequest extends FormRequest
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
            'type'        => 'required|in:' . ReportTypeEnum::implode(),
            'description' => 'required|min:6|max:191'
        ];
    }
}
