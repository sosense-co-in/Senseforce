<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Issue extends Model
{
    protected $table = 'issues';
    protected $guarded = [];

    public function contact()
    {
        return $this->belongsTo('App\Contact', 'contact_id');
    }

    public function account()
    {
        return $this->belongsTo('App\Account', 'account_id');
    }

    public function assignee()
    {
        return $this->belongsToMany('App\User', 'case_assignee', 'issue_id', 'user_id')->withPivot('approve', 'reason')->withTimestamps();
    }

    public function reports()
    {
        return $this->hasMany('App\ServiceReport', 'issue_id');
    }
    public function activities()
    {
        return $this->hasMany('App\IssueActivity', 'issue_id');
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
