<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EmpEducation extends Model
{
    protected $table = 'emp_education';
    protected $fillable = ['emp_id','education_id','school_name','field_of_study','date_of_completion','additional_note'];

    public function education(){
        return $this->belongsTo(Education::class,'education_id');
    }
}
