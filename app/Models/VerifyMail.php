<?php

namespace App\Models;

use App\Scopes\ExpireScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class VerifyMail
 * @package App\Models
 *
 * @property int id
 * @property int code
 * @property string email
 * @property string hash
 * @property string type
 */
class VerifyMail extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::addGlobalScope(new ExpireScope);
    }
}
