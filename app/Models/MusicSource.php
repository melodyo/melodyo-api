<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class MusicSource
 * @package App\Models
 *
 * @property integer size
 * @property string format
 * @property integer bitrate
 * @property string path
 */
class MusicSource extends Model
{
    protected $guarded = ['id'];

    #-------------------------------------##   <editor-fold desc="The RelationShip">   ##----------------------------------------------------#
    public function music()
    {
        return $this->belongsTo(Music::class);
    }
    # </editor-fold>
}
