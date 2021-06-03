<?php

namespace App\Http\Requests\Comment;

use Gate;
use App\Models\Comment;
use Illuminate\Foundation\Http\FormRequest;

class CommentChildrenRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $commentId = request('comment')->id;
        return Gate::allows('view', Comment::findOrFail($commentId));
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
