<?php

namespace App\Models;

use App;
use Auth;
use Carbon\Carbon;
use Spatie\MediaLibrary\HasMedia;
use App\Scopes\Album\StatusScope;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\Builder;
use App\Services\MediaLibrary\MediaTrait;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Auditable as AuditableTrait;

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
 * @property string $status
 * @property integer $star
 * @property string $length
 * @property string $description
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
class Album extends Model implements HasMedia, Auditable
{
    use SoftDeletes, MediaTrait, AuditableTrait;

    protected $guarded = ['id'];
    protected $fillable = ['name_en', 'name_fa', 'released_at', 'status', 'star', 'subtitle', 'description'];

    protected $dates = [
        'released_at',
        'created_at',
        'updated_at',
    ];

    protected $with = ['media'];

    protected $withCount = ['musics'];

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

    public function musicSources()
    {
        return $this->hasManyThrough(MusicSource::class, Music::class);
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

    public function scrapper()
    {
        return $this->morphMany(Scrapper::class, 'scrapperable');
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

    #-------------------------------------##   <editor-fold desc="The Scoping">   ##----------------------------------------------------#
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
}
