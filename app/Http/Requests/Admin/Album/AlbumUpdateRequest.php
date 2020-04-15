<?php

namespace App\Http\Requests\Admin\Album;

use Illuminate\Foundation\Http\FormRequest;

class AlbumUpdateRequest extends FormRequest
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
            'name_en'      => 'required|max:191',
            'name_fa'      => 'nullable|string|max:191',
            'subtitle'     => 'required|max:191',
            'star'         => 'required|numeric|min:1|max:5',
            'status'       => 'boolean',
            'description'  => 'nullable|string',
            'released_at'  => 'nullable|date',
            'tags_id'      => 'array',
            'tags_id.*'    => 'integer|exists:tags,id',
            'artists_id'   => 'array',
            'artists_id.*' => 'integer|exists:artists,id'
        ];
    }
}
