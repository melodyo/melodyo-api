<?php

namespace App\Models;

use App;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * Class Album
 *
 * @package App\Models\Artist
 *
 * @property integer $id
 * @property string $name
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
 * @property Like[] $likes
 * @property Tag[] $tags
 *
 * @method static Builder Active()
 */
class Album extends Model implements HasMedia
{
    use SoftDeletes, InteractsWithMedia;

    protected $guarded = ['id', 'slug'];
    protected $fillable = ['name_en', 'name_fa', 'released_at', 'star', 'subtitle', 'description'];

    protected $dates = [
        'released_at',
        'created_at',
        'updated_at',
    ];

    protected $withCount = ['musics'];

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

    public function reports()
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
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
    public function checkExistsLike()
    {
        return Like::where([
            'user_id'       => auth()->id(),
            'likeable_id'   => $this->id,
            'likeable_type' => Album::class,
        ])->first() ? true : false;
    }
    # </editor-fold>

    #-------------------------------------##   <editor-fold desc="The Scoping">   ##----------------------------------------------------#
    public function scopeActive(Builder $query)
    {
        return $query->where('albums.active', true);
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
     * @return string
     */
    public function getNameAttribute()
    {
        return App::isLocale('fa') ? ($this->name_fa ?? $this->name_en) : $this->name_en;
    }

    /**
     * @param $value
     */
    public function setStarAttribute($value)
    {
        $this->attributes['star'] = $value * 10;
    }
    # </editor-fold>

    #-------------------------------------##   <editor-fold desc="Media Library">   ##----------------------------------------------------#

    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('albums')
            ->singleFile();
    }
    # </editor-fold>
}
