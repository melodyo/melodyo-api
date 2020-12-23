<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
