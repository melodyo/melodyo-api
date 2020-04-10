<?php

namespace App\Models;

use QCod\ImageUp\HasImageUploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Album extends Model
{
    use HasImageUploads, SoftDeletes;

    protected $guarded = ['id', 'slug'];

    protected $dates = [
        'released_at',
        'created_at',
        'updated_at',
    ];

    protected $withCount = ['musics'];

    protected $imagesUploadPath = 'albums';
    protected static $imageFields = ['cover'];

    // Relations

    public function artists()
    {
        return $this->belongsToMany(Artist::class);
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function musics()
    {
        return $this->hasMany(Music::class);
    }

//    public function reports()
//    {
//        return $this->hasMany(AlbumReport::class);
//    }

    public function favorites()
    {
        return $this->morphMany(Favorite::class, 'favoriteable');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}
