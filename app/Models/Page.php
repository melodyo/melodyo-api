<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Page
 * @package App\Models
 *
 * @property integer id
 * @property string slug
 * @property string title
 * @property string content
 */
class Page extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    #-------------------------------------##   <editor-fold desc="The RelationShips">   ##----------------------------------------------------#
    public function widgets()
    {
        return $this->hasMany(Widget::class);
    }
    # </editor-fold>
}
