<?php

namespace App;

use App\Traits\ByRoleScope;
use Illuminate\Database\Eloquent\Model;

class Opportunities extends Model
{
    use ByRoleScope;
    protected $table="opportunities";
    protected $fillable =['name','account_id','stage','amount','contact_no','probability','type','close_date','loss_reason','next_step','lead_source','description','created_by','updated_by'];

    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id');
    }
    public function owner()
    {
        return $this->belongsTo('App\User', 'created_by');
    }
    public function quotes()
    {
        return $this->hasMany('App\Quotation', 'opportunity_id');
    }

    public function modefied_by()
    {
        return $this->belongsTo('App\User', 'updated_by');
    }
}
