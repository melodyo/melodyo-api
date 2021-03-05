<?php

namespace App\Enums\Album;

use App\Enums\Enum;

final class AlbumStatusEnum extends Enum
{
    const NEW = 'new';
    const SCRAPPED = 'scrapped';
    const GENERATED = 'generated';
    const REVIEWED = 'reviewed';
}
