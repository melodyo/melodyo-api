<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class Widget
 * @package App\Models
 *
 * @property integer id
 * @property string title
 * @property integer page_id
 * @property string type
 * @property string style
 * @property string query
 * @property integer order
 */
class Widget extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    #---------------------------------##   <editor-fold desc="The RelationShips">   ##---------------------------------#
    public function pages()
    {
        return $this->belongsTo(Page::class);
    }
    # </editor-fold>
}
