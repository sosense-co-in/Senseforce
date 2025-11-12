<?php

namespace App;

use App\Traits\ByRoleScope;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use ByRoleScope;
    protected $table="tasks";
    protected $fillable =['subject','status','taskable_id','taskable_type','priority','due_date','reminder','description','date','time','created_by','updated_by '];

    public function taskable()
    {
        return $this->morphTo();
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
