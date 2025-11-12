<?php

namespace App;

use App\Traits\ByRoleScope;
use Illuminate\Database\Eloquent\Model;

class Call extends Model
{
    use ByRoleScope;
    protected $table="calls";



    protected $fillable =['fk_cust_id','call_date','call_type','visit_type','fk_callStatus','subject','hours','minute','fk_relatedTo','followup_date','pitched_product','discription','created_by','updated_by'];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'fk_cust_id');
    }

    public function callstatus()
    {
        return $this->belongsTo(CallStatus::class, 'fk_callStatus');
    }

    public function relatedto()
    {
        return $this->belongsTo(CallRelatedTo::class, 'fk_relatedTo');
    }

    public function user()
    {
        return $this->belongsTo('App\User', 'created_by');
    }
}
