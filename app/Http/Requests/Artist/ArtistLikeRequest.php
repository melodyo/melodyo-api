<?php

namespace App\Http\Requests\Artist;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property boolean like
 */
class ArtistLikeRequest extends FormRequest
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
            'like' => 'required|boolean'
        ];
    }
}
