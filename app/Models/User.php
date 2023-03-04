<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'Cust_User';

    public $timestamps = false;

    protected $primaryKey  = 'LoginID';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $appends = ['full_name'];

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'Name',
        'FirstName',
        'LastName',
        'LoginID',
        'ID',
        'OfficeCode',
        'Role',
        'IsActive',
        'ChangePassword',
        'Code',
        'password'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    public function getFullNameAttribute()
    {
        // return $this->FirstName . ' ' . $this->LastName;
        return $this->LoginID;
    }

    public function userProfile()
    {
        return $this->hasOne(UserProfile::class, 'UserID', 'ID');
    }

    public function canCancelShipment()
    {
        return $this->userProfile->CancelShipment ?? 0;
    }

    public function canCreateShipment()
    {
        return $this->userProfile->CreateShipment ?? 0;
    }

    public function bankCharges()
    {
        $bankCharges = CompanySetting::where('CompanyCode', $this->OfficeCode)
            ->pluck('BankCharges');
        return $bankCharges[0] ?? 0.025;
    }

    public function shipment_count()
    {
        return FIT_ExpressShipmentInfo::where('CreatedBy', $this->user->LoginID)->count();
    }
}
