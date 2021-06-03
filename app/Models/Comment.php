<?php

namespace App\Models;

use Auth;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;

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
 * @property string $message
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
    use SoftDeletes;

    protected $guarded = ['id'];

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

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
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

    #-------------------------------------##   <editor-fold desc="The Methods">   ##----------------------------------------------------#
    /**
     * @return bool
     */
    public function isLiked(): bool
    {
        return $this->likes->contains(function ($value) {
            return $value->user_id === Auth::id();
        });
    }
    # </editor-fold>
}
