<?php

namespace App\Models;

use Carbon\Carbon;
use App\Scopes\ExpireScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class VerifyMail
 * @package App\Models
 *
 * @property int id
 * @property int code
 * @property string email
 * @property string hash
 * @property string type
 */
class VerifyMail extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::addGlobalScope(new ExpireScope);
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $email
     * @param string $type
     * @param int $minutes
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeVerification($query, string $email, string $type, int $minutes = 10)
    {
        return $query->withoutGlobalScope(ExpireScope::class)
            ->updateOrCreate([
                'email' => $email,
                'type'  => $type,
            ], [
                'code'       => mt_rand(10000, 99999),
                'hash'       => sha1($email . time()),
                'expired_at' => Carbon::now()->addMinutes($minutes),
            ]);
    }
}
