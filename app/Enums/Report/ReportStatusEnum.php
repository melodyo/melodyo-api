<?php

namespace App\Enums\Report;

use App\Enums\Enum;

final class ReportStatusEnum extends Enum
{
    const NEW = 'new';
    const PENDING = 'pending';
    const CORRECTED = 'corrected';
}
