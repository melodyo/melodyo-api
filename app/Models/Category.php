<?php

namespace App\Models;

use App;
use App\Scopes\ActiveScope;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use App\Services\MediaLibrary\MediaTrait;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Auditable as AuditableTrait;

/**
 * Class Category
 * @package App\Models
 *
 * @property integer $id
 * @property string $name
 * @property string $name_en
 * @property string $name_fa
 * @property string $slug
 * @property string color
 * @property boolean $active
 */
class Category extends Model implements HasMedia, Auditable
{
    use SoftDeletes, MediaTrait, AuditableTrait;

    protected $with = ['media'];

    protected $guarded = ['id'];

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

    #----------------------------------##   <editor-fold desc="The RelationShip">   ##----------------------------------#

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function tags()
    {
        return $this->hasMany(Tag::class);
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
