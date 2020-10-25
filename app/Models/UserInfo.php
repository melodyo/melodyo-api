<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class UserInfo
 * @package App\Models
 */
class UserInfo extends Model
{
    #-------------------------------------##   <editor-fold desc="The RelationShips">   ##----------------------------------------------------#
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    # </editor-fold>
}
