<?php

namespace App\Models;

use QCod\ImageUp\HasImageUploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;

class Artist extends Model
{
    use HasImageUploads, SoftDeletes;

    protected $imagesUploadPath = 'artists';
    protected static $imageFields = ['avatar'];

    #-------------------------------------##   <editor-fold desc="The RelationShips">   ##----------------------------------------------------#
    public function albums()
    {
        return $this->belongsToMany(Album::class);
    }

    public function favorites()
    {
        return $this->morphMany(Favorite::class, 'favoriteable');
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
            'favoriteable_type' => Artist::class,
        ])->first() ? true : false;
    }
    # </editor-fold>

    #-------------------------------------##   <editor-fold desc="The Scope">   ##----------------------------------------------------#
    public function scopeActive(Builder $query)
    {
        return $query->where('artists.status', true);
    }
    # </editor-fold>
}
