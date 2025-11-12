<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CallStatus extends Model
{
    protected $table="call_statuses";
    protected $fillable =['callStatus','description','created_by','updated_by'];
}
