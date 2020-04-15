<?php

namespace App\Http\Requests\Admin\Album;

use App\Http\Requests\SetRequest;

/**
 * Class AlbumIndexRequest
 *
 * @package App\Http\Requests\v1\Artist
 *
 */
class AlbumIndexRequest extends SetRequest {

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
            //
        ];
    }
}
