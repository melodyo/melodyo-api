<?php

namespace App\Models;

use App\Scopes\ActiveScope;
use Tymon\JWTAuth\Contracts\JWTSubject;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Auditable as AuditableTrait;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Class Admin
 *
 * @package App\Models
 *
 * @property integer $id
 * @property string $email
 * @property string $name
 * @property string $password
 * @property boolean $active
 *
 * @method static Builder Active()
 * @method static Builder InActive()
 */
class Admin extends Authenticatable implements JWTSubject, Auditable
{
    use SoftDeletes, AuditableTrait;

    /**
     * {@inheritDoc}
     */
    protected $guarded = ['id'];

    /**
     * {@inheritDoc}
     */
    protected $hidden = [
        'password',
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

    #-------------------------------------##   <editor-fold desc="JWT Methods">   ##----------------------------------------------------#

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
    # </editor-fold>

    #-------------------------------------##   <editor-fold desc="Scopes">   ##----------------------------------------------------#
    /**
     * @param Builder $builder
     *
     * @return Builder
     */
    public function scopeActive(Builder $builder)
    {
        return $builder->where('admins.active', true);
    }

    /**
     * @param Builder $builder
     *
     * @return Builder
     */
    public function scopeInActive(Builder $builder)
    {
        return $builder->where('admins.active', false);
    }
    # </editor-fold>
}
