<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
