<?php

namespace App\Http\Requests\Auth;

use App\Enums\OAuth\OAuthProviderEnum;
use Illuminate\Foundation\Http\FormRequest;

class OAuthRequest extends FormRequest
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
            'token'    => 'required',
            'id_token' => 'required',
            'provider' => 'required|in:' . OAuthProviderEnum::implode()
        ];
    }
}
