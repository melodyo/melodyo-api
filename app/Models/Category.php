<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;

    #-------------------------------------##   <editor-fold desc="The RelationShip">   ##----------------------------------------------------#
    public function tags()
    {
        return $this->hasMany(Tag::class);
    }
    # </editor-fold>

    #-------------------------------------##   <editor-fold desc="The Scope">   ##----------------------------------------------------#
    public function scopeActive(Builder $query)
    {
        return $query->where('categories.status', true);
    }
    # </editor-fold>
}
