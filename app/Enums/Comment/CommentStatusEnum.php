<?php

namespace App\Enums\Post;

use App\Enums\Enum;

final class CommentStatusEnum extends Enum
{
    const New = 'new';
    const Accepted = 'accepted';
    const Rejected = 'rejected';
}
