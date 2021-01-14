<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

/**
 * Class Version
 *
 * @package App\Models\Version
 *
 * @property integer $id
 * @property integer $code
 * @property string $name
 * @property string $type
 * @property Carbon $updated_at
 * @property Carbon $created_at
 */
class Version extends Model implements Auditable
{
    use AuditableTrait;

    protected $guarded = ['id'];
}
