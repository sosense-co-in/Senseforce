<?php

namespace App;

use App\Traits\ByRoleScope;
use Illuminate\Database\Eloquent\Model;

class COPF extends Model
{
    use ByRoleScope;
    protected $table="copf";
    protected $guarded = [];

    public function account(){
        return $this->belongsTo(Account::class,'account_id');
    }
    public function opportunity(){
        return $this->belongsTo(Opportunities::class,'oppt_id');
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
    public function accountant(){
        return $this->belongsTo(User::class,'accountant_id');
    }

    public function items(){
        return $this->hasMany(COPFItem::class,'copf_id');
    }
    public function accountItems(){
        return $this->hasMany(COPFAccountItems::class,'copf_id');
    }
}
