<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class Favorite
 *
 * @package App\Models\User
 *
 * @property integer $id
 * @property integer $user_id
 * @property integer $favoriteable_id
 * @property string $favoriteable_type
 * @property boolean $status
 * @property Carbon $created_at
 *
 * @property User $user
 * @property Artist|Album $favoriteable
 *
 * @method static Builder Active()
 * @method static Builder NotActive()
 */
class Favorite extends Model
{
    public const UPDATED_AT = null;
    protected $fillable = ['user_id'];

    #-------------------------------------##   <editor-fold desc="The RelationShip">   ##----------------------------------------------------#
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo
     */
    public function favoriteable()
    {
        return $this->morphTo();
    }
    # </editor-fold>

    #-------------------------------------##   <editor-fold desc="The Scope">   ##----------------------------------------------------#
    public function scopeActive(Builder $query)
    {
        return $query->where('favorites.active', true);
    }

    public function scopeNotActive(Builder $query)
    {
        return $query->where('favorites.active', false);
    }
    # </editor-fold>
}
