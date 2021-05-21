<?php

namespace App\Models;

use Carbon\Carbon;
use App\Scopes\Comment\StatusScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class Comment
 *
 * @package App\Models\Common
 *
 * @property integer $id
 * @property integer $user_id
 * @property integer $album_id
 * @property integer $parent_id
 * @property integer $commentable_id
 * @property string $commentable_type
 * @property string $description
 * @property boolean $status
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property User $user
 * @property Album $album
 *
 * @method static Builder Active()
 * @method static Builder NotActive()
 * @method static Builder IsLike()
 * @method static Builder IsNotLike()
 * @method static Builder IsDislike()
 * @method static Builder IsNotDislike()
 */
class Comment extends Model
{
    protected $guarded = ['id'];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        parent::boot();

        static::addGlobalScope(new StatusScope);
    }

    #-------------------------------------##   <editor-fold desc="The RelationShip">   ##----------------------------------------------------#
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo
     */
    public function commentable()
    {
        return $this->morphTo();
    }
    # </editor-fold>

    #-------------------------------------##   <editor-fold desc="The Scope">   ##----------------------------------------------------#
    public function scopeIsLike(Builder $query)
    {
        return $query->where('comments.like', true);
    }

    public function scopeIsNotLike(Builder $query)
    {
        return $query->where('comments.like', false);
    }

    public function scopeIsDislike(Builder $query)
    {
        return $query->where('comments.dislike', true);
    }

    public function scopeIsNotDislike(Builder $query)
    {
        return $query->where('comments.dislike', false);
    }
    # </editor-fold>
}
