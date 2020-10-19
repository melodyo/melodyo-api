<?php

namespace App\Enums\Version;

use App\Enums\Enum;

final class VersionTypeEnum extends Enum
{
    const NORMAL = 'NORMAL';
    const ACCEPTED = 'RECOMMENDED';
    const mandatory = 'MANDATORY';
}
