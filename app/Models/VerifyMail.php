<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
}
