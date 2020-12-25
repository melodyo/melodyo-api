<?php

namespace App\Enums\Version;

use App\Enums\Enum;

final class VersionTypeEnum extends Enum
{
    const LATEST = 'latest';
    const NORMAL = 'normal';
    const DEPRECATED = 'deprecated';
}
