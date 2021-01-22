<?php

namespace App\Models;

use App\Scopes\ActiveScope;
use Auth;
use Carbon\Carbon;
use QCod\ImageUp\HasImageUploads;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Auditable as AuditableTrait;

/**
 * Class Music
 *
 * @package App\Models\Artist
 *
 * @property integer $id
 * @property integer $album_id
 * @property string $title
 * @property string $path
 * @property integer $track_number
 * @property integer $length
 * @property integer $size
 * @property boolean $status
 * @property Carbon $deleted_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property Album $album
 * @property Tag[] $tags
 * @property Like[] $likes
 *
 * @method static Builder Active()
 * @method static Builder NotActive()
 */
class Music extends Model implements Auditable
{
    use SoftDeletes, HasImageUploads, AuditableTrait;

    protected $table = 'musics';
    protected $fillable = ['title', 'number', 'size', 'path', 'duration'];

    public static $fileFields = [
        'path' => [
            'disk' => 'public',
            'path' => '/musics',
        ],
    ];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        parent::boot();

        static::addGlobalScope(new ActiveScope);
    }

    #-------------------------------------##   <editor-fold desc="The RelationShip">   ##----------------------------------------------------#
    public function album()
    {
        return $this->belongsTo(Album::class);
    }

    public function sources()
    {
        return $this->hasMany(MusicSource::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    public function reports()
    {
        return $this->morphMany(Report::class, 'reportable');
    }
    # </editor-fold>

    #-------------------------------------##   <editor-fold desc="The Methods">   ##----------------------------------------------------#
    /**
     * @return bool
     */
    public function isLiked(): bool
    {
        return $this->likes->contains(function ($value) {
            return $value->user_id === Auth::id();
        });
    }

    /**
     * @param $file
     * @return string
     */
    protected function pathUploadFilePath($file)
    {
        $albumId = request()->album->id ?? request()->music->album_id;
        $fileName = md5_file($file->getRealPath());
        return "{$albumId}/{$fileName}.{$file->getClientOriginalExtension()}";
    }
    # </editor-fold>

    #-------------------------------------##   <editor-fold desc="The Scope">   ##----------------------------------------------------#
    public function scopeActive(Builder $query)
    {
        return $query->where('musics.active', true);
    }

    public function scopeNotActive(Builder $query)
    {
        return $query->where('musics.active', false);
    }

    /**
     * @Scope filterBy In relation
     *
     * Filtering product base on given data
     * @param $query
     * @param $relationShip
     * @param $column
     * @param $data
     * @return mixed
     */
    public function scopeFilterByInRelation($query, $relationShip, $column, $data)
    {
        return $query->whereHas($relationShip, function ($search) use ($column, $data) {
            return is_array($data)
                ? $search->whereIn($column, $data)
                : $search->where($column, $data);
        });
    }
    # </editor-fold>
}
