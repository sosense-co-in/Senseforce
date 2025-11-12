<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SourceOfHire extends Model
{
    protected $table="ms_source_of_hires";
    protected $fillable =['name','description','created_by','updated_by'];
}
