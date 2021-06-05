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
 * @property string lang
 * @property string group
 * @property int order
 */
class Slide extends Model implements HasMedia
{
    use MediaTrait;

    protected $guarded = ['id'];

    protected $with = ['media'];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->mediaConversionSizes = [
            'sm' => 250,
            'md' => 500,
            'lg' => 1000,
        ];
    }
}
