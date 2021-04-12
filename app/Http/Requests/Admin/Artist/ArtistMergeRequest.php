<?php

namespace App\Http\Requests\Admin\Artist;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class ArtistMergeRequest
 * @package App\Http\Requests\Admin\Artist
 *
 * @property array artists
 */
class ArtistMergeRequest extends FormRequest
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
            'artists'     => 'required|array',
            'artists.*'   => 'required|exists:artists,id',
            'validArtist' => 'required|exists:artists,id',
        ];
    }
}
