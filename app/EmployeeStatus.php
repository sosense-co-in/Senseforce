<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EmployeeStatus extends Model
{
    protected $table="ms_employee_statuses";
    protected $fillable =['name','description','created_by','updated_by'];
}
