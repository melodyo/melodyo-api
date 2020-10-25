<?php

namespace App\Models;

use QCod\ImageUp\HasImageUploads;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Class User
 * @package App\Models
 */
class User extends Authenticatable implements JWTSubject
{
    use Notifiable, HasImageUploads;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'first_name', 'last_name', 'email', 'password', 'provider', 'provider_id', 'email_verified_at',
    ];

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
     * @var string
     */
    protected $imagesUploadPath = 'avatars';
    /**
     * @var array
     */
    protected static $imageFields = ['avatar'];

    #-------------------------------------##   <editor-fold desc="The RelationShips">   ##----------------------------------------------------#
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function infos()
    {
        return $this->hasMany(UserInfo::class);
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
