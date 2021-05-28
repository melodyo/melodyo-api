<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Scrapper
 * @package App\Models
 *
 * @property int $id
 * @property string $url
 * @property string $status
 */
class Scrapper extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    #-------------------------------------##   <editor-fold desc="The RelationShip">   ##----------------------------------------------------#
    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo
     */
    public function scrapperable()
    {
        return $this->morphTo();
    }
    # </editor-fold>
}
