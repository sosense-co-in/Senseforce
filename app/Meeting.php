<?php

namespace App;

use App\Traits\ByRoleScope;
use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    use ByRoleScope;
    protected $table="meetings";
    protected $fillable =['subject','status','meetingable_id','meetingable_type','account_id','location','description','start','end','reminder','date','time','created_by','updated_by '];

    public function meetingable()
    {
        return $this->morphTo();
    }
    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id');
    }
    public function owner()
    {
        return $this->belongsTo('App\User', 'created_by');
    }

    public function modefied_by()
    {
        return $this->belongsTo('App\User', 'updated_by');
    }
}
