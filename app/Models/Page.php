<?php

namespace App\Models;

use Lang;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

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
        return $this->hasMany(Widget::class)->where('lang', Lang::locale());
    }

    public function allWidgets()
    {
        return $this->hasMany(Widget::class);
    }
    # </editor-fold>
}
