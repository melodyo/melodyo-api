<?php

namespace App\Scopes\Comment;

use Illuminate\Database\Eloquent\Scope;
use Illuminate\Database\Eloquent\Model;
use App\Enums\Comment\CommentStatusEnum;
use Illuminate\Database\Eloquent\Builder;

class StatusScope implements Scope
{

    public function apply(Builder $builder, Model $model)
    {
        $builder->where('status', CommentStatusEnum::ACCEPTED);
    }
}
