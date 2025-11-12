<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Account;
use App\Traits\ByRoleScope;

class Contact extends Model
{
    use ByRoleScope;
    protected $table="contacts";
    protected $guarded =[];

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
        return $this->hasMany('App\Quotation', 'contact_id');
    }
    public function modefied_by()
    {
        return $this->belongsTo('App\User', 'updated_by');
    }

    public function calls()
    {
        return $this->morphMany('App\NewCall', 'new_callable');
    }

    public function meetings()
    {
        return $this->morphMany('App\Meeting', 'meetingable');
    }

    public function tasks()
    {
        return $this->morphMany('App\Task', 'taskable');
    }
}
