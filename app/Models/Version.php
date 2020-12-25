<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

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
class Version extends Model
{
    protected $guarded = ['id'];
}
