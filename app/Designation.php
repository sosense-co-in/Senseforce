<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
    protected $table="ms_designations";
    protected $fillable =['name','description','created_by','updated_by'];
}
