<?php

namespace App\Models;

use App;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * Class Artist
 *
 * @package App\Models\Artist
 *
 * @property integer $id
 * @property integer $user_id
 * @property string $name
 * @property string $name_fa
 * @property string $name_en
 * @property string $bio
 * @property string $image
 * @property boolean $status
 * @property Carbon $deleted_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property User $user
 * @property Album[] $albums
 * @property Like[] $likes
 *
 * @method static Builder Active()
 */
class Artist extends Model implements HasMedia
{
    use SoftDeletes, InteractsWithMedia;

    protected $fillable = [
        'image',
        'name_fa',
        'name_en',
        'bio',
        'active'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            $product->slug = $product->name_en;
        });
    }

    #-------------------------------------##   <editor-fold desc="The RelationShips">   ##----------------------------------------------------#
    public function albums()
    {
        return $this->belongsToMany(Album::class);
    }

    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    public function reports()
    {
        return $this->morphMany(Report::class, 'reportable');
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
            'likeable_type' => Artist::class,
        ])->first() ? true : false;
    }
    # </editor-fold>

    #-------------------------------------##   <editor-fold desc="The Scope">   ##----------------------------------------------------#
    public function scopeActive(Builder $query)
    {
        return $query->where('artists.active', true);
    }
    # </editor-fold>

    #-------------------------------------##   <editor-fold desc="The Mutator">   ##----------------------------------------------------#
    /**
     * @return string
     */
    public function getNameAttribute()
    {
        return App::isLocale('fa') ? ($this->name_fa ?? $this->name_en) : $this->name_en;
    }

    /**
     * create slug from the title of product
     *
     * @param $value
     */
    public function setSlugAttribute($value)
    {
        $this->attributes['slug'] = Str::slug($value);
    }
    # </editor-fold>

    #-------------------------------------##   <editor-fold desc="Media Library">   ##----------------------------------------------------#
    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('image')
            ->singleFile();
    }
    # </editor-fold>
}
