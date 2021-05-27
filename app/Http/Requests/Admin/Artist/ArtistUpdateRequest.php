<?php

namespace App\Http\Requests\Admin\Artist;

use Lang;
use Illuminate\Support\Str;
use Illuminate\Foundation\Http\FormRequest;

class ArtistUpdateRequest extends FormRequest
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
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        if ($this->name_en)
            $this->merge([
                'slug' => Str::slug($this->name_en),
            ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name_fa' => 'sometimes|string|max:191',
            'name_en' => 'sometimes|string|max:191',
            'slug'    => 'sometimes|string|unique:artists,slug,' . request()->id,
            'bio'     => 'sometimes|string',
            'active'  => 'sometimes|boolean',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'slug' => Lang::get('validation.name_en'),
        ];
    }
}
