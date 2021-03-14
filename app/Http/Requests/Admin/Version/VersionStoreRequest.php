<?php

namespace App\Http\Requests\Admin\Version;

use App\Enums\Version\VersionTypeEnum;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class VersionStoreRequest
 * @package App\Http\Requests\Admin\Version
 *
 * @property string name
 * @property string code
 * @property string type
 * @property mixed file
 */
class VersionStoreRequest extends FormRequest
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
            'name' => 'required|regex:/^\d+\.\d+\.\d+$/|unique:versions,name',
            'code' => 'required|integer|unique:versions,code',
            'type' => 'required|in:' . VersionTypeEnum::implode(),
            'file' => 'required|file',
        ];
    }
}
