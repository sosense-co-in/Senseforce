<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LineOfBusiness extends Model
{
    protected $table = 'ms_lineofbusiness';
    protected $fillable =['name','description','created_by','updated_by'];

}
