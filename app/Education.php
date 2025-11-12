<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table="ms_educations";
    protected $fillable =['name','description','created_by','updated_by'];
}
