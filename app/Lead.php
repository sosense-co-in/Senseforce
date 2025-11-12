<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $table="leads";
    protected $fillable =['lead_status','salutation','first_name','middle_name','last_name','industry','website','suffix','company_name','title','department','phone','email_id','mobile','lead_source','no_of_emp','rating','description','addr','city','state','country','zip','created_by','updated_by'];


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

    public function owner()
    {
        return $this->belongsTo('App\User', 'created_by');
    }

    public function modefied_by()
    {
        return $this->belongsTo('App\User', 'updated_by');
    }
}
