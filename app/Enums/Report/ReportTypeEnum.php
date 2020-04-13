<?php

namespace App\Enums\Report;

use App\Enums\Enum;

final class ReportTypeEnum extends Enum
{
    const COVER = 'cover';
    const OTHER = 'other';
    const CONTENT = 'content';
    const DETAILS = 'details';
}
