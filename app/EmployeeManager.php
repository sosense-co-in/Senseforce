<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EmployeeManager extends Model
{
    protected $table = 'employee_mangers';
    protected $fillable = ['employee_id','manager_id'];
}
