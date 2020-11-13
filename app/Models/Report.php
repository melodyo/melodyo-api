<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


/**
 * Class Report
 * @package App\Models
 *
 * @property string type
 * @property string description
 */
class Report extends Model
{
    protected $fillable = ['user_id', 'description', 'type'];

    #-------------------------------------##   <editor-fold desc="The RelationShip">   ##----------------------------------------------------#
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo
     */
    public function reportable()
    {
        return $this->morphTo();
    }
    # </editor-fold>
}
