<?php

namespace App\Models;

use App\Scopes\VerifyScope;
use Spatie\MediaLibrary\HasMedia;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Notifications\Notifiable;
use OwenIt\Auditing\Contracts\Auditable;
use App\Services\MediaLibrary\MediaTrait;
use OwenIt\Auditing\Auditable as AuditableTrait;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Class User
 * @package App\Models
 *
 * @property int id
 */
class User extends Authenticatable implements JWTSubject, HasMedia, Auditable
{
    use Notifiable, MediaTrait, AuditableTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['email', 'password', 'provider', 'provider_id', 'email_verified_at'];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = ['password'];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = ['email_verified_at' => 'datetime'];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::addGlobalScope(new VerifyScope);
    }

    #-------------------------------------##   <editor-fold desc="The RelationShips">   ##----------------------------------------------------#
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function info(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(UserInfo::class);
    }

    public function playLists()
    {
        return $this->hasMany(PlayList::class);
    }
    # </editor-fold>

    #-------------------------------------##   <editor-fold desc="Then Accessors & Mutators">   ##----------------------------------------------------#
    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    /**
     * hash the password attribute
     *
     * @param $value
     */
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }
    # </editor-fold>

}
