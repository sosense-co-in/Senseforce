<?php

namespace App;

use App\Traits\ByRoleScope;
use Illuminate\Database\Eloquent\Model;

class AmcContract extends Model
{
    use ByRoleScope;
    protected $table="amc_contracts";
    protected $guarded = [];

    public function account(){
        return $this->belongsTo(Account::class,'account_id');
    }

    public function owner(){
        return $this->belongsTo(User::class,'created_by');
    }


    public function approved_by(){
        return $this->belongsTo(User::class,'approve_by');
    }

    public function modefied_by(){
        return $this->belongsTo(User::class,'updated_by');
    }

    public function items(){
        return $this->hasMany(ContractItems::class,'contract_id');
    }

}
