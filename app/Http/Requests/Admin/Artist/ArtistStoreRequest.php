<?php

namespace App\Http\Requests\Admin\Artist;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ArtistStoreRequest extends FormRequest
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
            'name_fa' => 'required|max:191',
            'name_en' => [
                'required',
                'max:191',
                Rule::unique('artists')->where(function ($query) {
                    return $query->where('slug', Str::slug(request()->name_en));
                })],
            'bio'     => 'sometimes',
        ];
    }
}
