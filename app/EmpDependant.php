<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EmpDependant extends Model
{
    protected $table="emp_dependants";
    protected $fillable = ['emp_id','name','ralation','date_of_birth','contact_no'];
}
