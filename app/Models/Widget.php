<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Widget extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    #---------------------------------##   <editor-fold desc="The RelationShips">   ##---------------------------------#
    public function pages()
    {
        return $this->belongsTo(Page::class);
    }
    # </editor-fold>
}
