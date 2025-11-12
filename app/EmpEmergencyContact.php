<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EmpEmergencyContact extends Model
{
    protected $table = 'emp_emergency_contacts';

    protected $fillable = ['emp_id','name','ralation','contact_no','address'];
}
