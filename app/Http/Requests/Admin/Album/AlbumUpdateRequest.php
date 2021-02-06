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
            'name_en'      => 'sometimes|string|max:191',
            'name_fa'      => 'sometimes|string|max:191',
            'subtitle'     => 'sometimes|string|max:191',
            'star'         => 'sometimes|numeric|min:1|max:5',
            'active'       => 'sometimes|boolean',
            'description'  => 'sometimes|string',
            'released_at'  => 'sometimes|date',
            'tags_id'      => 'sometimes|array',
            'tags_id.*'    => 'integer|exists:tags,id',
            'artists_id'   => 'sometimes|array',
            'artists_id.*' => 'integer|exists:artists,id'
        ];
    }
}
