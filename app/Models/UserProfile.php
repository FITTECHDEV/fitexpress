<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    use HasFactory;

    protected $table = 'Cust_UserProfile';

    protected $guarded = [];

    const   CREATED_AT = 'CreatedOn';
    const   UPDATED_AT = 'LastModifiedOn';
    const   DELETED_AT = 'DeletedOn';

    public function user()
    {
       return $this->belongsTo(User::class, 'UserID', 'ID');
    }

    public function isAdmin()
    {
       return $this->IsAdmin == 1;
    }

    //function to check manager
    public function isManager()
    {
        return $this->IsManager ?? 0;
    }

    public function exportManual()
    {
        return $this->CreateLocalWaybillNo ?? 0;
    }

     public function localAWB()
    {
        return $this->LocalAWB ?? 0;
    }

     public function scmIntergration()
    {
        return ($this->isManager() && $this->isAdmin()) ?? 0;
    }

    public function canCancelShipment()
    {
        return $this->CancelShipment ?? 0;
    }

     public function canCreateShipment()
    {
        return $this->CreateShipment ?? 0;
    }

    public function viewServiceProviderAWB()
    {
        return $this->isAdmin();
    }

}
