<?php

namespace App\Models;

use Carbon\Carbon;
use QCod\ImageUp\HasImageUploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Album
 *
 * @package App\Models\Artist
 *
 * @property integer $id
 * @property string $name_en
 * @property string $name_fa
 * @property string $subtitle
 * @property string $type
 * @property string $slug
 * @property integer $star
 * @property string $length
 * @property string $description
 * @property boolean $status
 * @property Carbon $released_at
 * @property Carbon $deleted_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property Artist[] $artists
 * @property Comment[] $comments
 * @property Music[] $musics
 * @property Favorite[] $favorites
 * @property Tag[] $tags
 *
 * @method static Builder Active()
 */
class Album extends Model
{
    use HasImageUploads, SoftDeletes;

    protected $guarded = ['id', 'slug'];

    protected $dates = [
        'released_at',
        'created_at',
        'updated_at',
    ];

    protected $withCount = ['musics'];

    protected $imagesUploadPath = 'albums';
    protected static $imageFields = ['cover'];

    #-------------------------------------##   <editor-fold desc="The RelationShips">   ##----------------------------------------------------#

    public function artists()
    {
        return $this->belongsToMany(Artist::class);
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function musics()
    {
        return $this->hasMany(Music::class);
    }

//    public function reports()
//    {
//        return $this->hasMany(AlbumReport::class);
//    }

    public function favorites()
    {
        return $this->morphMany(Favorite::class, 'favoriteable');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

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
            'favoriteable_type' => Album::class,
        ])->first() ? true : false;
    }

    # </editor-fold>

    #-------------------------------------##   <editor-fold desc="The Scoping">   ##----------------------------------------------------#

    public function scopeActive(Builder $query)
    {
        return $query->where('albums.status', true);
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

    #-------------------------------------##   <editor-fold desc="The Mutator">   ##----------------------------------------------------#

    /**
     * @param $value
     * @return float|int
     */
    public function getStarAttribute($value)
    {
        return $value / 10;
    }

    /**
     * @param $value
     */
    public function setStarAttribute($value)
    {
        $this->attributes['star'] = $value * 10;
    }

    # </editor-fold>
}
