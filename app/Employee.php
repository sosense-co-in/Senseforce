<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Employee extends Model
{
    use Notifiable;

    protected $table = 'employees';

    protected $guarded = [];

    public function managers()
    {
        return $this->belongsToMany(Employee::class, 'employee_mangers', 'employee_id', 'manager_id');
    }

    public function managees()
    {
        return $this->belongsToMany(Employee::class, 'employee_mangers', 'manager_id', 'employee_id');
    }

    public function workHistories()
    {
        return $this->hasMany(EmpWorkHistory::class, 'emp_id');
    }
    public function dependants()
    {
        return $this->hasMany(EmpDependant::class, 'emp_id');
    }
    public function education()
    {
        return $this->hasMany(EmpEducation::class, 'emp_id');
    }
    public function emergency()
    {
        return $this->hasMany(EmpEmergencyContact::class, 'emp_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'fk_user_id');
    }
    public function state()
    {
        return $this->belongsTo(State::class, 'fk_state1_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'fk_city1_id');
    }
    
    public function corresp_state()
    {
        return $this->belongsTo(State::class, 'fk_state2_id');
    }

    public function corresp_city()
    {
        return $this->belongsTo(City::class, 'fk_city2_id');
    }
    
    public function designation()
    {
        return $this->belongsTo(Designation::class, 'fk_designation_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'fk_department_id');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class, 'fk_org_id');
    }

    public function status()
    {
        return $this->belongsTo(EmployeeStatus::class, 'fk_emp_status_id');
    }

    public function sourceofhire()
    {
        return $this->belongsTo(SourceOfHire::class, 'fk_source_of_hire_id');
    }
    public function templates()
    {
        return $this->belongsToMany('App\QuotationTemplate', 'emp_temps', 'emp_id', 'temp_id');
    }
    public function conyence()
    {
        return $this->hasOne(Conveyance::class, 'created_by', 'id');
    }
}
