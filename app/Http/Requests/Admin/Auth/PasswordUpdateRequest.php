<?php

namespace App\Http\Requests\Admin\Auth;

use Auth;
use App\Rules\CheckPassword;
use Illuminate\Foundation\Http\FormRequest;

class PasswordUpdateRequest extends FormRequest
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
            'password'     => 'required|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[!@#\\$%\\^&\\*])/',
            'old_password' => ['required', 'min:8', new CheckPassword(Auth::guard('admin')->user()->password)]
        ];
    }
}
