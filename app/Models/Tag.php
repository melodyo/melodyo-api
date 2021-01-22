<?php

namespace App\Models;

use App;
use App\Scopes\ActiveScope;
use Auth;
use Carbon\Carbon;
use QCod\ImageUp\HasImageUploads;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\Builder;
use App\Services\MediaLibrary\MediaTrait;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Auditable as AuditableTrait;

/**
 * Class Tag
 *
 * @package App\Models\Category
 *
 * @property integer $id
 * @property integer $category_id
 * @property string $name
 * @property string $name_fa
 * @property string $name_en
 * @property string $slug
 * @property string $description
 * @property boolean $status
 * @property Carbon $created_at
 *
 * @property Music[] $musics
 * @property Album[] $albums
 *
 * @method static Builder Active()
 * @method static Builder NotActive()
 */
class Tag extends Model implements HasMedia, Auditable
{
    protected $guarded = ['id'];

    use HasImageUploads, SoftDeletes, MediaTrait, AuditableTrait;

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        parent::boot();

        static::addGlobalScope(new ActiveScope);
    }

    #-------------------------------------##   <editor-fold desc="The RelationShips">   ##----------------------------------------------------#
    public function musics()
    {
        return $this->belongsToMany(Music::class);
    }

    public function albums()
    {
        return $this->belongsToMany(Album::class);
    }

    public function reports()
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }
    # </editor-fold>

    #-------------------------------------##   <editor-fold desc="The Scopes">   ##----------------------------------------------------#
    public function scopeActive(Builder $query)
    {
        return $query->where('tags.active', true);
    }

    public function scopeNotActive(Builder $query)
    {
        return $query->where('tags.active', false);
    }
    # </editor-fold>

    #------------------------------------##   <editor-fold desc="The methods">   ##------------------------------------#
    public function isLiked(): bool
    {
        return $this->likes->contains(function ($value) {
            return $value->user_id === Auth::id();
        });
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
    # </editor-fold>
}
