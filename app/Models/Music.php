<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Music
 *
 * @package App\Models\Artist
 *
 * @property integer $id
 * @property integer $album_id
 * @property string $title
 * @property string $path
 * @property integer $track_number
 * @property integer $length
 * @property integer $size
 * @property boolean $status
 * @property Carbon $deleted_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property Album $album
 * @property Tag[] $tags
 * @property Favorite[] $favorites
 *
 * @method static Builder Active()
 * @method static Builder NotActive()
 */
class Music extends Model
{
    use SoftDeletes;

    #-------------------------------------##   <editor-fold desc="The RelationShip">   ##----------------------------------------------------#
    public function album()
    {
        return $this->belongsTo(Album::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function favorites()
    {
        return $this->morphMany(Favorite::class, 'favoriteable');
    }

//    public function playLists()
//    {
//        return $this->belongsToMany(PlayList::class);
//    }
    # </editor-fold>

    #-------------------------------------##   <editor-fold desc="The Methods">   ##----------------------------------------------------#
    /**
     * @return bool
     */
    public function checkExistsFavorite()
    {
        return Favorite::where([
            'user_id'           => auth()->id(),
            'favoriteable_id'   => $this->id,
            'favoriteable_type' => Music::class,
        ])->first() ? true : false;
    }
    # </editor-fold>

    #-------------------------------------##   <editor-fold desc="The Scope">   ##----------------------------------------------------#
    public function scopeActive(Builder $query)
    {
        return $query->where('musics.active', true);
    }

    public function scopeNotActive(Builder $query)
    {
        return $query->where('musics.active', false);
    }

    /**
     * @Scope filterBy In relation
     *
     * Filtering product base on given data
     * @param $query
     * @param $relationShip
     * @param $column
     * @param $data
     * @return mixed
     */
    public function scopeFilterByInRelation($query, $relationShip, $column, $data)
    {
        return $query->whereHas($relationShip, function ($search) use ($column, $data) {
            return is_array($data)
                ? $search->whereIn($column, $data)
                : $search->where($column, $data);
        });
    }
    # </editor-fold>
}
