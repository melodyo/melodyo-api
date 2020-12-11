<?php

namespace App\Models;

use App;
use App\Services\MediaLibrary\MediaTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;

/**
 * Class Category
 * @package App\Models
 *
 * @property integer $id
 * @property string $name
 * @property string $slug
 */
class Category extends Model implements HasMedia
{
    use SoftDeletes, MediaTrait;

    #-------------------------------------##   <editor-fold desc="The RelationShip">   ##----------------------------------------------------#
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function tags()
    {
        return $this->hasMany(Tag::class);
    }
    # </editor-fold>

    #-------------------------------------##   <editor-fold desc="The Scope">   ##----------------------------------------------------#
    /**
     * @param Builder $query
     * @return Builder
     */
    public function scopeActive(Builder $query)
    {
        return $query->where('categories.active', true);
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
