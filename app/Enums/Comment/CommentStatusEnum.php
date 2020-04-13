<?php

namespace App\Enums\Comment;

use App\Enums\Enum;

final class CommentStatusEnum extends Enum
{
    const NEW = 'new';
    const ACCEPTED = 'accepted';
    const REJECTED = 'rejected';
}
