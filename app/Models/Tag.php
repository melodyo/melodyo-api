<?php

namespace App\Models;

use App;
use Carbon\Carbon;
use QCod\ImageUp\HasImageUploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;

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
class Tag extends Model
{
    use HasImageUploads, SoftDeletes;

    protected $imagesUploadPath = 'tags';
    protected static $imageFields = ['cover'];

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
