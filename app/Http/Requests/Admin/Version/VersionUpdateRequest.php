<?php

namespace App\Http\Requests\Admin\Version;

use App\Enums\Version\VersionTypeEnum;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class VersionUpdateRequest
 * @package App\Http\Requests\Admin\Version
 *
 * @property string name
 * @property string code
 * @property string type
 * @property mixed file
 */
class VersionUpdateRequest extends FormRequest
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
            'name' => 'sometimes|regex:/^\d+\.\d+\.\d+$/|unique:versions,name,' . request('version')->id,
            'code' => 'sometimes|integer|unique:versions,code,' . request('version')->id,
            'type' => 'sometimes|in:' . VersionTypeEnum::implode(),
            'file' => 'sometimes|file',
        ];
    }
}
