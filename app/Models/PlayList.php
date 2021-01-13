<?php

namespace App\Models;

use Auth;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use App\Services\MediaLibrary\MediaTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class PlayList
 * @package App\Models
 *
 * @property integer $id
 * @property integer $user_id
 * @property string $name
 * @property boolean $shareable
 */
class PlayList extends Model implements HasMedia
{
    use HasFactory, MediaTrait;

    protected $fillable = ['name', 'shareable'];

    protected $casts = [
        'shareable' => 'boolean',
    ];

    #---------------------------------##   <editor-fold desc="The RelationShips">   ##---------------------------------#
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function musics()
    {
        return $this->belongsToMany(Music::class);
    }

    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }
    # </editor-fold>

    #------------------------------------##   <editor-fold desc="The methods">   ##------------------------------------#
    public function isLiked()
    {
        return $this->likes->contains(function ($value) {
            return $value->user_id === Auth::id();
        });
    }

    # </editor-fold>
}
