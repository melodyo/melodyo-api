<?php

namespace App\Enums\Comment;

use App\Enums\Enum;

final class CommentStatusEnum extends Enum
{
    const New = 'new';
    const Accepted = 'accepted';
    const Rejected = 'rejected';
}
