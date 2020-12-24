<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PlayList extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    #-------------------------------------##   <editor-fold desc="The RelationShips">   ##----------------------------------------------------#
    public function musics()
    {
        return $this->belongsToMany(Music::class);
    }
    # </editor-fold>
}
