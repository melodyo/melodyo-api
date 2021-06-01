<?php

namespace App\Enums\Comment;

use App\Enums\Enum;

final class CommentStatusEnum extends Enum
{
    const INITIALIZED = 'initialized';
    const ACCEPTED = 'accepted';
    const REJECTED = 'rejected';
}
