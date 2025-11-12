<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $table="ms_departments";
    protected $fillable =['name','description','created_by','updated_by'];
}
