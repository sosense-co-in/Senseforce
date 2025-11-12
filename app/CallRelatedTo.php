<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CallRelatedTo extends Model
{
    protected $table="call_related_tos";
    protected $fillable =['relatedTo','description','created_by','updated_by'];
}
