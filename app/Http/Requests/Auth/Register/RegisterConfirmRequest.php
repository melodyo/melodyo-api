<?php

namespace App\Http\Requests\Auth\Register;

use App\Models\User;
use App\Scopes\VerifyScope;
use Illuminate\Foundation\Http\FormRequest;

class RegisterConfirmRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $user = User::withoutGlobalScope(VerifyScope::class)
            ->where('email', request('email'))
            ->first();
        return $user ? !$user->email_verified_at : false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'email' => 'required|email|exists:users,email',
            'code'  => 'required|digits:5',
        ];
    }
}
