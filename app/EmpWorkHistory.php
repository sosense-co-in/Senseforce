<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EmpWorkHistory extends Model
{
    protected $table = 'emp_work_histories';

    protected $fillable = ['emp_id','company_name','job_title','from_date','to_date','description'];


}
