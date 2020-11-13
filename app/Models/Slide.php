<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Slide
 * @package App\Models
 *
 * @property int id
 * @property string link
 * @property string image
 * @property string blurhash
 * @property int order
 */
class Slide extends Model
{
    protected $guarded = ['id'];
}
