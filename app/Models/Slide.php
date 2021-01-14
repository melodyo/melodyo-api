<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use App\Services\MediaLibrary\MediaTrait;

/**
 * Class Slide
 * @package App\Models
 *
 * @property int id
 * @property string link
 * @property string image
 * @property string group
 * @property int order
 */
class Slide extends Model implements HasMedia
{
    use MediaTrait;

    protected $guarded = ['id'];

    protected $with = ['media'];
}
